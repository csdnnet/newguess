<?php

/**
 * This is the model class for table "t_user".
 *
 * The followings are the available columns in table 't_user':
 * @property int $userid
 * @property int $id
 * @property bool $withdraw   true is Deposits false is withdrawals；
 * @property int $amount
 * @property int $ctime
 * @property string $remarks
 * @property int $origin
 * @property int $type
 * @property string $ext
 */

namespace app\modules\mineraward\models;

use Yii;
use yii\base\Exception;
use app\models\CUtil;

class CollectRecord extends \yii\db\ActiveRecord {

    const ERROR                  = 0;
    const DEVGET                 = 1;
    const BOOMGIFT               = 2;
    const GIFTAWARD              = 3;
    const TEAMAWARD              = 4;
    const GUESS_WIN_COST         = 61; //猜输赢支出
    const GUESS_WIN_GET          = 62; //猜输赢收入
    const GUESS_WIN_BACK         = 63; //猜输赢平局退回    
    const GAME_GUESS_GEWEL_AWARD = 65; //猜宝石奖励
    const GAME_GUESS_GEWEL_COST  = 66; //猜宝石消费
    const GAME_GUESS_GEWEL_BACK  = 67; //猜宝石押注返还    
    const INVITE_AWARD           = 68; //邀请奖励

    public static $ACCOUNTDESID = array(
        '0'                          => 'error',
        '1'                          => '收取水晶(老式矿机)',
        '2'                          => '爆机奖励',
        '3'                          => '宝箱奖励',
        '4'                          => '组团赢取',
        self::GAME_GUESS_GEWEL_AWARD => '宝石猜猜收入',
        self::GAME_GUESS_GEWEL_COST  => '宝石猜猜支付',
        self::GAME_GUESS_GEWEL_BACK  => '宝石猜猜消费返还',
        self::INVITE_AWARD           => '邀请奖励',
    );

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        return self::getTableName();
    }

    public static function getDb() {
        return Yii::$app->db_mineraward;
    }

    public static function getTableName() {
        $tableName = 't_collect_record';
        try {
            self::getDb()->createCommand('SHOW FULL COLUMNS FROM ' . $tableName)->queryAll();
        } catch (Exception $e) {
            self::getDb()->createCommand()->createTable($tableName, array(
                'id'      => 'pk',
                'userid'  => "int(11)",
                'type'    => "tinyint(4)  DEFAULT '0' COMMENT 'remarks type'",
                'amount'  => "decimal(20,8)  DEFAULT '0' COMMENT 'amount of withdraw or deposits'",
                'orderid' => "varchar(64)  DEFAULT NULL",
                'status'  => "tinyint(4)  DEFAULT '0' ",
                'ctime'   => 'int(11)',
            ))->execute();
        }

        return $tableName;
    }

    /**
     * @param $userid  user id
     * @param $withdraw  withdraw or not
     * @param $amount amount
     * @param $ctime create time
     * @param $remarks description
     * @param $origin action of origin device
     * @param $type
     * @throws CDbException
     */
    public static function KeepAccount($userid, $type, $amount, $orderid, $status = 0, $ctime = 0) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            $userid  = intval($userid);
            $type    = intval($type) | 0;
            $amount  = floatval($amount) | 0;
            $status  = intval($status) | 0;
            $orderid = strval($orderid);
            $ctime   = $ctime > 0 ? $ctime : time();
            $sql     = "insert HIGH_PRIORITY into " . self::getTableName() . "(userid, type,amount,orderid,status,ctime)
                     value(:userid, :type,:amount,:orderid,:status,:ctime)";
            $command = self::getDb()->createCommand($sql);
            $command->bindParam(":userid", $userid);
            $command->bindParam(":type", $type);
            $command->bindParam(":amount", $amount);
            $command->bindParam(":orderid", $orderid);
            $command->bindParam(":status", $status);
            $command->bindParam(":ctime", $ctime);
            $command->execute();
            return true;
        } catch (\yii\db\Exception $exc) {
            CUtil::writeLog($func, 99, 'insert data to ' . self::getTableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            throw $exc;
        }
    }

}
