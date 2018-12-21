<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_guess_jewel_total".
 *
 * The followings are the available columns in table 't_game_guess_jewel_total':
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
    public function tableName($type = self::ANDRIOD_ID) {
        return self::getTableName($type);
    }

    private static $tablename = '';

    public static function getTableName($type = self::ANDRIOD_ID) {

        $tableName = 't_game_guess_jewel_sliver_total';

        switch (intval($type)) {
            case self::ANDRIOD_ID: {
                    $tableName = 't_game_guess_jewel_sliver_total';
                    break;
                }
            case self::IOS_ID: {
                    $tableName = 't_game_guess_jewel_sliver_ios_total';
                    break;
                }
            case self::OTHER_ID: {
                    $tableName = 't_game_guess_jewel_sliver_total';
                    break;
                }
        }
        if (self::$tablename != $tableName) {

            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'roundid'   => "int(11) NOT NULL COMMENT '轮次'",
                    'turnid'    => "int(11) NOT NULL COMMENT '局次'",
                    'box1in'    => "int(11) DEFAULT NULL COMMENT '1号收入'",
                    'box2in'    => "int(11) DEFAULT NULL COMMENT '2号收入'",
                    'box3in'    => "int(11) DEFAULT NULL COMMENT '3号收入'",
                    'box4in'    => "int(11) DEFAULT NULL COMMENT '4号收入'",
                    'status'    => "int(1) DEFAULT NULL",
                    'ctime'     => "int(11) DEFAULT NULL",
                    'endtime'   => "int(11) DEFAULT NULL",
                    'resultid'  => "int(11) DEFAULT NULL COMMENT '本轮开奖结果列表，1-4分别代表各个结果'",
                    'usercount' => "int(11) DEFAULT NULL COMMENT '参与人数'",
                    'income'    => "int(11) DEFAULT NULL COMMENT '本局收入'",
                    'cost'      => "int(11) DEFAULT NULL COMMENT '本局成本'",
                    'toplist'   => "text COLLATE utf8_bin",
                    'extint1'   => "int(5) DEFAULT NULL",
                    'extint2'   => "int(11) DEFAULT NULL",
                    'extstr1'   => "varchar(64) COLLATE utf8_bin DEFAULT NULL",
                    'extstr2'   => "varchar(255) COLLATE utf8_bin DEFAULT NULL",
                ));
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid'));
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

    public function saveRecord($roundid, $rurnid, $box1, $box2, $box3, $box4, $resultid, $cost, $income, $usercount) {
        
    }

    public static function getRecord($roundid, $turnid) {
        $sql       = "select toplist,resultid from " . self::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
        $command   = self::getDb()->createCommand($sql);
        $topresult = $command->queryOne();
        return $topresult;
    }

}
