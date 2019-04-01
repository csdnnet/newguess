<?php

namespace app\modules\luckyminer\models;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_luckyminer_round".
 *
 * The followings are the available columns in table 't_game_luckyminer_round':
 * @property integer $roundid
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewelRoundTotal extends CGameActiveRecord {

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {
        $tableName = 't_game_luckyminer_round_total';
        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $crypto_default = TGuessJewel::supportCryptoList()[0];
                $command->createTable($tableName, array(
                    'roundid'    => "int(11) NOT NULL",
                    'crypto'     => "varchar(8) COLLATE utf8_bin default '{$crypto_default}'",
                    'resultlist' => "text CHARACTER SET utf8 COMMENT '本轮开奖结果列表'",
                    'turnid'     => "int(11) DEFAULT NULL COMMENT '当前turnid'",
                    'box1'       => "decimal(20,8) DEFAULT 0 COMMENT 'box1押注汇总'",
                    'box2'       => "decimal(20,8) DEFAULT 0 COMMENT 'box2押注汇总'",
                    'box3'       => "decimal(20,8) DEFAULT 0 COMMENT 'box3押注汇总'",
                    'box4'       => "decimal(20,8) DEFAULT 0 COMMENT 'box4押注汇总'",
                    'utime'      => "int(11) DEFAULT NULL COMMENT 'update time'",
                    'extint1'    => "int(11) DEFAULT NULL COMMENT '扩展字段5位'",
                    'extint2'    => "int(11) DEFAULT NULL COMMENT '扩展字段11位'",
                    'extstr1'    => "varchar(64) CHARACTER SET utf8 DEFAULT NULL COMMENT '扩展字段string1,64位'",
                    'extstr2'    => "varchar(255) DEFAULT NULL COMMENT '扩展字段string2,255位'",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'crypto'))->execute();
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

    public function getRoundResultList($roundid, $crypto) {
        $resultlist  = '';
        $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid=:roundid and crypto=:crypto";
        $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
        $command->bindParam(':roundid', $roundid);
        $command->bindParam(':crypto', $crypto);
        $resultarray = $command->queryOne();
        if ($resultarray && count($resultarray)) {
            $resultlist = strval($resultarray['resultlist']);
        } else {
            $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid=:roundid and crypto=:crypto AND status=" . TGuessJewelRound::STATUS_GAME_OVER . " order by turnid asc";
            $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
            $command->bindParam(':roundid', $roundid);
            $command->bindParam(':crypto', $crypto);
            $resultarray = $command->queryAll();
            if ($resultarray && count($resultarray)) {
                foreach ($resultarray as $i => $item) {
                    $resultlist .= $item['resultboxid'];
                }
            }
        }
        return $resultlist;
    }

    public function getRoundResultStatic($roundid, $crypto) {
        $lastroundid    = intval($roundid);
        $resultliststr  = $this->getRoundResultList($lastroundid, $crypto);
        $lastround["1"] = substr_count($resultliststr, '1');
        $lastround["2"] = substr_count($resultliststr, '2');
        $lastround["3"] = substr_count($resultliststr, '3');
        $lastround["4"] = substr_count($resultliststr, '4');
        return $lastround;
    }

}
