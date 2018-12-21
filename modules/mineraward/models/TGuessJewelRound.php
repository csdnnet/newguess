<?php

namespace app\modules\mineraward\models;

use Yii;
use app\components\CGameActiveRecord;

/**
 * This is the model class for table "t_game_guess_jewel_round".
 *
 * The followings are the available columns in table 't_game_guess_jewel_round':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewelRound extends CGameActiveRecord {

    /**
     * @return string the associated database table name
     */
    const STATUS_GAME_WAITING         = -1;
    const STATUS_GUESSING             = 0;
    const STATUS_LOCKED_SETTLEMENTING = 1;
    const STATUS_GAME_OVER            = 2;
    const MAXROUNDID                  = 84;

    public function tableName($type = self::ANDRIOD_ID) {
        return self::getTableName($type);
    }

    private static $tablename = '';

    public static function getTableName($type = self::ANDRIOD_ID) {

        $tableName = 't_game_guess_jewel_sliver_round';
        switch (intval($type)) {
            case self::ANDRIOD_ID: {
                    $tableName = 't_game_guess_jewel_sliver_round';
                    break;
                }
            case self::IOS_ID: {
                    $tableName = 't_game_guess_jewel_sliver_ios_round';
                    break;
                }
            case self::OTHER_ID: {
                    $tableName = 't_game_guess_jewel_sliver_round';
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
                    'roundid'      => "int(11) NOT NULL DEFAULT '0' COMMENT 'Round ID'",
                    'turnid'       => "int(11) NOT NULL DEFAULT '0' COMMENT 'Turn ID 1-60'",
                    'resultboxid'  => "int(3) DEFAULT '0' COMMENT '开箱结果 1-4'",
                    'box1chance'   => "float(8,4) DEFAULT '0.0000' COMMENT 'box1 概率'",
                    'box2chance'   => "float(8,4) DEFAULT '0.0000' COMMENT 'box2 概率'",
                    'box3chance'   => "float(8,4) DEFAULT '0.0000' COMMENT 'box3 概率'",
                    'box4chance'   => "float(8,4) DEFAULT '0.0000' COMMENT 'box4 概率'",
                    'cost'         => "int(11) DEFAULT '0' COMMENT '每个box押注一次成本'",
                    'box1'         => "int(11) DEFAULT '0'",
                    'box2'         => "int(11) DEFAULT '0'",
                    'box3'         => "int(11) DEFAULT '0'",
                    'box4'         => "int(11) DEFAULT '0'",
                    'mul1'         => "int(11) DEFAULT NULL",
                    'mul2'         => "int(11) DEFAULT NULL",
                    'mul3'         => "int(11) DEFAULT NULL",
                    'mul4'         => "int(11) DEFAULT NULL",
                    'start'        => "int(11) DEFAULT '0' COMMENT '本局开始时间'",
                    'ctime'        => "int(11) DEFAULT '0' COMMENT 'Create time'",
                    'expire'       => "int(11) DEFAULT '0' COMMENT 'Expire time '",
                    'settletime'   => "int(11) DEFAULT '0' COMMENT '结算完毕时间'",
                    'settleexpire' => "int(11) DEFAULT '0' COMMENT '多久（*秒）后下一轮'",
                    'overtime'     => "int(11) DEFAULT '0' COMMENT '本局结束时间'",
                    'nextturn'     => "int(11) DEFAULT '0' COMMENT 'next turn time'",
                    'status'       => "int(3) DEFAULT '0' COMMENT '本次状态'",
                    'dot1'         => "int(11) DEFAULT NULL",
                    'dot2'         => "int(11) DEFAULT NULL",
                    'dot3'         => "int(11) DEFAULT NULL",
                    'dot4'         => "int(11) DEFAULT NULL",
                    'dotincome'    => "int(11) DEFAULT NULL COMMENT 'dot收入'",
                ));
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid'));
                $command->createIndex("index_resultboxid", $tableName, array('resultboxid', 'start'));
                $command->createIndex("index_start", $tableName, array('start', 'ctime'));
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
            self::$instance = new TGuessJewelRound();
        }
        return self::$instance;
    }

    public function getLastResultRound() {
        $filecache = Yii::$app->filecache;
        $comresult = $filecache->get(__CLASS__ . 'lastresultround');
        if ($comresult == false) {
            $sql       = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
            $command   = TGuessJewelRound::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set(__CLASS__ . 'lastresultround', $comresult, 1);
        }
        return $comresult;
    }

}
