<?php

namespace app\modules\luckyminer\models;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;
use app\models\CUtil;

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

    public static function tableName($time = 0) {
        return self::getTableName($time);
    }

    private static $tablename = '';

    public static function getTableName($time = 0) {

        $tableName = 't_game_luckyminer_follow';

        $date         = date('_Ym', $time ? $time : time());
        $logTableName = $tableName . $date;
        if (self::$tablename != $logTableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $logTableName")->queryAll();
            } catch (Exception $e) {
                $db->createCommand()->createTable($logTableName, array(
                    'id'      => 'pk',
                    'roundid' => 'int(11) NOT NULL ',
                    'turnid'  => 'int(11) NOT NULL',
                    'userid'  => 'int(11) NOT NULL ',
                    'crypto'  => "varchar(8) COLLATE utf8_bin NOT NULL",
                    'type'    => "int(11) DEFAULT '1'",
                    'cost'    => 'decimal(20,8) default 0',
                    'des'     => 'text CHARACTER SET utf8 ',
                    'ctime'   => 'int(11) default 0',
                    'orderid' => 'varchar(64) default "" ',
                    'shared'  => 'varchar(64) default ""',
                ))->execute();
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
    const TYPE_AWARD_SHARED = 5;

    public static $TYPE_DESCRIPTION = array(
        self::TYPE_BET          => '下注',
        self::TYPE_BET_FAILED   => '下注失败',
        self::TYPE_BET_RESET    => '重置',
        self::TYPE_AWARD        => '返奖',
        self::TYPE_AWARD_FAILED => '返奖失败',
        self::TYPE_AWARD_SHARED => '邀请奖励',
    );

    public static function saveFollow($roundid, $turnid, $userid, $crypto, $number, $type = 0, $orderid = -1, $shared = 0) {
        $cost = floatval($number);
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
            $sql        = "insert into {$tablename}(roundid, turnid,userid,crypto,type, cost,des,ctime,orderid,shared)VALUE (:roundid, :turnid, :userid, :crypto,:type,:cost,:des,:ctime,:orderid,:shared)";
            $cmd        = $connection->createCommand($sql);
            $cmd->bindParam(":roundid", $roundid);
            $cmd->bindParam(":turnid", $turnid);
            $cmd->bindParam(":userid", $uid);
            $cmd->bindParam(":crypto", $crypto);
            $cmd->bindParam(":type", $type);
            $cmd->bindParam(":cost", $cost);
            $cmd->bindParam(":des", $description);
            $cmd->bindParam(":ctime", $time);
            $cmd->bindParam(":orderid", $orderid);
            $cmd->bindParam(":shared", $shared); //邀请人奖励
            $cmd->execute();
            return array('r' => 0, 'rd' => 'OK');
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            return array('r' => 99, 'rd' => '系统错误');
        }
    }

    public function getMaxIncome($crypto) {
        $redisCache = Yii::$app->redisCache;
        $maxincome  = $redisCache->get(__CLASS__ . __FUNCTION__ . "income");
        if (!$maxincome) {
            $tablename  = self::tableName();
            $sql        = "select userid,sum(cost) income from {$tablename} where cost>0 and crypto=:crypto  group by userid order by income desc limit 1";
            $cmd        = self::getDb()->createCommand($sql);
            $cmd->bindParam(":crypto", $crypto);
            $incomelist = $cmd->queryAll();
            foreach ($incomelist as $value) {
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
