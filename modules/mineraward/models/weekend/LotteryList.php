<?php

namespace app\modules\mineraward\models\weekend;

use Yii;
use yii\base\Exception;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameFollow;
use app\modules\mineraward\models\TGameUser;
use app\modules\mineraward\models\CrystalAsset;

/**
 * This is the model class for table "t_game_guess_jewel".
 *
 * The followings are the available columns in table 't_game_guess_jewel':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $box1
 * @property integer $box2
 * @property integer $box3
 * @property integer $box4
 * @property integer $status
 * @property integer $ctime
 * @property integer $expire
 */
class LotteryList extends \yii\db\ActiveRecord {

    const LOTTERY_OPEN                 = true;
    const LOTTERY_AWARD                = 5500;
    const LOTTERY_STATUS_WORKING       = 0;
    const LOTTERY_STATUS_SETTLEMENTING = 1;
    const LOTTERY_STATUS_SETTLEMENTEND = 2;

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_lottery_list';
        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'date'           => "varchar(32)",
                    'block_info'     => "varchar(512) default ''",
                    'start_time'     => "varchar(32) default '0' COMMENT  'start time like 2019-03-03-10 10:00:00'",
                    'end_time'       => "varchar(32) default '0'  COMMENT  'end time like 2019-03-03-10 10:00:00'",
                    'total_award'    => "float(8,2)  NOT NULL DEFAULT 0  COMMENT 'award amount'",
                    'status'         => "int(3) NOT NULL DEFAULT 0 COMMENT 'Status 0:working 1:settelementing,2:settelemented'",
                    'awardlist'      => "varchar(512) default '' comment 'award list detail'",
                    'settlementlist' => "varchar(512) default '' comment 'settlement list detail'",
                    'ctime'          => "int(11)  DEFAULT '0' COMMENT 'create time'",
                    'utime'          => "int(11)  DEFAULT '0' COMMENT 'create time'",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('date'))->execute();
            }
        }
        return self::$tablename = $tableName;
    }

    public static function getDb() {
        return Yii::$app->db_mineraward;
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
            self::$instance = new LotteryList();
        }
        return self::$instance;
    }

    /**
     * 
     * @return boolean
     */
    public static function isWorking() {
        if (self::LOTTERY_OPEN) {
            $ret = LotteryList::model()->getNewItem();
            if ($ret && isset($ret['status']) && $ret['status'] == 0) {
                $start_time = strtotime($ret['start_time']);
                $end_time   = strtotime($ret['end_time']);
                $time       = time();
                if ($time < $end_time && $time > $start_time) {
                    return true;
                }
            }
        }
        return false;
    }

    public function getNewItem($fresh = false) {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . "_new_item";
        $item  = $cache->get($key);
        if (!$item || $fresh) {
            $date = date("Ymd");
            $sql  = "select * from " . self::tableName() . " where date<=:date order by date desc limit 1";
            $cmd  = self::getDb()->createCommand($sql);
            $cmd->bindParam(":date", $date);
            $item = $cmd->queryOne();
            $cache->set($key, $item, $item['status'] < self::LOTTERY_STATUS_SETTLEMENTEND ? 30 : 60 * 60);
        }
        return $item;
    }

    public function settlement() {
        if (self::LOTTERY_OPEN) {
            $ret     = $this->getNewItem(TRUE);
            $lottery = new Lottery();
            $lottery->saveOrderid($ret);
            if ($ret && isset($ret['status']) && $ret['status'] == self::LOTTERY_STATUS_WORKING && time() > strtotime($ret['end_time'])) {
                $start_time = strtotime($ret['start_time']);
                $end_time   = strtotime($ret['end_time']);
                $status     = TGuessJewelRound::STATUS_GAME_OVER;
                $sql        = "select * from " . TGuessJewelRound::tableName() . " where ctime>:ctime  and status=:status order by ctime desc limit 1";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $command->bindParam(":ctime", $end_time);
                $command->bindParam(":status", $status);
                $round      = $command->queryOne();
                if ($round) {
                    $block   = json_decode($round['settlement_block'], true);
                    $hash    = $block['blockHash'];
                    $crc16   = YII_ENV_DEV ? 25435 : \app\models\CUtil::genCRC($hash);
                    $sql     = "select * from " . Lottery::tableName() . " where ctime>=:ctime and ctime<=:etime and  crc16=:crc16 and (100-amount)<0.01";
                    $command = Lottery::getDb()->createCommand($sql);
                    $command->bindParam(":ctime", $start_time);
                    $command->bindParam(":etime", $end_time);
                    $command->bindParam(":crc16", $crc16);
                    $all     = $command->queryAll();
                    $items   = [];
                    if ($all && count($all) > 0) {
                        $count = count($all);
                        $award = floor(self::LOTTERY_AWARD / $count * 100) / 100;
                        foreach ($all as $value) {
                            $item['orderid']  = $value['orderid'];
                            $item['amount']   = $value['amount'];
                            $item['userid']   = $value['userid'];
                            $info             = TGameUser::getDetailInfo($item['userid']);
                            $nickname         = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                            $item['nickname'] = $nickname;
                            $item['ctime']    = $value['ctime'];
                            $item['award']    = $award;
                            $items[]          = $item;
                        }
                    } else {
                        $sql     = "select * from " . Lottery::tableName() . " where ctime>=:ctime and ctime<=:etime and  crc16=:crc16 and amount>=10";
                        $command = Lottery::getDb()->createCommand($sql);
                        $command->bindParam(":ctime", $start_time);
                        $command->bindParam(":etime", $end_time);
                        $command->bindParam(":crc16", $crc16);
                        $all     = $command->queryAll();
                        if ($all && count($all) > 0) {
                            $count = count($all);
                            $award = floor(self::LOTTERY_AWARD * 10 / 11 / $count * 100) / 100;
                            foreach ($all as $value) {
                                $item['orderid']  = $value['orderid'];
                                $item['amount']   = $value['amount'];
                                $item['userid']   = $value['userid'];
                                $info             = TGameUser::getDetailInfo($item['userid']);
                                $nickname         = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                                $item['nickname'] = $nickname;
                                $item['ctime']    = $value['ctime'];
                                $item['award']    = $award;
                                $items[]          = $item;
                            }
                        }

                        $sql     = "select * from " . Lottery::tableName() . " where ctime>=:ctime and ctime<=:etime and  crc16=:crc16 and amount<10";
                        $command = Lottery::getDb()->createCommand($sql);
                        $command->bindParam(":ctime", $start_time);
                        $command->bindParam(":etime", $end_time);
                        $command->bindParam(":crc16", $crc16);
                        $all     = $command->queryAll();
                        if ($all && count($all) > 0) {
                            $count = count($all);
                            $award = floor(self::LOTTERY_AWARD / 11 / $count * 100) / 100;
                            foreach ($all as $value) {
                                $item['orderid']  = $value['orderid'];
                                $item['amount']   = $value['amount'];
                                $item['userid']   = $value['userid'];
                                $info             = TGameUser::getDetailInfo($item['userid']);
                                $nickname         = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                                $item['nickname'] = $nickname;
                                $item['ctime']    = $value['ctime'];
                                $item['award']    = $award;
                                $items[]          = $item;
                            }
                        }
                    }
                    $status     = self::LOTTERY_STATUS_SETTLEMENTING;
                    $awardlist  = json_encode($items);
                    $block_info = $round['settlement_block'];
                    $sql        = "update " . self::tableName() . " set status=:status,awardlist=:awardlist,block_info=:block_info where status=" . self::LOTTERY_STATUS_WORKING . "  and date=" . $ret['date'];
                    $command    = self::getDb()->createCommand($sql);
                    $command->bindParam(":block_info", $block_info);
                    $command->bindParam(":status", $status);
                    $command->bindParam(":awardlist", $awardlist);
                    $command->execute();
                }
            }

            $ret = $this->getNewItem(TRUE);
            if ($ret && isset($ret['status']) && $ret['status'] == self::LOTTERY_STATUS_SETTLEMENTING && time() > strtotime($ret['end_time'])) {
                $status  = self::LOTTERY_STATUS_SETTLEMENTEND;
                $sql     = "update " . self::tableName() . " set status=:status  where status=" . self::LOTTERY_STATUS_SETTLEMENTING . "  and date=" . $ret['date'];
                $command = self::getDb()->createCommand($sql);
                $command->bindParam(":status", $status);
                $r       = $command->execute();
                if (!!$r) {
                    $awardlist            = json_decode($ret['awardlist'], TRUE);
                    $crystalassetinstance = \app\modules\mineraward\models\CrystalAsset::getInstance();
                    if ($awardlist && count($awardlist) > 0) {
                        $settlementlist = [];
                        foreach ($awardlist as $item) {
                            $r               = $crystalassetinstance->harvest($item['userid'], CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $item['award']);
                            $item['orderid'] = ($r['r'] == 0) ? (isset($r['orderid']) ? $r['orderid'] : '') : '获取幸运奖失败！';
                            if ($r['r'] != 0) {
                                TGameFollow::saveFollow($item['userid'], $item['award'], TGameFollow::TYPE_LOTTERY_AWARD_FAILED, isset($r['orderid']) ? $r['orderid'] : '');
                                echo "用户{$item['userid']}获取幸运奖{$item['award']}GXC失败！缘由：" . json_encode($r) . "\n";
                                CUtil::writeLog(__FUNCTION__, 0, "用户{$item['userid']}获取幸运奖{$item['award']}GXC失败！缘由：" . json_encode($r), 0, 'error', __METHOD__);
                            } else {
                                TGameFollow::saveFollow($item['userid'], $item['award'], TGameFollow::TYPE_LOTTERY_AWARD, isset($r['orderid']) ? $r['orderid'] : '');
                            }
                            $settlementlist[] = $item;
                        }
                        $sql            = "update " . self::tableName() . " set  settlementlist=:settlementlist where status=" . self::LOTTERY_STATUS_SETTLEMENTEND . "  and date=" . $ret['date'];
                        $command        = self::getDb()->createCommand($sql);
                        $settlementlist = json_encode($settlementlist);
                        $command->bindParam(":settlementlist", $settlementlist);
                        $command->execute();
                    }
                }
            }
        }
        return false;
    }

}
