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
class TGameFollow extends CGameActiveRecord {

    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {

        $logTableName = 't_game_follow';
        $db           = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $logTableName")->queryAll();
        } catch (Exception $e) {
            $db->createCommand()->createTable($logTableName, array(
                'id'      => 'pk',
                'userid'  => 'int(11)',
                'cost'    => 'decimal(20,2)',
                'des'     => 'text CHARACTER SET utf8',
                'ctime'   => 'int(11)',
                'orderid' => 'varchar(64)',
                'extint'  => 'int(11)'
            ))->execute();
        }
        return $logTableName;
    }

    const TYPE_AWARD                = 0;
    const TYPE_AWARD_FAILED         = 1;
    const TYPE_LUCK_AWARD           = 2;
    const TYPE_LUCK_AWARD_FAILED    = 3;
    const TYPE_LOTTERY_AWARD        = 4;
    const TYPE_LOTTERY_AWARD_FAILED = 5;

    public static $TYPE_DESCRIPTION = array(
        self::TYPE_AWARD                => '排名奖',
        self::TYPE_AWARD_FAILED         => '排名奖返奖失败',
        self::TYPE_LUCK_AWARD           => '幸运奖',
        self::TYPE_LUCK_AWARD_FAILED    => '幸运奖返奖失败',
        self::TYPE_LOTTERY_AWARD        => '幸运奖',
        self::TYPE_LOTTERY_AWARD_FAILED => '幸运奖返奖失败',
    );

    public static function saveFollow($userid, $number, $type = 0, $orderid = -1) {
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
            $tablename = self::tableName();
            $uid       = intval($userid);
            $time      = time();
            $sql       = "insert into {$tablename}(userid, cost,des,ctime,orderid)VALUE (:userid, :cost,:des,:ctime,:orderid)";
            $cmd       = self::getDb()->createCommand($sql);
            $cmd->bindParam(":userid", $uid);
            $cmd->bindParam(":cost", $cost);
            $cmd->bindParam(":des", $description);
            $cmd->bindParam(":ctime", $time);
            $cmd->bindParam(":orderid", $orderid);
            $cmd->execute();
            return array('r' => 0, 'rd' => 'OK');
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', 'gameJewel');
            return array('r' => 99, 'rd' => '系统错误');
        }
    }

}
