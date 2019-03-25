<?php

namespace app\modules\luckygxcminer\models;

use Yii;
use app\models\CUtil;

class TSendmail extends \yii\db\ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        return self::getTableName();
    }

    public static $tablename = null;

    public static function getTableName() {
        if (self::$tablename) {
            return self::$tablename;
        }
        $tableName = '{{%sendmail}}';
        $db        = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
        } catch (\yii\db\Exception $e) {
            $tableOptions = "CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $db->createCommand()->createTable($tableName, array(
                'id'       => "int(11) unsigned DEFAULT '0' COMMENT 'create time ID ctime/(15*60)'",
                'md5'      => "varchar(64) DEFAULT NULL  COMMENT 'content MD5'",
                'status'   => "int(5) unsigned DEFAULT '0'",
                'count'    => "int(11) unsigned DEFAULT '0' COMMENT 'mail count'",
                'content'  => "text COLLATE utf8_bin",
                'title'    => "text COLLATE utf8_bin",
                'mailto'   => "text COLLATE utf8_bin",
                'mailfrom' => "text COLLATE utf8_bin",
                'ctime'    => "int(11) unsigned DEFAULT '0' COMMENT 'create time'",
                'exttext'  => "text COLLATE utf8_bin",
                    ), $tableOptions)->execute();
            $db->createCommand()->addPrimaryKey('table_key', $tableName, ['id', 'md5'])->execute();
        }
        return self::$tablename = $tableName;
    }

    public static function getDb() {
        return Yii::$app->get('db_luckygxcminer');
    }

    /**
     * 
     * @param type $mail_to    ['123@163.com' => "123",'321@mail.com'=>321]
     * @param type $msg
     * @param type $title
     * @throws \Exception
     */
    public function saveToDbForSend($mail_to, $msg, $title) {
        $start = microtime(true);
        try {
            $array_mail = array();
            if (!is_array($mail_to) || !count($mail_to)) {
                throw new \Exception("mail address param must be array! Just like: array('mail' => 'support@lendchain.io', 'name' => 'Support')");
            } else {
                if (isset($mail_to['mail'])) {
                    $array_mail[] = $mail_to;
                } else {
                    $array_mail = $mail_to;
                }
            }
            $time   = time();
            $md5    = md5($msg);
            $id     = floor($time / (5 * 60));
            $mailto = addslashes(json_encode($array_mail));
            $msg    = addslashes($msg);
            $sql    = "insert into " . self::getTableName() . "(id,md5,status,content,mailto,title,ctime)value({$id},'{$md5}',0,'{$msg}','{$mailto}','{$title}',{$time})ON DUPLICATE KEY UPDATE  count=count+1";
            self::getDb()->createCommand($sql)->execute();
            unset($array_mail);
            unset($mailto);
        } catch (\Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
        }
    }

    /**
     * 发送邮件（将存入数据库中需要发送的邮件定时发送出去）
     */
    public function sendWarningFromDb() {
        $sql   = "select * from " . TSendmail::tableName() . " where status=0";
        $rows  = self::getDb()->createCommand($sql)->queryAll();
        $error = '';
        if ($rows && count($rows)) {
            foreach ($rows as $id => $row) {
                try {
                    $addr_array = json_decode($row['mailto'], true);
                    self::sendWarningMailNow($addr_array, $row['title'] . " 【WARNING COUNT:" . $row['count'] . "】", $row['content']);
                    $sql        = "update " . TSendmail::tableName() . " set status=1 where id=" . $row['id'];
                    self::getDb()->createCommand($sql)->execute();
                } catch (\Exception $exc) {
                    $error .= "邮件发送失败：" . json_encode($row) . "\r\n缘由：" . json_encode($exc->getMessage()) . "\n";
                }
            }
        }
        return $error;
    }

    public static function sendWarningMailLater($mail_to, $subject, $msg, $compose = NULL, $from_title = '后台告警邮件') {
        try {
            $webhook     = "https://oapi.dingtalk.com/robot/send?access_token=b2aba5004382d36fdb961a59034691a7d1f8d9285cd99339a3e685a66936dd73";
            $message     = "Subject:" . $subject . "---" . $from_title . " msg:" . $msg;
            $data        = array('msgtype' => 'text', 'text' => array('content' => $message));
            $data_string = json_encode($data);
            self::request_by_curl($webhook, $data_string);
        } catch (\Exception $ex) {
            
        }
        return self::instance()->saveToDbForSend($mail_to, $msg, subject . "---" . $from_title);
    }

    public static function sendWarningMailNow($to, $subject, $msg, $compose = NULL, $from_title = '后台告警邮件') {
        $mailer = Yii::$app->mailer;
        $result = $mailer->compose($compose)//'text/html', ['contactForm' => $param]
                ->setTo($to)
                ->setSubject($subject)
                ->setTextBody(get_called_class()." Msg:".$msg, 'text/html', 'utf-8')
                ->send();
        return $result;
    }

    public static function request_by_curl($remote_server, $post_string) {
        $ch   = curl_init();
        curl_setopt($ch, CURLOPT_URL, $remote_server);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json;charset=utf-8'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

}
