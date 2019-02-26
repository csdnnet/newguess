<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyminer2\models\dividend;

use Yii;

/**
 * Description of Dividend
 *
 * @author 13986
 */
class TDividend extends \yii\db\ActiveRecord {

    const DIVIDEND_OPEN = FALSE;

    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        $tableName = 't_dividend_user';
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
        return Yii::$app->db_luckyminer;
    }

    public static function updateDividend($userid, $amount, $type = 1) {
        $sql = "insert into " . self::tableName() . "(userid,type,share,freezed,available)value({$userid},{$type},{$amount},0,{$amount}) ON DUPLICATE KEY UPDATE share=share+{$amount},available=available+{$amount}";
        $r   = self::getDb()->createCommand($sql)->execute();
        if ($r) {
            return TRUE;
        }
        return false;
    }

}
