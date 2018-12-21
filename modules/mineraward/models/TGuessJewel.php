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
class TGuessJewel extends CGameActiveRecord {

    const GAME_NAME                   = 'guessjewelsliver';
    const STATUS_GUESSING             = 0;
    const STATUS_LOCKED_SETTLEMENTING = 1;
    const STATUS_UNREAD_BY_USER       = 2;
    const STATUS_GAME_OVER            = 3;
    const MAX_CLICK                   = 400;
    const SUPER_MULTI                 = 40;
    const SUPER_STEP                  = 10000;

    public function tableName($type = self::ANDRIOD_ID) {
        return self::getTableName($type);
    }

    private static $tablename = '';

    public static function getTableName($type = self::ANDRIOD_ID) {

        $tableName = 't_game_guess_jewel_sliver';
        switch (intval($type)) {
            case self::ANDRIOD_ID: {
                    $tableName = 't_game_guess_jewel_sliver';
                    break;
                }
            case self::IOS_ID: {
                    $tableName = 't_game_guess_jewel_sliver_ios';
                    break;
                }
            case self::OTHER_ID: {
                    $tableName = 't_game_guess_jewel_sliver';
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
                    'type'    => "int(11) DEFAULT '1'",
                    'box1'    => "int(11) unsigned DEFAULT '0' COMMENT 'First box click number'",
                    'box2'    => "int(11) DEFAULT '0' COMMENT 'Second box click number'",
                    'box3'    => "int(11) DEFAULT '0' COMMENT 'Third box click number'",
                    'box4'    => "int(11) DEFAULT '0' COMMENT 'Four box click number'",
                    'status'  => "int(3) DEFAULT '0' COMMENT 'Status 0:guessing 1:locked 2:Settlemented and unread 3:game over'",
                    'ctime'   => "int(11) DEFAULT '0' COMMENT 'create time'",
                    'expire'  => "int(11) DEFAULT '0' COMMENT 'Expire time'",
                    'dot'     => "int(1) NOT NULL DEFAULT '0' COMMENT 'dot 0:false,1:true'",
                    'income'  => "int(11) DEFAULT '0'",
                    'ext'     => "int(11) DEFAULT '0'",
                    'ext1'    => "int(11) DEFAULT '0'",
                    'extstr'  => "varchar(11) COLLATE utf8_bin DEFAULT '0'",
                ));
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid', 'userid', 'type'));
                $command->createIndex("index_userid", $tableName, array('userid'));
                $command->createIndex("index_type", $tableName, array('type'));
            }
        }

        return self::$tablename = $tableName;
    }

    public function transformBoxData($boxdata) {
        return floor(intval($boxdata) / self::SUPER_STEP) * self::SUPER_MULTI + intval($boxdata) % self::SUPER_STEP;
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
            self::$instance = new TGuessJewel();
        }
        return self::$instance;
    }

    /**
     * 结算完成后的其他功能动作
     * @param type $roundid
     * @param type $turnid
     * @param type $resultboxid
     */
    public function extfunc($roundid, $turnid, $resultboxid) {
        $this->report($roundid, $turnid, $resultboxid);
    }

    public function report($roundid, $turnid, $resultboxid) {
        try {
            $sql            = "select * from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
            $lastguessJewel = TGuessJewelRound::getDb()->createCommand($sql)->queryOne();

            $sql     = "select box{$resultboxid},userid from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND status>=" . TGuessJewel::STATUS_UNREAD_BY_USER;
            $alluser = TGuessJewel::getDb()->createCommand($sql)->queryAll();

            if ($lastguessJewel && $alluser && count($alluser) > 0) {
                foreach ($alluser as $i => $item) {
                    $cost = intval($this->transformBoxData($item["box{$resultboxid}"])) * $lastguessJewel['cost'] * $lastguessJewel["mul{$resultboxid}"]; //获得奖励
                    CrystalTMS::report($item['userid'], CrystalTMS::TMS_GAME_ID_GUESS_SILVER, $cost > 0 ? 1 : -1, 0, $cost, 0);
                }
            }
            //echo "\r\n 统计上报结束！\r\n";
            unset($alluser);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, "统计上报异常！缘由：" . json_encode($ex->getMessage()), 0, 'error', 'gamejewel');
        }
    }

}
