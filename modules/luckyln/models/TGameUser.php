<?php

namespace app\modules\luckyln\models;

use Yii;
use app\modules\luckyln\components\CGameActiveRecord;
use yii\base\Exception;
use app\modules\luckyln\models\GXCApi;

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
                'id'         => 'pk',
                'account'    => 'varchar(64) NOT NULL',
                'token'      => 'varchar(64) NOT NULL',
                'status'     => "int(11) DEFAULT '1'",
                'ctime'      => 'int(11) default 0',
                'sharedcode' => "varchar(64) default NULL COMMENT 'share code'",
                'shared'     => "varchar(64) default ''",
                    ), $tableOptions)->execute();
//            $command->createCommand()->addPrimaryKey($tableName . "_key", $tableName, array('account'))->execute();
            $command->createIndex("index_account", $tableName, array('account'), true)->execute();
            $command->createIndex("index_token", $tableName, array('token'), true)->execute();
        }
        return $tableName;
    }

    public static function saveToken($userid, $token) {
        $cache = \Yii::$app->redisCache;
        $key   = "lbank_" . $userid . "_token";
        $cache->set($key, $token, 24 * 60 * 60);
    }

    public static function getToken($userid) {
        $cache = \Yii::$app->redisCache;
        $key   = "lbank_" . $userid . "_token";
        return $cache->get($key);
    }

    public static function getGameUserInfoByUserid($userid) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $userid);
        if (!$userinfo) {
            $sql      = "select * from " . self::tableName() . " where userid=:userid ";
            $userinfo = self::getDb()->createCommand($sql)->bindParam(":userid", $userid)->queryOne();
            if ($userinfo && isset($userinfo['userid'])) {
                $redis->set(__METHOD__ . $userid, $userinfo, 3 * 60);
                return $userinfo;
            }
            return false;
        } else {
            return $userinfo;
        }
    }

    public static function getSharedByUserId($user_id) {
        $r = self::getGameUserInfoByUserid($user_id);
        if ($r) {
            return $r['shared'];
        }
        return false;
    }

    public static function updateGameUser($userid, $nickname = 'unknown', $shared = 0) {
        $start   = microtime(true);
        $code    = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
        $ctime   = time();
        $sql     = "insert into " . self::tableName() . "(userid,nickname,code,ctime,shared)value(:userid,:nickname,:code,:ctime,:shared)";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":userid", $userid);
        $command->bindParam(":nickname", $nickname);
        $command->bindParam(":code", $code);
        $command->bindParam(":ctime", $ctime);
        $command->bindParam(":shared", $shared);
        $r       = $command->execute();
        if ($r) {
            $code = self::getSharedCodeByUserid($userid);
            \app\models\CUtil::writeLog(__FUNCTION__, 99, "new user enter the game:{$userid},$shared", microtime(TRUE) - $start, 'info', __METHOD__);
            return true;
        }
        return false;
    }

    public static function getDetailInfo($userid) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $userid);
        if (!$userinfo) {
            $r = self::getGameUserInfoByUserid($userid);
            if ($r) {
                $redis->set(__METHOD__ . $userid, $r, 3 * 60);
                return $r;
            }
            return false;
        } else {
            return $userinfo;
        }
    }

    public static function getSharedCodeByUserid($userid) {
        $r = self::getGameUserInfoByUserid($userid);
        if ($r && $r['code']) {
            return $r['code'];
        }
        $code    = substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
        $sql     = "update " . self::tableName() . " set code=:code where userid=:userid ";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":code", $code);
        $command->bindParam(":userid", $userid);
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

}
