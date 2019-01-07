<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
use yii\base\Exception;
use app\modules\mineraward\models\GXCApi;

/**
 * This is the model class for table "t_game_jewel_follow".
 *
 * The followings are the available columns in table 't_game_jewel_follow':
 * @property integer $id
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $cost
 * @property string $game
 */
class TGameUser extends CGameActiveRecord {

    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        $logTableName = 't_game_user';
        $db           = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $logTableName")->queryAll();
        } catch (Exception $e) {
            $command      = $db->createCommand();
            $tableOptions = "AUTO_INCREMENT=65956 CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $command->createTable($logTableName, array(
                'id'       => 'pk',
                'userid'   => 'varchar(64) NOT NULL',
                'uuid'     => 'varchar(64) NOT NULL',
                'status'   => "int(11) DEFAULT '1'",
                'cost'     => 'decimal(20,8) default 0',
                'ctime'    => 'int(11) default 0',
                'nickname' => "varchar(64)  default '' COMMENT 'nickname'",
                'extint'   => 'int(11) default 0',
                'code'     => 'varchar(32) default NULL'
                    ), $tableOptions)->execute();
            $command->createIndex("index_userid", $logTableName, array('userid'))->execute();
        }
        return $logTableName;
    }

    public static function getGameUserInfoByUid($UID) {
        $redis    = Yii::$app->redis;
        $userinfo = $redis->get(__FUNCTION__ . $UID);
        if (!$userinfo) {
            $sql = "select * from " . self::tableName() . " where userid=:userid ";
            $r   = self::getDb()->createCommand($sql)->bindParam(":userid", $UID)->queryOne();
            if ($r && isset($r['id'])) {
                $redis->set(__FUNCTION__ . $UID, json_encode($r), "EX", 3 * 60);
                return $r;
            }
            return false;
        } else {
            $r = json_decode($userinfo, true);
            return $r;
        }
    }

    public static function getGameUserInfoByUserid($userid) {
        $redis    = Yii::$app->redis;
        $userinfo = $redis->get(__FUNCTION__ . $userid);
        if (!$userinfo) {
            $sql = "select * from " . self::tableName() . " where id=:id ";
            $r   = self::getDb()->createCommand($sql)->bindParam(":id", $userid)->queryOne();
            if ($r && isset($r['id'])) {
                $redis->set(__FUNCTION__ . $userid, json_encode($r), "EX", 3 * 60);
                return $r;
            }
            return false;
        } else {
            $r = json_decode($userinfo, true);
            return $r;
        }
    }

    public static function getUserIdByUID($UID) {
        $r = self::getGameUserInfoByUid($UID);
        if ($r && isset($r['id'])) {
            return $r['id'];
        }
        return false;
    }

    public static function getUIDByUserId($user_id) {
        $r = self::getGameUserInfoByUserid($user_id);
        if ($r) {
            return $r['userid'];
        }
        return false;
    }

    public static function getSharedByUserId($user_id) {
        $r = self::getGameUserInfoByUserid($user_id);
        if ($r) {
            return $r['extint'];
        }
        return false;
    }

    public static function updateGameUser($UID, $uuid, $shared = 0) {
        $start   = microtime(true);
        $code    = 0;
        $ctime   = time();
        $sql     = "insert into " . self::tableName() . "(userid,uuid,code,ctime,extint)value(:userid,:uuid,:code,:ctime,:extint)";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":userid", $UID);
        $command->bindParam(":uuid", $uuid);
        $command->bindParam(":code", $code);
        $command->bindParam(":ctime", $ctime);
        $command->bindParam(":extint", $shared);
        $r       = $command->execute();
        if ($r) {
            $userid = self::getUserIdByUID($UID);
            $code   = self::getSharedCodeByUserid($userid);
            \app\models\CUtil::writeLog(__FUNCTION__, 99, "new user enter the game:{$UID},$uuid,$shared", microtime(TRUE) - $start, 'info', __METHOD__);
            return true;
        }
        return false;
    }

    public static function getDetailInfo($userid) {
        $redis    = Yii::$app->redis;
        $userinfo = $redis->get(__FUNCTION__ . $userid);
        if (!$userinfo) {
            $r = GXCApi::getUserInfo($userid);
            if ($r['code'] == "success" || $r['code'] == 100) {
                $redis->set(__FUNCTION__ . $userid, json_encode($r['data']), "EX", 3 * 60);
                return $r['data'];
            }
            return false;
        } else {
            $r = json_decode($userinfo, true);
            return $r;
        }
    }

    public static function getSharedCodeByUserid($user_id) {
        $r = self::getGameUserInfoByUserid($user_id);
        if ($r && $r['code']) {
            return $r['code'];
        }
        $result = GXCApi::getShareCode($user_id);
        if ($result && isset($result['code']) && ($result['code'] == "success" || $result['code'] == 100)) {
            $code    = $result['data'];
            $sql     = "update " . self::tableName() . " set code=:code where id=:id ";
            $command = self::getDb()->createCommand($sql);
            $command->bindParam(":code", $code);
            $command->bindParam(":id", $user_id);
            $command->execute();
            return $code;
        }
        return false;
    }

    public static function isFresh($userid, $date) {
        $time    = strtotime($date);
        $endtime = $time + 60 * 60 * 24;
        $info    = self::getGameUserInfoByUserid($userid);
        if ($info && $info['ctime'] > $time && $info['ctime'] < $endtime) {
            return true;
        }
        return false;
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
            self::$instance = new TGameJewelFollow();
        }
        return self::$instance;
    }

}
