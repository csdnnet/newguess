<?php

namespace app\modules\luckyminer\models;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_luckyminer_total".
 *
 * The followings are the available columns in table 't_game_luckyminer_total':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $box1in
 * @property integer $box2in
 * @property integer $box3in
 * @property integer $box4in
 * @property integer $status
 * @property integer $ctime
 * @property integer $endtime
 * @property string $resultid
 * @property integer $usercount
 * @property integer $income
 * @property integer $cost
 */
class TGameGuessJewelTotal extends CGameActiveRecord {

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_game_luckyminer_total';
        if (self::$tablename != $tableName) {

            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $crypto_default = TGuessJewel::supportCryptoList()[0];
                $command->createTable($tableName, array(
                    'roundid'   => "int(11) NOT NULL COMMENT '轮次'",
                    'turnid'    => "int(11) NOT NULL COMMENT '局次'",
                    'crypto'    => "varchar(8) COLLATE utf8_bin NOT NULL default '{$crypto_default}'",
                    'box1in'    => "decimal(20,8) DEFAULT 0 COMMENT '1号收入'",
                    'box2in'    => "decimal(20,8) DEFAULT 0 COMMENT '2号收入'",
                    'box3in'    => "decimal(20,8) DEFAULT 0 COMMENT '3号收入'",
                    'box4in'    => "decimal(20,8) DEFAULT 0 COMMENT '4号收入'",
                    'status'    => "int(1) DEFAULT NULL",
                    'ctime'     => "int(11) DEFAULT NULL",
                    'endtime'   => "int(11) DEFAULT NULL",
                    'resultid'  => "int(11) DEFAULT NULL COMMENT '本轮开奖结果列表，1-4分别代表各个结果'",
                    'usercount' => "int(11) DEFAULT NULL COMMENT '参与人数'",
                    'income'    => "decimal(20,8) DEFAULT 0 COMMENT '本局收入'",
                    'cost'      => "decimal(20,8) DEFAULT 0 COMMENT '本局成本'",
                    'toplist'   => "text COLLATE utf8_bin",
                    'extint1'   => "int(5) DEFAULT NULL",
                    'extint2'   => "int(11) DEFAULT NULL",
                    'extstr1'   => "varchar(64) COLLATE utf8_bin DEFAULT NULL",
                    'extstr2'   => "varchar(255) COLLATE utf8_bin DEFAULT NULL",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid', 'crypto'))->execute();
            }
        }

        return self::$tablename = $tableName;
    }

    private static $instance = null;

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGuessJewelRound the static model class
     */
    public static function model() {
        if (!self::$instance) {
            self::$instance = new TGameGuessJewelTotal();
        }
        return self::$instance;
    }

    public static function getRecord($roundid, $turnid, $crypto) {
        $sql       = "select toplist,resultid from " . self::getTableName() . " where roundid=:roundid AND turnid=:turnid AND crypto=:crypto";
        $command   = self::getDb()->createCommand($sql);
        $command->bindParam(":roundid", $roundid);
        $command->bindParam(":turnid", $turnid);
        $command->bindParam(":crypto", $crypto);
        $topresult = $command->queryOne();
        return $topresult;
    }

}
