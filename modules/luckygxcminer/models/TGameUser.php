<?php

namespace app\modules\luckygxcminer\models;

use Yii;
use app\modules\luckygxcminer\components\CGameActiveRecord;
use yii\base\Exception;
use app\modules\luckygxcminer\models\GXCApi;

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
        $tableName = 't_game_user';
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $command      = $db->createCommand();
            $tableOptions = "  CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $command->createTable($tableName, array(
                'account' => 'varchar(64) NOT NULL',
                'status'  => "int(11) DEFAULT '1'",
                'ctime'   => 'int(11) default 0',
                'utime'   => 'int(11) default 0',
                'shared'  => 'varchar(64) default ""',
                'agent'   => 'varchar(64) default ""',
                'code'    => 'varchar(32) default NULL'
                    ), $tableOptions)->execute();
            $command->addPrimaryKey($tableName . "_key", $tableName, array('account'))->execute();
            $command->createIndex("index_code", $tableName, array('code'))->execute();
        }
        return $tableName;
    }

    public static function getGameUserInfoByAccount($account) {
        $redis    = Yii::$app->redisCache;
        $userinfo = $redis->get(__METHOD__ . $account);
        if (!$userinfo) {
            $sql      = "select * from " . self::tableName() . " where account=:account ";
            $userinfo = self::getDb()->createCommand($sql)->bindParam(":account", $account)->queryOne();
            if ($userinfo && isset($userinfo['account'])) {
                $redis->set(__METHOD__ . $account, $userinfo, 3 * 60);
                return $userinfo;
            }
            return false;
        } else {
            return $userinfo;
        }
    }

    public static function getSharedByAccount($account) {
        $r = self::getGameUserInfoByAccount($account);
        if ($r) {
            return $r['shared'];
        }
        return false;
    }

    public static function updateGameUser($account, $shared = "", $agent = '') {
        $start   = microtime(true);
        $code    = self::getShareCode($account); //substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
        $ctime   = time();
        $utime   = $ctime;
        $sql     = "insert into " . self::tableName() . "(account,ctime,shared,code,agent)value(:account,:ctime,:shared,:code,:agent)ON DUPLICATE KEY UPDATE utime=:utime";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":account", $account);
        $command->bindParam(":ctime", $ctime);
        $command->bindParam(":code", $code);
        $command->bindParam(":utime", $utime);
        $command->bindParam(":shared", $shared);
        $command->bindParam(":agent", $agent);
        $r       = $command->execute();
        if ($r) {
            $info = self::getGameUserInfoByAccount($account);
            if ($info) {
                \app\models\CUtil::writeLog(__FUNCTION__, 99, "new user enter the game:{$account},{$shared},{$agent}", microtime(TRUE) - $start, 'info', __METHOD__);
                return true;
            }
        }
        return false;
    }

    public static function getShareCode($account) {
        $curl       = new \linslin\yii2\curl\Curl();
        $url        = "https://luckyminer.one/blockcity/blockCode";
        $postFields = [
            "title"   => "幸运矿工",
            "content" => "猜对区块链挖矿矿工赢大奖",
            "url"     => "https://luckyminers.io/luckygxcminer/gxc/index?agent=blockcity&shared=" . $account
        ];
        $response   = $curl->setOption(CURLOPT_TIMEOUT, 3)
                ->setOption(CURLOPT_SSL_VERIFYPEER, false)
                ->setOption(CURLOPT_POST, true)->setRequestBody(json_encode($postFields))
                ->setHeaders([
                    'Content-Type'   => 'application/json',
                    'Content-Length' => strlen(json_encode($postFields))
                ])
                ->post($url);
        if ($response) {
            $result = json_decode($response, true);
            if ($result && isset($result['code']) && ($result['code'] == "success" || $result['code'] == 100)) {
                return $result['data'];
            }
        }
        return substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
    }

    public static function getSharedCodeByAccount($account) {
        if (!$account) {
            return false;
        }
        $r = self::getGameUserInfoByAccount($account);
        if ($r && $r['code']) {
            return $r['code'];
        }
        $code    = $this->getShareCode($account); //substr(md5(\app\components\CRedis::getUniqueNumber()), 0, 8);
        $sql     = "update " . self::tableName() . " set code=:code where account=:account ";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":code", $code);
        $command->bindParam(":account", $account);
        $command->execute();
        return $code;
    }

    public static function isFresh($account, $date) {
        $time    = strtotime($date);
        $endtime = $time + 60 * 60 * 24;
        $info    = self::getGameUserInfoByAccount($account);
        if ($info && $info['ctime'] > $time && $info['ctime'] < $endtime) {
            return true;
        }
        return false;
    }

}
