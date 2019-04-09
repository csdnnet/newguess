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

namespace app\modules\luckyminer\models;

use Yii;
use yii\base\Exception;
use app\models\CUtil;

class PlatformRecord extends \yii\db\ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public static function tableName($time = 0) {
        return self::getTableName($time);
    }

    public static function getDb() {
        return Yii::$app->db_logcenter;
    }

    public static function getTableName($time = 0) {
        $tableName = 't_platform_record';
        $date      = date('_Ym', $time ? $time : time());
        $tableName = $tableName . $date;
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $command      = $db->createCommand();
            $tableOptions = " CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $command->createTable($tableName, array(
                'id'      => 'pk',
                'account' => "int(11)",
                'url'     => "varchar(63) DEFAULT NULL",
                'crc32'   => 'varchar(63) DEFAULT NULL',
                'params'  => "varchar(512)  DEFAULT NULL",
                'result'  => "varchar(512)  DEFAULT NULL",
                'tx_id'   => "varchar(64)  DEFAULT NULL",
                'status'  => "int(6)  DEFAULT '0' ",
                'ctime'   => 'int(11)',
                    ), $tableOptions)->execute();
            $command->createIndex("index_account", $tableName, array('account'))->execute();
            $command->createIndex("index_crc32", $tableName, array('crc32'))->execute();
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
    public static function KeepRecord($account, $url, $params, $result, $tx_id, $status = 0) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            $crc32   = crc32($url);
            $parm    = is_array($params) ? json_encode($params) : $params;
            $ret     = is_array($result) ? json_encode($result) : $result;
            $ctime   = time();
            $sql     = "insert HIGH_PRIORITY into " . self::getTableName() . "(account,url,crc32,params,result,tx_id,status,ctime)
                     value(:account, :url,:crc32,:params,:result,:tx_id,:status,:ctime)";
            $command = self::getDb()->createCommand($sql);
            $command->bindParam(':account', $account);
            $command->bindParam(':url', $url);
            $command->bindParam(':crc32', $crc32);
            $command->bindParam(':params', $parm);
            $command->bindParam(':result', $ret);
            $command->bindParam(':tx_id', $tx_id);
            $command->bindParam(':status', $status);
            $command->bindParam(':ctime', $ctime);
            $command->execute();
            return true;
        } catch (\yii\db\Exception $exc) {
            CUtil::writeLog($func, 99, 'insert data to ' . self::getTableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            throw $exc;
        }
    }

}
