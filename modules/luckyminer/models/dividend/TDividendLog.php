<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyminer\models\dividend;

use Yii;

/**
 * Description of Dividend
 *
 * @author 13986
 */
class TDividend extends \yii\db\ActiveRecord {

    public static function tableName($date = false) {
        return self::getTableName($date);
    }

    public static function getTableName($date = false) {
        $date      = date("_Ym", $date ? strtotime($date) : time());
        $tableName = 't_dividend_user_log' . $date;
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $tableOptions = "CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $db->createCommand()->createTable($tableName, [
                'userid'    => "int(11) NOT NULL DEFAULT '0' COMMENT 'User ID'",
                'type'      => "int(11) NOT NULL DEFAULT '0' COMMENT 'share type'",
                'share'     => "decimal(20,2) DEFAULT 0 COMMENT '份额'",
                'freezed'   => "decimal(20,2) DEFAULT 0 COMMENT '冻结份额'",
                'available' => "decimal(20,2) DEFAULT 0 COMMENT '可用份额份额'",
                'extint1'   => "int(11) DEFAULT NULL",
                'extint2'   => "int(11) DEFAULT NULL",
                'extstr1'   => "varchar(64) DEFAULT NULL",
                'extstr2'   => "varchar(64) DEFAULT NULL",
                    ], $tableOptions)->execute();
            $db->createCommand()->addPrimaryKey($tableName . "_key", $tableName, ['userid', 'type'])->execute();
            $db->createCommand()->createIndex("index_userid", $tableName, ['userid'])->execute();
        }
        return $tableName;
    }

    public static function getDb() {
        return Yii::$app->db_share;
    }

}
