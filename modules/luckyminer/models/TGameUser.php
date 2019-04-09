<?php

namespace app\modules\luckyminer\models;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;
use app\modules\luckyminer\models\PlatformApi;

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

    const CHECK_TOKEN_CACHE_PRE = "luck_miner_game_user_check_token_";

    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        $tableName = 't_game_user';
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $command      = $db->createCommand();
            $tableOptions = "AUTO_INCREMENT=65956 CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $command->createTable($tableName, array(
                'id'      => 'pk',
                'account' => 'varchar(64) NOT NULL',
                'status'  => "int(11) DEFAULT '1'",
                'ctime'   => 'int(11) default 0',
                'utime'   => 'int(11) default 0',
                'code'    => "varchar(64) default NULL COMMENT 'share code'",
                'shared'  => "varchar(64) default ''",
                    ), $tableOptions)->execute();
//            $command->createCommand()->addPrimaryKey($tableName . "_key", $tableName, array('account'))->execute();
            $command->createIndex("index_account", $tableName, array('account'), true)->execute();
            $command->createIndex("index_code", $tableName, array('code'), true)->execute();
        }
        return $tableName;
    }

    public static function getGameUserInfoByAccount($account) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $account);
        if (!$userinfo) {
            $sql      = "select * from " . self::tableName() . " where account=:account ";
            $userinfo = self::getDb()->createCommand($sql)->bindParam(":account", $account)->queryOne();
            if ($userinfo && isset($userinfo['id'])) {
                $redis->set(__METHOD__ . $account, $userinfo, 3 * 60);
                return $userinfo;
            }
            return false;
        } else {
            return $userinfo;
        }
    }

    public static function getGameUserInfoByUserid($userid) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $userid);
        if (!$userinfo) {
            $sql      = "select * from " . self::tableName() . " where id=:userid ";
            $userinfo = self::getDb()->createCommand($sql)->bindParam(":userid", $userid)->queryOne();
            if ($userinfo && isset($userinfo['id'])) {
                $redis->set(__METHOD__ . $userid, $userinfo, 3 * 60);
                return $userinfo;
            }
            return false;
        } else {
            return $userinfo;
        }
    }

    public static function getUseridByAccount($account) {
        $r = self::getGameUserInfoByAccount($account);
        if ($r) {
            return $r['id'];
        }
        return false;
    }

    public static function getSharedByAccount($account) {
        $r = self::getGameUserInfoByAccount($account);
        if ($r) {
            return $r['shared'];
        }
        return false;
    }

    public static function getSharedByUserid($userid) {
        $r = self::getGameUserInfoByUserid($userid);
        if ($r) {
            return $r['shared'];
        }
        return false;
    }

    public static function updateGameUser($account, $shared = 0) {
        $start   = microtime(true);
        $code    = 0;
        $ctime   = time();
        $sql     = "insert into " . self::tableName() . "(account,shared,ctime)value(:account,:shared,:ctime)";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":account", $account);
        $command->bindParam(":shared", $shared);
        $command->bindParam(":ctime", $ctime);
        $r       = $command->execute();
        if ($r) {
            $userid = self::getUseridByAccount($account);
            $code   = self::getSharedCodeByUserid($userid);
            if ($userid && $code) {
                \app\models\CUtil::writeLog(__FUNCTION__, 99, "new user enter the game:{$account},{$shared},{$ctime}", microtime(TRUE) - $start, 'info', __METHOD__);
                return true;
            }
        }
        return false;
    }

    public static function getDetailInfo($access_token) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $access_token);
        if (!$userinfo) {
            $filecache = Yii::$app->redisCache;
            $info      = $filecache->get($access_token);
            if ($info && isset($info['user_id'])) {
                $redis->set(__METHOD__ . $access_token, $info, 3 * 60);
                return $info;
            }
            return false;
        }
        return $userinfo;
    }

    public static function getSharedCodeByUserid($userid) {
        $r = self::getGameUserInfoByUserid($userid);
        if ($r && $r['code']) {
            return $r['code'];
        }
        $code    = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
        $sql     = "update " . self::tableName() . " set code=:code where id=:id ";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":code", $code);
        $command->bindParam(":id", $userid);
        $command->execute();
        return $code;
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

    public static function getUserinfoByToken($access_token) {
        $filecache = Yii::$app->redisCache;
        $info      = $filecache->get($access_token);
        if ($info && isset($info['user_id'])) {
            return $info;
        }
        return false;
    }

    public static function setUserInfoByToken($access_token, $userinfo) {
        Yii::$app->redisCache->set($access_token, $userinfo, 7 * 24 * 60 * 60);
    }

    public static function getTokenByUserid($user_id) {
        $filecache    = Yii::$app->redisCache;
        $access_token = $filecache->get(TGameUser::CHECK_TOKEN_CACHE_PRE . $user_id);
        return $access_token;
    }

    public static function setTokenByUserid($user_id, $access_token) {
        Yii::$app->redisCache->set(TGameUser::CHECK_TOKEN_CACHE_PRE . $user_id, $access_token, 7 * 24 * 60 * 60);
    }

}
