<?php

namespace app\modules\mineraward\models;

use Yii;
use yii\base\Exception;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\CollectRecord;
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
class Lottery extends \yii\db\ActiveRecord {

    const LOTTERY_OPEN = LotteryList::LOTTERY_OPEN;

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_lottery';
        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'orderid' => "varchar(64) NOT NULL",
                    'userid'  => "varchar(64) NOT NULL",
                    'amount'  => "float(8,4) NOT NULL DEFAULT '0' COMMENT 'create time'",
                    'crc16'   => "int(11) NOT NULL DEFAULT '0' COMMENT 'order id crc16'",
                    'ctime'   => "int(11) NOT NULL DEFAULT '0' COMMENT 'create time'",
                    'utime'   => "int(11) NOT NULL DEFAULT '0' COMMENT 'create time'",
                    'extint'  => "int(11) DEFAULT '0' ",
                    'extstr'  => "varchar(32) DEFAULT '' ",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('orderid'))->execute();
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
            self::$instance = new Lottery();
        }
        return self::$instance;
    }

    /**
     * 
     * @param type $item
     * @return boolean  
     */
    public function saveOrderid($item) {
        if (self::LOTTERY_OPEN) {
            $ret = $item;
            if ($ret && isset($ret['status']) && $ret['status'] == 0 && time() > strtotime($ret['start_time'])) {
                $start_time = strtotime($ret['start_time']);
                $end_time   = strtotime($ret['end_time']);
                $r          = self::getDb()->createCommand("select * from " . self::tableName() . " order by ctime desc limit 1")->queryOne();
                $bgorderid  = FALSE;
                if ($r) {
                    $bgorderid = $r['orderid'];
                }

                $status  = TGuessJewelRound::STATUS_GAME_OVER;
                $sql     = "select * from " . TGuessJewelRound::tableName() . " where ctime>:ctime  and status=:status order by ctime asc limit 1";
                $command = TGuessJewelRound::getDb()->createCommand($sql);
                $command->bindParam(":ctime", $end_time);
                $command->bindParam(":status", $status);
                $round   = $command->queryOne();

                if ($round) {
                    $end_time = $round['ctime'];
                }

                $sql = "select * from " . CollectRecord::tableName()
                        . " where ctime>={$start_time} and ctime<={$end_time} and amount>=1 and type=" . CrystalAsset::HAVEST_TYPE_PUT . ($bgorderid ? " and orderid>'{$bgorderid}'" : "");
                $all = CollectRecord::getDb()->createCommand($sql)->queryAll();
                foreach ($all as $value) {
                    $orderid = $value['orderid'];
                    $userid  = $value['userid'];
                    $amount  = $value['amount'];
                    $crc16   = \app\models\CUtil::genCRC($orderid);
                    $ctime   = $value['ctime'];
                    $sql     = "insert into " . self::tableName() . "(orderid,userid,amount,crc16,ctime)value(:orderid,:userid,:amount,:crc16,:ctime) ON DUPLICATE KEY UPDATE utime=" . $ctime;
                    $command = self::getDb()->createCommand($sql);
                    $command->bindParam(":orderid", $orderid);
                    $command->bindParam(":userid", $userid);
                    $command->bindParam(":amount", $amount);
                    $command->bindParam(":crc16", $crc16);
                    $command->bindParam(":ctime", $ctime);
                    $command->execute();
                }
                if (!!$round) {
                    return true;
                }
            }
        }
        return false;
    }

}
