<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_guess_jewel".
 *
 * The followings are the available columns in table 't_game_guess_jewel':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $box1
 * @property integer $box2
 * @property integer $box3
 * @property integer $box4
 * @property integer $status
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewelDot extends CGameActiveRecord {

    const STATUS_GUESSING             = 0;
    const STATUS_LOCKED_SETTLEMENTING = 1;
    const STATUS_UNREAD_BY_USER       = 2;
    const STATUS_GAME_OVER            = 3;
    const MAX_CLICK                   = 10;

    public function tableName($type = self::ANDRIOD_ID) {
        return self::getTableName($type);
    }

    private static $tablename = '';

    public static function getTableName($type = self::ANDRIOD_ID) {

        $tableName = 't_game_guess_jewel_sliver_dot';
        switch (intval($type)) {
            case self::ANDRIOD_ID: {
                    $tableName = 't_game_guess_jewel_sliver_dot';
                    break;
                }
            case self::IOS_ID: {
                    $tableName = 't_game_guess_jewel_sliver_ios_dot';
                    break;
                }
            case self::OTHER_ID: {
                    $tableName = 't_game_guess_jewel_sliver_dot';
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
                    'roundid' => "int(11) NOT NULL",
                    'turnid'  => "int(11) NOT NULL",
                    'userid'  => "int(11) NOT NULL",
                    'box1'    => "int(11) unsigned DEFAULT '0' COMMENT 'First box click number'",
                    'box2'    => "int(11) DEFAULT '0' COMMENT 'Second box click number'",
                    'box3'    => "int(11) DEFAULT '0' COMMENT 'Third box click number'",
                    'box4'    => "int(11) DEFAULT '0' COMMENT 'Four box click number'",
                    'status'  => "int(3) DEFAULT '0' COMMENT 'Status 0:guessing 1:locked 2:Settlemented and unread 3:game over'",
                    'ctime'   => "int(11) DEFAULT '0' COMMENT 'create time'",
                    'expire'  => "int(11) DEFAULT '0' COMMENT 'Expire time'",
                    'dot'     => "int(1) NOT NULL DEFAULT '0' COMMENT 'dot 0:false,1:true'",
                ));
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid', 'userid'));
                $command->createIndex("index_userid", $tableName, array('userid'));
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
            self::$instance = new TGuessJewelDot();
        }
        return self::$instance;
    }

    public function dotSettlement($roundid, $turnid, $resultboxid, $cost) {
        try {
            //结算
            $sql = "update " . TGuessJewelDot::getTableName() . " set expire=(box{$resultboxid}*" . $cost . ") where roundid={$roundid} AND turnid={$turnid} ";
            TGuessJewelDot::getDb()->createCommand($sql)->execute();
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 99, 'Game Gewel Dot error:' . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
        }
    }

}
