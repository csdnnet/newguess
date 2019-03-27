<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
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

    const GAME_NAME                   = "mineraward";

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
    const DEALTA_SELETEMENT_BLOCK_NUM = 1;
    const REWARD_SCALE                = 0.97; //返奖比例，0.03为平台收入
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
