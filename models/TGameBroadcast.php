<?php

/**
 * Created by PhpStorm.
 * User: admin
 * Date: 2017/6/7
 * Time: 17:45
 */

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\CError;

class TGameBroadcast extends ActiveRecord {
    
    public static $tablename = null;
    public static function tableName() {
        $date = date("Ymd");
        return self::getTableName($date);
    }

    public static function getTableName($date = 0) {
        $dt = $date > 0 ? $date : date("Ymd", time());
        $tableName = 't_hall_broadcast_';

        $logTableName = $tableName . $dt;
        if (self::$tablename == $logTableName) {
            return self::$tablename;
        }
        $db = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $logTableName")->queryAll();
        } catch (\yii\db\Exception $e) {
            $tableOptions = "CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $command = $db->createCommand();
            $ret = $command->createTable($logTableName, array(
                        'id' => "int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY",
                        'typeid' => "int(11) NOT NULL DEFAULT '0'",
                        'user_id' => "bigint(20) NOT NULL",
                        'des' => "varchar(1024) NOT NULL DEFAULT '0'",
                        'ctime' => "timestamp NULL DEFAULT CURRENT_TIMESTAMP",
                            ), $tableOptions)->execute();
            $command->createIndex("index_ctime", $logTableName, array('ctime'))->execute();
            $command->createIndex("index_type", $logTableName, array('typeid'))->execute();
        }

        return self::$tablename = $logTableName;
    }

    /**
     * @return \yii\db\Connection the database connection used by this AR class.
     */
    public static function getDb($master = FALSE) {
        return Yii::$app->db_log;
    }

}
