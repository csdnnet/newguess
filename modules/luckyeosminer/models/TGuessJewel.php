<?php

namespace app\modules\luckyeosminer\models;

use Yii;
use app\modules\luckyeosminer\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_luckyeosminer".
 *
 * The followings are the available columns in table 't_game_luckyeosminer':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $account
 * @property string $box1
 * @property integer $box2
 * @property integer $box3
 * @property integer $box4
 * @property integer $status
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewel extends CGameActiveRecord {

    const GAME_NAME                   = TGameConfig::GAME_NAME;
    const STATUS_GUESSING             = 0;
    const STATUS_LOCKED_SETTLEMENTING = 1;
    const STATUS_UNREAD_BY_USER       = 2;
    const STATUS_GAME_OVER            = 3;
    const MAX_CLICK                   = 400;
    const SUPER_MULTI                 = 40;
    const SUPER_STEP                  = 10000;

    public static function tableName()
    {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName()
    {

        $tableName = 't_game_luckyeosminer';

        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch(Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName,
                                      array(
                    'roundid' => "int(11) NOT NULL",
                    'turnid'  => "int(11) NOT NULL",
                    'account' => "varchar(64) NOT NULL",
                    'txid'    => "varchar(128) NOT NULL",
                    'box1'    => "decimal(20,8) DEFAULT 0  COMMENT 'First box click number'",
                    'box2'    => "decimal(20,8) DEFAULT 0 COMMENT 'Second box click number'",
                    'box3'    => "decimal(20,8) DEFAULT 0 COMMENT 'Third box click number'",
                    'box4'    => "decimal(20,8) DEFAULT 0 COMMENT 'Four box click number'",
                    'status'  => "int(3) DEFAULT '0' COMMENT 'Status 0:guessing 1:locked 2:Settlemented and unread 3:game over'",
                    'ctime'   => "int(11) DEFAULT '0' COMMENT 'create time'",
                    'expire'  => "int(11) DEFAULT '0' COMMENT 'Expire time'",
                    'income'  => "decimal(20,8) DEFAULT 0",
                    'ext'     => "decimal(20,8) DEFAULT 0",
                    'ext1'    => "int(11) DEFAULT '0'",
                    'extstr'  => "varchar(11) COLLATE utf8_bin DEFAULT '0'",
                    'pid'     => "int(11) DEFAULT '0' COMMENT ''",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid', 'account', 'txid'))->execute();
                $command->createIndex("index_account", $tableName, array('account'))->execute();
                $command->createIndex("index_txid", $tableName, array('txid'), true)->execute();
            }
        }
        return self::$tablename = $tableName;
    }

    public function transformBoxData($boxdata)
    {
        return floor(intval($boxdata) / self::SUPER_STEP) * self::SUPER_MULTI + intval($boxdata) % self::SUPER_STEP;
    }

    public static function extfunc($roundid, $turnid, $resultboxid)
    {
        $sql = "select account,(box1+box2+box3+box4)as total_push from " . self::tableName() . " where roundid={$roundid} and turnid={$turnid}";
        $all = self::getDb()->createCommand($sql)->queryAll();
        foreach($all as $value) {
            dividend\TDividend::updateDividend($value['account'], $value["total_push"]);
        }
    }

}
