<?php

namespace app\modules\luckyminer\models;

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
class TGameIncome extends ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        return self::getTableName();
    }

    /**
     */
    public static function getTableName() {
        $tableName = 't_game_income';
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $command = $db->createCommand();
            $command->createTable($tableName, array(
                'crypto'  => 'varchar(16) NOT NULL COMMENT "crypto"',
                'income'  => 'decimal(20,8) default 0  COMMENT "系统营收" ',
                'outmax'  => 'decimal(20,8) default 0  COMMENT "系统底线警告"',
                'maxloss' => 'decimal(20,8) default 0  COMMENT "系统盈利底线"',
            ))->execute();
            $command->addPrimaryKey($tableName . "_key", $tableName, array('crypto'))->execute();
        }
        return $tableName;
    }

    public static function getDb() {
        return Yii::$app->db_luckyminer;
    }

    public static function income($crypto) {
        $filecache    = \Yii::$app->redisCache;
        $key          = __METHOD__ . '_income_' . $crypto;
        $incomeconfig = $filecache->get($key);
        if (!$incomeconfig) {
            $sql          = "select * from " . self::tableName() . " WHERE crypto=:crypto";
            $command      = self::getDb()->createCommand($sql);
            $command->bindParam(":crypto", $crypto);
            $incomeconfig = $command->queryOne();
            $filecache->set($key, $incomeconfig, 1);
        }
        return $incomeconfig;
    }

    public static function getIncome($crypto) {
        $incomeconfig = self::income($crypto);
        return $incomeconfig ? $incomeconfig['income'] : 0;
    }

}
