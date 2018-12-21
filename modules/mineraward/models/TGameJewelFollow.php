<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_jewel_follow".
 *
 * The followings are the available columns in table 't_game_jewel_follow':
 * @property integer $id
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $cost
 * @property string $game
 */
class TGameJewelFollow extends CGameActiveRecord {

    public function tableName($type = self::ANDRIOD_ID) {
        return self::getTableName($type);
    }

    private static $tablename = '';

    public static function getTableName($type = self::ANDRIOD_ID) {

        $tableName = 't_game_guess_jewel_sliver_follow';
        switch (intval($type)) {
            case self::ANDRIOD_ID: {
                    $tableName = 't_game_guess_jewel_sliver_follow';
                    break;
                }
            case self::IOS_ID: {
                    $tableName = 't_game_guess_jewel_sliver_ios_follow';
                    break;
                }
            case self::OTHER_ID: {
                    $tableName = 't_game_guess_jewel_sliver_follow';
                    break;
                }
        }

        $date         = date('_Ymd', time());
        $logTableName = $tableName . $date;
        if (self::$tablename != $logTableName) {

            $db = self::getDb();
            try {
                $db->createCommand("select * from {$logTableName} limit 1")->queryOne();
            } catch (Exception $e) {
                $db->createCommand()->createTable($logTableName, array(
                    'id'      => 'pk',
                    'roundid' => 'int(11)',
                    'turnid'  => 'int(11)',
                    'userid'  => 'int(11)',
                    'type'    => "int(11) DEFAULT '1'",
                    'cost'    => 'decimal(20,2)',
                    'des'     => 'text CHARACTER SET utf8',
                    'ctime'   => 'int(11)',
                    'orderid' => 'varchar(64)',
                ));
            }
        }
        return self::$tablename = $logTableName;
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
            self::$instance = new TGameJewelFollow();
        }
        return self::$instance;
    }

    const TYPE_BET          = 0;
    const TYPE_BET_FAILED   = 1;
    const TYPE_BET_RESET    = 2;
    const TYPE_AWARD        = 3;
    const TYPE_AWARD_FAILED = 4;

    public static $TYPE_DESCRIPTION = array(
        self::TYPE_BET          => '下注',
        self::TYPE_BET_FAILED   => '下注失败',
        self::TYPE_BET_RESET    => '重置',
        self::TYPE_AWARD        => '返奖',
        self::TYPE_AWARD_FAILED => '返奖失败',
    );

    public static function saveFollow($roundid, $turnid, $userid, $number, $type = 0, $orderid = -1) {
        $cost = intval($number);
        if ($cost == 0) {
            return array('r' => 0, 'rd' => 'OK');
        }
        if (isset(self::$TYPE_DESCRIPTION[$type])) {
            $description = self::$TYPE_DESCRIPTION[$type];
        } else {
            $description = '未知';
        }
        try {
            $connection = self::getDb();
            //更新t_user表用户水晶余额
            $tablename  = self::tableName();
            $uid        = intval($userid);
            $time       = time();
            $sql        = "insert into {$tablename}(roundid, turnid, userid, cost,des,ctime,orderid)VALUE ({$roundid},{$turnid},{$uid},{$cost},'{$description}',{$time},'{$orderid}')";

            $cmd = $connection->createCommand($sql);
            $cmd->execute();
            return array('r' => 0, 'rd' => 'OK');
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', 'gameJewel');
            return array('r' => 99, 'rd' => '系统错误');
        }
    }

    public function getMaxIncome() {
        $redisCache = Yii::$app->redisCache;
        $maxincome  = $redisCache->get(__CLASS__ . __FUNCTION__ . "income");
        if (!$maxincome) {
            $tablename  = self::tableName();
            $sql        = "select userid,sum(cost) income from {$tablename} where cost>0  group by userid order by income desc limit 1";
            $incomelist = self::getDb()->createCommand($sql)->queryAll();
            foreach ($incomelist as $key => $value) {
                if ($value) {
                    $maxincome = $value;
                    break;
                }
            }
            $redisCache->set(__CLASS__ . __FUNCTION__ . "income", $maxincome, 60);
        }
        return $maxincome;
    }

}
