<?php

namespace app\modules\luckygxcminer\models;

use Yii;
use yii\db\ActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_config".
 *
 * The followings are the available columns in table 't_game_config':
 * @property string $name
 * @property string $iconurl
 * @property string $url
 * @property string $config
 * @property integer $status
 * @property integer $type
 * @property string $ext
 * @property integer $ctime
 * @property integer $update
 */
class TGameConfig extends ActiveRecord {

    const GAME_NAME = "luckygxcminer";

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        return self::getTableName();
    }

    /**
     */
    public static function getTableName() {
        $tableName = 't_game_config';
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $command = $db->createCommand();
            $command->createTable($tableName, array(
                'name'      => 'varchar(64) NOT NULL COMMENT "游戏名"',
                'config'    => 'varchar(255) NOT NULL COMMENT "初始配置内容"',
                'status'    => "int(2) DEFAULT 1 COMMENT '是否开启'",
                'dotstart'  => 'int(11) DEFAULT 0 COMMENT "机器人状态"',
                'minusers'  => 'int(11) DEFAULT 0 COMMENT "最少真实用户数控制"',
                'dotstatus' => "int(2) DEFAULT '0' COMMENT '机器人是否开启'",
                'income'    => 'decimal(20,8) default 0  COMMENT "系统营收" ',
                'outmax'    => 'decimal(20,8) default 0  COMMENT "系统底线警告"',
                'maxloss'   => 'decimal(20,8) default 0  COMMENT "系统盈利底线"',
                'dot'       => 'int(11) default 0  COMMENT "机器人数"'
            ))->execute();
            $command->addPrimaryKey($tableName . "_key", $tableName, array('name'))->execute();
            $name    = TGuessJewelRound::GAME_NAME;
            $config  = '{"box1chance":0.495,"box2chance":0.329,"box3chance":0.1595,"box4chance":0.0165,"mul1":2,"mul2":3,"mul3":6,"mul4":50,"expire":90,"settleexpire":5,"nextturn":4}';
            $db->createCommand("insert into {$tableName}(name,config)value(:name,:config)")
                    ->bindParam(":name", $name)->bindParam(":config", $config)->execute();
        }
        return $tableName;
    }

    public static function getDb() {
        return Yii::$app->db_luckygxcminer;
    }

    public static function getConfig() {
        $filecache        = \Yii::$app->redisCache;
        $guessjewelconfig = $filecache->get(TGuessJewelRound::GAME_NAME . 'config');
        if (!$guessjewelconfig) {
            $gamename         = TGuessJewelRound::GAME_NAME;
            $sql              = "select * from " . TGameConfig::tableName() . " WHERE trim(name)=:gamename";
            $command          = TGameConfig::getDb()->createCommand($sql);
            $command->bindParam(":gamename", $gamename);
            $guessjewelconfig = $command->queryOne();
            $filecache->set(TGuessJewelRound::GAME_NAME . 'config', $guessjewelconfig, 1);
        }
        return $guessjewelconfig;
    }

    public static function beginGame($gamename) {
        $sql     = "update " . TGameConfig::tableName() . " set status=1 WHERE trim(name)=:gamename";
        $command = TGameConfig::getDb()->createCommand($sql);
        $command->bindParam(":gamename", $gamename);
        $command->execute();
    }

    public static function endGame($gamename) {
        $sql     = "update " . TGameConfig::tableName() . " set status=0 WHERE trim(name)=:gamename";
        $command = TGameConfig::getDb()->createCommand($sql);
        $command->bindParam(":gamename", $gamename);
        $command->execute();
    }

    public function getResult($blockhash) {
        $lastroundconfig =  TGuessJewelRound::getLastResultRound();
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
