<?php

namespace app\modules\luckyeosminer\models;

use Yii;
use app\modules\luckyeosminer\components\CGameActiveRecord;
use yii\base\Exception;
use app\modules\luckyeosminer\models\GXCApi;

/**
 * This is the model class for table "t_game_jewel_follow".
 *
 * The followings are the available columns in table 't_game_jewel_follow':
 * @property integer $id
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $account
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
                'account'   => 'varchar(64) NOT NULL',
                'uuid'     => 'varchar(64) NOT NULL',
                'status'   => "int(11) DEFAULT '1'",
                'cost'     => 'decimal(20,8) default 0',
                'ctime'    => 'int(11) default 0',
                'nickname' => "varchar(64)  default '' COMMENT 'nickname'",
                'extint'   => 'int(11) default 0',
                'code'     => 'varchar(32) default NULL'
                    ), $tableOptions)->execute();
            $command->createIndex("index_account", $logTableName, array('account'))->execute();
        }
        return $logTableName;
    }

    public static function getGameUserInfoByUid($UID) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $UID);
        if (!$userinfo) {
            $sql      = "select * from " . self::tableName() . " where account=:account ";
            $userinfo = self::getDb()->createCommand($sql)->bindParam(":account", $UID)->queryOne();
            if ($userinfo && isset($userinfo['id'])) {
                $redis->set(__METHOD__ . $UID, $userinfo, 3 * 60);
                return $userinfo;
            }
            return false;
        } else {
            return $userinfo;
        }
    }

    public static function getGameUserInfoByUserid($account) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $account);
        if (!$userinfo) {
            $sql      = "select * from " . self::tableName() . " where id=:id ";
            $userinfo = self::getDb()->createCommand($sql)->bindParam(":id", $account)->queryOne();
            if ($userinfo && isset($userinfo['id'])) {
                $redis->set(__METHOD__ . $account, $userinfo, 3 * 60);
                return $userinfo;
            }
            return false;
        } else {
            return $userinfo;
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
            return $r['account'];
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
        $sql     = "insert into " . self::tableName() . "(account,uuid,code,ctime,extint)value(:account,:uuid,:code,:ctime,:extint)";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":account", $UID);
        $command->bindParam(":uuid", $uuid);
        $command->bindParam(":code", $code);
        $command->bindParam(":ctime", $ctime);
        $command->bindParam(":extint", $shared);
        $r       = $command->execute();
        if ($r) {
            $account = self::getUserIdByUID($UID);
            $code   = self::getSharedCodeByUserid($account);
            \app\models\CUtil::writeLog(__FUNCTION__, 99, "new user enter the game:{$UID},$uuid,$shared", microtime(TRUE) - $start, 'info', __METHOD__);
            return true;
        }
        return false;
    }

    public static function getDetailInfo($account) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $account);
        if (!$userinfo) {
            $r = GXCApi::getUserInfo($account);
            if ($r['code'] == "success" || $r['code'] == 100) {
                $redis->set(__METHOD__ . $account, $r['data'],  3 * 60);
                return $r['data'];
            }
            return false;
        } else {
            return $userinfo;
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

    public static function isFresh($account, $date) {
        $time    = strtotime($date);
        $endtime = $time + 60 * 60 * 24;
        $info    = self::getGameUserInfoByUserid($account);
        if ($info && $info['ctime'] > $time && $info['ctime'] < $endtime) {
            return true;
        }
        return false;
    }

}
