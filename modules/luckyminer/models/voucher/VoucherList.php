<?php

namespace app\modules\luckyminer\models\voucher;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;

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
class VoucherList extends \yii\db\ActiveRecord {

    const VOUCHER_OPEN = true;

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_voucher_list';
        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'date'   => "int(11)  NOT NULL DEFAULT '0' COMMENT 'create date'",
                    'code'   => "varchar(16) NOT NULL",
                    'crypto' => "varchar(8) COLLATE utf8_bin NOT NULL",
                    'userid' => "int(11) NOT NULL default 0",
                    'amount' => "float(5,2)  NOT NULL DEFAULT 0  COMMENT 'voucher amount 0.5-2'",
                    'status' => "int(3) NOT NULL DEFAULT '0' COMMENT 'Status 0:valid 1:used,2:expired'",
                    'ctime'  => "int(11) NOT NULL DEFAULT '0' COMMENT 'create time'",
                    'utime'  => "int(11) NOT NULL DEFAULT '0' COMMENT 'create time'",
                    'expire' => "int(11)  NOT NULL DEFAULT '0' COMMENT 'Expire time'",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('date', 'code'))->execute();
                $command->createIndex("index_userid", $tableName, array('userid'))->execute();
            }
        }

        return self::$tablename = $tableName;
    }

    public static function getDb() {
        return Yii::$app->db_luckyminer;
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
            self::$instance = new TGuessJewel();
        }
        return self::$instance;
    }

    /**
     * 获取代金券列表
     * @param type $userid
     * @param string $begin_date like "20190101"
     * @return type
     */
    public static function getListByUserId($userid, $crypto, $begin_date = false) {
        $time   = time();
        $bgdate = $begin_date ? $begin_date : date("Ymd", $time - 10 * 24 * 60 * 60);

        $sql = "select date,code,amount,expire,status from " . self::tableName() . " where crypto=:crypto date>:date and userid=:userid order by date desc";
        $cmd = self::getDb()->createCommand($sql);
        $cmd->bindParam(":crypto", $crypto);
        $cmd->bindParam(":date", $bgdate);
        $cmd->bindParam(":userid", $userid);
        $all = $cmd->queryAll();
        return $all;
    }

    public static function updateVCodeForUse($userid, $crypto, $code) {
        try {
            $time   = time();
            $status = 1;

            $cnn = self::getDb()->beginTransaction();
            $sql = "update " . self::tableName() . " set utime=:utime,status=:status where  crypto=:crypto and userid=:userid and code=:code and status=0 and expire>:time ";
            $cmd = self::getDb()->createCommand($sql);
            $cmd->bindParam(":crypto", $crypto);
            $cmd->bindParam(":utime", $time);
            $cmd->bindParam(":time", $time);
            $cmd->bindParam(":status", $status);
            $cmd->bindParam(":userid", $userid);
            $cmd->bindParam(":code", $code);
            $ret = $cmd->execute();
            $cnn->commit();
            if ($ret) {
                return true;
            }
        } catch (Exception $ex) {
            $cnn->rollBack();
        }
        return false;
    }

    /**
     * 某日是否使用过
     * @param type $user_id
     * @param type $code
     * @return type
     */
    public static function dateUsed($user_id, $crypto, $date = false) {
        $date  = $date ? $date : date("Ymd");
        $stime = strtotime($date);
        $etime = $stime + 24 * 60 * 60;
        $sql   = "select * from " . self::tableName() . " where crypto=:crypto and userid=:userid and utime>0 and  utime>:utime and utime<:etime";
        $cmd   = self::getDb()->createCommand($sql);
        $cmd->bindParam(":crypto", $crypto);
        $cmd->bindParam(":userid", $user_id);
        $cmd->bindParam(":utime", $stime);
        $cmd->bindParam(":etime", $etime);
        $all   = $cmd->queryOne();
        return $all && count($all) > 0 ? TRUE : FALSE;
    }

    /**
     * 是否使用
     * @param type $user_id
     * @param type $code
     * @return type
     */
    public static function isUsed($user_id, $crypto, $code) {
        $time = time();
        $sql  = "select date,code,amount,expire,status from " . self::tableName() . " where crypto=:crypto and userid=:userid and code=:code order by date desc";
        $cmd  = self::getDb()->createCommand($sql);
        $cmd->bindParam(":crypto", $crypto);
        $cmd->bindParam(":code", $code);
        $cmd->bindParam(":userid", $user_id);
        $all  = $cmd->queryOne();
        return $all;
    }

    /**
     * 获取代金券列表
     * @param type $userid
     * @param string $begin_date like "20190101"
     * @return type
     */
    public static function getVoucherByUserId($userid, $crypto, $date = false) {
        $time   = time();
        $bgdate = $date ? $date : date("Ymd");

        $sql = "select date,code,amount,expire,status from " . self::tableName() . " where crypto=:crypto and date=:date and userid=:userid order by date desc";
        $cmd = self::getDb()->createCommand($sql);
        $cmd->bindParam(":crypto", $crypto);
        $cmd->bindParam(":date", $bgdate);
        $cmd->bindParam(":userid", $userid);
        $all = $cmd->queryOne();
        return $all;
    }

    /**
     * 获取用户代金券列表
     * @param type $userid
     * @param string $begin_date like "20190101"
     * @return type
     */
    public static function getVoucher($userid, $crypto) {
        $time   = time();
        $bgdate = date("Ymd");
        $expire = $time + 3 * 60 * 60 * 24;

        $sql = "update " . self::tableName() . " set userid=:userid where  crypto=:crypto and date=:date and userid=0 and 0 in  (select t.cnt from (select count(*) as cnt from " . self::tableName() . " where date=:date and userid=:userid ) t) limit 1";
        $cmd = self::getDb()->createCommand($sql);
        $cmd->bindParam(":crypto", $crypto);
        $cmd->bindParam(":userid", $userid);
        $cmd->bindParam(":date", $bgdate);
        return $cmd->execute();
    }

    /**
     * 获取代金券列表
     * @param type $userid
     * @param string $begin_date like "20190101"
     * @return type
     */
    public static function getVoucherByCode($crypto, $code, $expire = false) {
        $expire = $expire ? $expire : time();
        $sql    = "select * from " . self::tableName() . " where  crypto=:crypto and code=:code and expire>:expire";
        $cmd    = self::getDb()->createCommand($sql);
        $cmd->bindParam(":crypto", $crypto);
        $cmd->bindParam(":code", $code);
        $cmd->bindParam(":expire", $expire);
        return $cmd->queryOne();
    }

    /**
     * 
     * @return boolean
     */
    public static function isWorking() {
        if (self::VOUCHER_OPEN) {
            $bgdate = date("Ymd");
            $sql    = "select count(*) cnt from " . self::tableName() . " where date=:date ";
            $cmd    = self::getDb()->createCommand($sql);
            $cmd->bindParam(":date", $bgdate);
            $ret    = $cmd->queryOne();
            if ($ret && isset($ret['cnt']) && $ret['cnt']) {
                return ['date' => $bgdate, 'start' => '09:00'];
            }
        }
        return false;
    }

    /**
     * 
     * @param type $date
     */
    public static function setRedis($date) {
        $redisCache = Yii::$app->redisCache;
    }

}
