<?php

namespace app\modules\mineraward\models;

use Yii;
use app\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_guess_jewel_round".
 *
 * The followings are the available columns in table 't_game_guess_jewel_round':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewelRoundTotal extends CGameActiveRecord {

    public function tableName($type = self::ANDRIOD_ID) {
        return self::getTableName($type);
    }

    private static $tablename = '';

    public static function getTableName($type = self::ANDRIOD_ID) {

        $tableName = 't_game_guess_jewel_sliver_round_total';
        switch (intval($type)) {
            case self::ANDRIOD_ID: {
                    $tableName = 't_game_guess_jewel_sliver_round_total';
                    break;
                }
            case self::IOS_ID: {
                    $tableName = 't_game_guess_jewel_sliver_ios_round_total';
                    break;
                }
            case self::OTHER_ID: {
                    $tableName = 't_game_guess_jewel_sliver_round_total';
                    break;
                }
        }
        if (self::$tablename != $tableName) {

            $db = self::getDb();
            try {
                $db->createCommand("select * from {$tableName} limit 1")->queryOne();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'roundid'    => "int(11) NOT NULL",
                    'resultlist' => "text CHARACTER SET utf8 COMMENT '本轮开奖结果列表'",
                    'turnid'     => "int(11) DEFAULT NULL COMMENT '当前turnid'",
                    'box1'       => "int(11) DEFAULT NULL COMMENT 'box1押注汇总'",
                    'box2'       => "int(11) DEFAULT NULL COMMENT 'box2押注汇总'",
                    'box3'       => "int(11) DEFAULT NULL COMMENT 'box3押注汇总'",
                    'box4'       => "int(11) DEFAULT NULL COMMENT 'box4押注汇总'",
                    'extint1'    => "int(11) DEFAULT NULL COMMENT '扩展字段5位'",
                    'extint2'    => "int(11) DEFAULT NULL COMMENT '扩展字段11位'",
                    'extstr1'    => "varchar(64) CHARACTER SET utf8 DEFAULT NULL COMMENT '扩展字段string1,64位'",
                    'extstr2'    => "varchar(255) DEFAULT NULL COMMENT '扩展字段string2,255位'",
                ));
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid'));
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
            self::$instance = new TGuessJewelRoundTotal();
        }
        return self::$instance;
    }

    public function getRoundResultList($roundid) {
        $resultlist  = '';
        $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid={$roundid}";
        $resultarray = TGuessJewelRoundTotal::getDb()->createCommand($sql)->queryOne();
        if ($resultarray && count($resultarray)) {
            $resultlist = strval($resultarray['resultlist']);
        } else {
            $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND status=" . TGuessJewelRound::STATUS_GAME_OVER . " order by turnid asc";
            $resultarray = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
            if ($resultarray && count($resultarray)) {
                foreach ($resultarray as $i => $item) {
                    $resultlist .= $item['resultboxid'];
                }
            }
        }
        return $resultlist;
    }

    public function getRoundResultStatic($roundid) {
        $lastroundid    = intval($roundid);
        $resultliststr  = $this->getRoundResultList($lastroundid);
        $lastround["1"] = substr_count($resultliststr, '1');
        $lastround["2"] = substr_count($resultliststr, '2');
        $lastround["3"] = substr_count($resultliststr, '3');
        $lastround["4"] = substr_count($resultliststr, '4');
        return $lastround;
    }

}
