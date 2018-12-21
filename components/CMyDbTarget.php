<?php

/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */
//自己处理日志类

namespace app\components;

use Yii;
use yii\db\Connection;
use yii\helpers\VarDumper;
use yii\log\DbTarget;

/**
 * DbTarget stores log messages in a database table.
 *
 * The database connection is specified by [[db]]. Database schema could be initialized by applying migration:
 *
 * ```
 * yii migrate --migrationPath=@yii/log/migrations/
 * ```
 *
 * If you don't want to use migration and need SQL instead, files for all databases are in migrations directory.
 *
 * You may change the name of the table used to store the data by setting [[logTable]].
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class CMyDbTarget extends DbTarget {

    /**
     * @var Connection|array|string the DB connection object or the application component ID of the DB connection.
     * After the DbTarget object is created, if you want to change this property, you should only assign it
     * with a DB connection object.
     * Starting from version 2.0.2, this can also be a configuration array for creating the object.
     */
    public $db = NULL;

    /**
     * @var string name of the DB table to store cache content. Defaults to "log".
     */
    public $logTable = '{{%log}}';

    /**
     * Initializes the DbTarget component.
     * This method will initialize the [[db]] property to make sure it refers to a valid DB connection.
     * @throws InvalidConfigException if [[db]] is invalid.
     */
    public function init() {
        parent::init();
    }

    /**
     * 按天命名表
     * @return type
     */
    public function getTableName() {
        return $this->logTable . "_" . date('Ymd');
    }

    /**
     * 建表
     * @param type $tableName
     * @return boolean
     */
    public function createTable($tableName) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        try {
            $sql = "CREATE TABLE `{$tableName}` ("
                    . "`id` bigint(20) NOT NULL AUTO_INCREMENT,"
                    . "`level` integer DEFAULT NULL,"
                    . "`category` varchar(255) DEFAULT NULL,"
                    . "`log_time` double DEFAULT NULL,"
                    . "`prefix` text CHARACTER SET utf8,"
                    . "`message` text CHARACTER SET utf8,"
                    . "`userinfo` text CHARACTER SET utf8,"
                    . "`timestr` varchar(24) DEFAULT NULL,"
                    . "PRIMARY KEY (`id`),"
                    . "key `idx_log_level` (`level`),"
                    . "key `idx_log_category` (`category`)"
                    . ") ENGINE=InnoDB DEFAULT CHARSET=latin1;";
            return $this->db->createCommand($sql)->execute();
        } catch (Exception $ex) {
            //error
            //var_dump($ex);
            return FALSE;
        }
    }

    /**
     * Stores log messages to DB.
     */
    public function export() {
        if($this->db === NULL){
            $this->db = Instance::ensure($this->db, Connection::className());
        }
        //$tableName = $this->db->quoteTableName($this->logTable);
        $tableName = $this->getTableName();
        $sql = "INSERT INTO $tableName ([[level]], [[category]], [[log_time]], [[prefix]], [[message]], [[userinfo]], [[timestr]])
                VALUES (:level, :category, :log_time, :prefix, :message,:userinfo,:timestr)";
        $command = $this->db->createCommand($sql);
        $userid = '';
        //$userip = '';
        if (isset($_COOKIE['userid'])) {
            $userid = $_COOKIE['userid'];
        }
        if(defined('YII_CONSOLE')){
            $userip = '';
        } else{
            $userip =  Yii::$app->request->getUserIP();
        }
        
        $server = gethostname();
        $msg = array(
            'userId' => $userid,
            'userIp' => $userip,
            'server' => $server,
        );
        $jsonStr = json_encode($msg);
        $timeStr = date('Y-m-d H:i:s');
        foreach ($this->messages as $message) {
            //echo "+\n";
            list($text, $level, $category, $timestamp) = $message;
            if (!is_string($text)) {
                // exceptions may not be serializable if in the call stack somewhere is a Closure
                if ($text instanceof \Throwable || $text instanceof \Exception) {
                    $text = (string) $text;
                } else {
                    //echo "------------\n";
                    $text = VarDumper::export($text);
                }
            }
            try {
                $command->bindValues([
                    ':level' => $level,
                    ':category' => $category,
                    ':log_time' => $timestamp,
                    ':prefix' => $this->getMessagePrefix($message),
                    ':message' => $text,
                    ':userinfo' => $jsonStr,
                    'timestr' => $timeStr,
                ])->execute();
            } catch (\Exception $ex) {
                if (isset($ex->errorInfo) && $ex->errorInfo[1] == 1146) {
                    //表不存在错误
                    $bCreate = $this->createTable($tableName);
                    if ($bCreate) {
                        $command->execute();
                    }
                }
            }
        }
    }

}
