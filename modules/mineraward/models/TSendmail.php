<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;

/**
 * This is the model class for table "t_user".
 *
 * The followings are the available columns in table 't_user':
 * @property string $user_id
 * @property string $total_crystal
 * @property string $crystal
 * @property string $unget_crystal
 * @property string $origin_traffic
 * @property integer $unget_giftbox
 * @property string $phone
 * @property string $weixin
 */
class TSendmail extends CGameActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return self::getTableName();
    }

    public static function getTableName($type = self::ANDRIOD_ID) {
        $tableName = 't_sendmailboxer';
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (Exception $e) {
            $command = $db->createCommand();
            $command->createTable($tableName, array(
                'id'       => "pk",
                'status'   => "int(5) unsigned DEFAULT '0'",
                'ctime'    => "int(11) unsigned DEFAULT '0' COMMENT 'create time'",
                'content'  => "text COLLATE utf8_bin",
                'title'    => "text COLLATE utf8_bin",
                'mailto'   => "text COLLATE utf8_bin",
                'mailfrom' => "text COLLATE utf8_bin",
                'exttext'  => "text COLLATE utf8_bin",
            ))->execute();
        }
        return $tableName;
    }

    public static $_db;

    public function getDbConnection() {
        if (self::$_db !== null)
            return self::$_db;
        else {
            self::$_db = self::getDb(); // Yii::$app->db;
            if (self::$_db instanceof CDbConnection)
                return self::$_db;
            else
                throw new CDbException(Yii::t('yii', 'Active Record requires a "db" CDbConnection application component.'));
        }
    }

    public static function getDb() {
        return Yii::$app->db_game;
    }

    /**
     * Returns the static model of the specified AR class.
     * @return t_user the static model class
     */
    public static function model($className = __CLASS__) {
        return new TSendmail();
    }

    public static function sendWarning($mail_to, $msg, $title) {
        $start = microtime(true);
        try {
            $array_mail = array();
            if (!is_array($mail_to) || !count($mail_to)) {
                throw new Exception("mail address param must be array! Just like: array('mail' => 'xunlei@xunlei.com', 'name' => 'xunlei')");
            } else {
                if (isset($mail_to['mail'])) {
                    $array_mail[] = $mail_to;
                } else {
                    $array_mail = $mail_to;
                }
            }
            $mailto = json_encode($array_mail);
            $time   = time();
            $sql    = "insert into " . self::getTableName() . "(status,content,mailto,title,ctime)value(0,'{$msg}','{$mailto}','{$title}',{$time})";
            self::getDb()->createCommand($sql)->execute();
            unset($addr_array);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', 'gamejewel');
        }
    }

}
