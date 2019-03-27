<?php

namespace app\modules\luckyln\models;

use Yii;
use app\modules\luckyln\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_luckyminer_round".
 *
 * The followings are the available columns in table 't_game_luckyminer_round':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewelRound extends CGameActiveRecord {

    const GAME_NAME          = "luckyln";
    const SUPPORT_BLOCKCHAIN = "EOS";

    /**
     * @return string the associated database table name
     */
    const STATUS_GAME_WAITING         = -1;
    const STATUS_GUESSING             = 0;
    const STATUS_LOCKED_SETTLEMENTING = 1;
    const STATUS_GAME_SETTLEMENTED    = 2;
    const STATUS_GAME_STATISED        = 3;
    const STATUS_GAME_OVER            = 4;
    const MAXROUNDID                  = 100;
    const DEALTA_SELETEMENT_BLOCK_NUM = 5;
    const REWARD_SCALE                = 0.96; //返奖比例，0.03为平台收入
    const REWARD_SHARED_SCALE         = 0.002; //邀请奖励比例，0.002发给邀请人
    const MIN_BET                     = 0.5;
    CONST MAX_BET                     = 100;

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_game_luckyminer_round';
        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $tableOptions = "CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
                $db->createCommand()->createTable($tableName, array(
                    'roundid'            => "int(11) NOT NULL  COMMENT 'Round ID'",
                    'turnid'             => "int(11) NOT NULL  COMMENT 'Turn ID'",
                    'box1chance'         => "float(8,4) DEFAULT '0.0000' COMMENT 'box1 概率'",
                    'box2chance'         => "float(8,4) DEFAULT '0.0000' COMMENT 'box2 概率'",
                    'box3chance'         => "float(8,4) DEFAULT '0.0000' COMMENT 'box3 概率'",
                    'box4chance'         => "float(8,4) DEFAULT '0.0000' COMMENT 'box4 概率'",
                    'box1'               => "decimal(20,8) DEFAULT 0",
                    'box2'               => "decimal(20,8) DEFAULT 0",
                    'box3'               => "decimal(20,8) DEFAULT 0",
                    'box4'               => "decimal(20,8) DEFAULT 0",
                    'mul1'               => "int(11) DEFAULT NULL",
                    'mul2'               => "int(11) DEFAULT NULL",
                    'mul3'               => "int(11) DEFAULT NULL",
                    'mul4'               => "int(11) DEFAULT NULL",
                    'ctime'              => "int(11) DEFAULT '0' COMMENT '环境创建时间'",
                    'start_block'        => "int(11) DEFAULT '0' COMMENT '本局开始区块'",
                    'expire_block_no'    => "int(11) DEFAULT '0' COMMENT '允许投入区块数'",
                    'settlement_block'   => "varchar(256) DEFAULT '' COMMENT '结算区块信息'",
                    'resultboxid'        => "int(2) DEFAULT '0' COMMENT '结果ID'",
                    'settle_block_no'    => "int(11) DEFAULT '0' COMMENT '结算等待区块数'",
                    'settle_time'        => "int(11) DEFAULT '0' COMMENT '结算完毕时间'",
                    'endtime'            => "int(11) DEFAULT '0' COMMENT '本局结束时间'",
                    'nextround_block_no' => "int(11) DEFAULT '0' COMMENT '结束后休眠区块数'",
                    'status'             => "int(3) DEFAULT '0' COMMENT '本次状态'",
                    'cost'               => "decimal(20,8) DEFAULT 0",
                    'resultmul'          => "float(8,4) DEFAULT '0.0000' COMMENT '结算倍率'",
                        ), $tableOptions)->execute();
                $db->createCommand()->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid'))->execute();
                $db->createCommand()->createIndex("index_start_block", $tableName, array('start_block'))->execute();
            }
        }

        return self::$tablename = $tableName;
    }

    private static $instance = null;

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGuessJewelRound the static model class
     */
    public static function model() {
        if (!self::$instance) {
            self::$instance = new TGuessJewelRound();
        }
        return self::$instance;
    }

    public static function initEnv() {
        $start       = microtime(true);
        $ctime       = time();
        $connection  = self::getDb();
        $transaction = $connection->beginTransaction();
        try {
            $guessjewelconfig = TGameConfig::getConfig(self::GAME_NAME);
            $config           = $guessjewelconfig['config'] ? json_decode($guessjewelconfig['config'], true) : false;
            if (!$config) {
                throw new Exception("Game Lucky Miner error, please set config data!");
            }
            list($box1chance, $box2chance, $box3chance, $box4chance) = [$config['box1chance'], $config['box2chance'], $config['box3chance'], $config['box4chance']];
            list($mul1, $mul2, $mul3, $mul4) = [intval($config['mul1']), intval($config['mul2']), intval($config['mul3']), intval($config['mul4'])];
            list($expire_block_no, $settle_block_no, $nextround_block_no) = [$config['expire'], $config['settleexpire'], $config['nextturn']];
            $start_block = 0;
            $settle_time = 0;
            $endtime     = 0;
            $status      = self::STATUS_GAME_OVER;
            $resultboxid = 1;
            $sql         = "insert HIGH_PRIORITY into " . TGuessJewelRound::tableName() .
                    "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,start_block,expire_block_no,settle_block_no,settle_time,endtime,resultboxid,nextround_block_no)
                value(1,1,:box1chance,:box2chance,:box3chance,:box4chance,:mul1,:mul2,:mul3,:mul4,:status,:ctime,:start_block,:expire_block_no,:settle_block_no,:settle_time,:endtime,:resultboxid,:nextround_block_no) ";
            $cmd         = $connection->createCommand($sql);
            $cmd->bindParam(":box1chance", $box1chance);
            $cmd->bindParam(":box2chance", $box2chance);
            $cmd->bindParam(":box3chance", $box3chance);
            $cmd->bindParam(":box4chance", $box4chance);
            $cmd->bindParam(":mul1", $mul1);
            $cmd->bindParam(":mul2", $mul2);
            $cmd->bindParam(":mul3", $mul3);
            $cmd->bindParam(":mul4", $mul4);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":ctime", $ctime);
            $cmd->bindParam(":start_block", $start_block);
            $cmd->bindParam(":expire_block_no", $expire_block_no);
            $cmd->bindParam(":settle_block_no", $settle_block_no);
            $cmd->bindParam(":settle_time", $settle_time);
            $cmd->bindParam(":endtime", $endtime);
            $cmd->bindParam(":resultboxid", $resultboxid);
            $cmd->bindParam(":nextround_block_no", $nextround_block_no);
            $cmd->execute();

            $sql = 'insert HIGH_PRIORITY into ' . TGameGuessJewelTotal::tableName() . "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income)
                                                                        value(1,1,0,0,0,0,0,{$ctime},0,0,0,0)";
            $connection->createCommand($sql)->execute();
            $transaction->commit();
        } catch (Exception $ex) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            \app\models\CUtil::writeLog(__FUNCTION__, 99, "Game Lucky Miner init error, please set confirm config data:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
            throw new Exception("Game Gewel init error, please set confirm config data!");
        }
    }

    public static function createTurn($roundid, $turnid) {
        $start      = microtime(true);
        $connection = CGameActiveRecord::getDb();
        $config     = self::getRound(1, 1);

        list($box1chance, $box2chance, $box3chance, $box4chance) = [$config['box1chance'], $config['box2chance'], $config['box3chance'], $config['box4chance']];
        list($mul1, $mul2, $mul3, $mul4) = [intval($config['mul1']), intval($config['mul2']), intval($config['mul3']), intval($config['mul4'])];
        list($expire_block_no, $settle_block_no, $nextround_block_no) = [$config['expire_block_no'], $config['settle_block_no'], $config['nextround_block_no']];

        unset($config);

        $ctime       = time();
        $status      = TGuessJewelRound::STATUS_GAME_WAITING;
        $resultboxid = 0;
        $start_block = 0;
        $endtime     = 0;
        $settle_time = 0;
        $transaction = $connection->beginTransaction();
        try {
            $sql = "insert HIGH_PRIORITY into " . TGuessJewelRound::getTableName() .
                    "(roundid,turnid,box1chance,box2chance,box3chance,box4chance,mul1,mul2,mul3,mul4,status,ctime,start_block,expire_block_no,settle_block_no,settle_time,endtime,resultboxid,nextround_block_no)
                value(:roundid,:turnid,:box1chance,:box2chance,:box3chance,:box4chance,:mul1,:mul2,:mul3,:mul4,:status,:ctime,:start_block,:expire_block_no,:settle_block_no,:settle_time,:endtime,:resultboxid,:nextround_block_no) ";
            $cmd = $connection->createCommand($sql);
            $cmd->bindParam(":roundid", $roundid);
            $cmd->bindParam(":turnid", $turnid);
            $cmd->bindParam(":box1chance", $box1chance);
            $cmd->bindParam(":box2chance", $box2chance);
            $cmd->bindParam(":box3chance", $box3chance);
            $cmd->bindParam(":box4chance", $box4chance);
            $cmd->bindParam(":mul1", $mul1);
            $cmd->bindParam(":mul2", $mul2);
            $cmd->bindParam(":mul3", $mul3);
            $cmd->bindParam(":mul4", $mul4);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":ctime", $ctime);
            $cmd->bindParam(":start_block", $start_block);
            $cmd->bindParam(":expire_block_no", $expire_block_no);
            $cmd->bindParam(":settle_block_no", $settle_block_no);
            $cmd->bindParam(":settle_time", $settle_time);
            $cmd->bindParam(":endtime", $endtime);
            $cmd->bindParam(":resultboxid", $resultboxid);
            $cmd->bindParam(":nextround_block_no", $nextround_block_no);
            $cmd->execute();

            $sql = "insert HIGH_PRIORITY into " . TGameGuessJewelTotal::getTableName() .
                    "(roundid,turnid,box1in,box2in,box3in,box4in,status,ctime,endtime,resultid,usercount,income)
                  value({$roundid},{$turnid},0,0,0,0,0,{$ctime},0,0,0,0)";
            $connection->createCommand($sql)->execute();
            $transaction->commit();
            return array('r' => 0, 'rd' => 'OK');
        } catch (Exception $ex) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            CUtil::writeLog(__FUNCTION__, 99, "Create new Turn Error:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
            return array('r' => 99, 'rd' => '系统繁忙');
        }
    }

    /**
     * 获取最后一局信息
     * @return type
     */
    public static function getLastResultRound() {
        $filecache = Yii::$app->redisCache;
        $comresult = $filecache->get(__METHOD__ . 'lastresultround');
        if (!$comresult || TGuessJewelRound::STATUS_GUESSING != intval($comresult['status'])) {
            $sql       = "select * from " . self::tableName() . " where status>" . self::STATUS_GAME_WAITING . " order by roundid desc,turnid desc limit 1";
            $command   = self::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set(__METHOD__ . 'lastresultround', $comresult, 1);
        }
        return $comresult;
    }

    /**
     * 获取最后一局信息
     * @return type
     */
    public static function getLastRound($fresh = false) {
        $filecache = Yii::$app->redisCache;
        $key       = __METHOD__ . 'lastround';
        $comresult = $filecache->get($key);
        if (!$comresult || $fresh) {
            $sql       = "select * from " . self::tableName() . " order by roundid desc,turnid desc limit 1";
            $command   = self::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set($key, $comresult, 1);
        }
        return $comresult;
    }

    /**
     * 获取指定轮次信息
     * @param type $roundid
     * @param type $turnid
     * @return type
     */
    public static function getRound($roundid, $turnid) {
        $filecache = Yii::$app->redisCache;
        $key       = __METHOD__ . "_" . $roundid . "_" . $turnid;
        $comresult = $filecache->get($key);
        if (!$comresult) {
            $sql       = "select * from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} and turnid={$turnid}";
            $command   = TGuessJewelRound::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set($key, $comresult, ($comresult && $comresult['status'] == self::STATUS_GAME_OVER) ? 60 : 1);
        }
        return $comresult;
    }

    public static function getResult($blockhash) {
        $lastroundconfig = self::getLastRound();
        $crc16           = \app\models\CUtil::genCRC($blockhash);
        $rand            = $crc16 / 65536;
        if ($rand <= $lastroundconfig['box1chance']) {
            $resultboxid = 1;
        } elseif ($rand <= ($lastroundconfig['box1chance'] + $lastroundconfig['box2chance'])) {
            $resultboxid = 2;
        } elseif ($rand <= ($lastroundconfig['box1chance'] + $lastroundconfig['box2chance'] + $lastroundconfig['box3chance'])) {
            $resultboxid = 3;
        } elseif ($rand <= ($lastroundconfig['box1chance'] + $lastroundconfig['box2chance'] + $lastroundconfig['box3chance'] + $lastroundconfig['box4chance'])) {
            $resultboxid = 4;
        }
        return $resultboxid;
    }

}
