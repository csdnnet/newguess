<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyeosminer\models\dividend;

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
                'id'            => "PK",
                'account'        => "int(11) NOT NULL DEFAULT '0' COMMENT 'User ID'",
                'type'          => "int(11) NOT NULL DEFAULT '0' COMMENT 'share type'",
                'change_before' => "decimal(20,2) DEFAULT 0 COMMENT '改变前值'",
                'change_amount' => "decimal(20,2) DEFAULT 0 COMMENT '改变值'",
                'change_after'  => "decimal(20,2) DEFAULT 0 COMMENT '改变后值'",
                'ctime'         => "int(11) DEFAULT 0",
                'extint1'       => "int(11) DEFAULT NULL",
                'extstr1'       => "varchar(64) DEFAULT NULL",
                    ], $tableOptions)->execute();
            $db->createCommand()->createIndex("index_account", $tableName, ['account'])->execute();
        }
        return $tableName;
    }

    public static function getDb() {
        return Yii::$app->db_luckyeosminer;
    }

}
