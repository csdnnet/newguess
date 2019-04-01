<?php

/**
 * This is the model class for table "t_user".
 *
 * The followings are the available columns in table 't_user':
 * @property int $userid
 * @property int $id
 * @property int $count
 * @property int $ctime
 * @property int $origin
 * @property int $action
 * @property int $actionid
 * @property int $handcount
 * @property string $ext
 */

namespace app\modules\luckyminer\models;

use yii\base\Exception;

class ActionRecord {

    public static $ACCOUNTDESID = array(
        '0'    => 'error',
        '1'    => 'collect', //收集水晶
        '2'    => 'getinfo', //PC用的,用户账户基本信息
        '3'    => 'asset', //我的资产
        '4'    => 'assetio', //资产出入账查询
        '5'    => 'summary', //矿机摘要，水晶、宝箱等信息
        '2001' => 'hand_collect', //收集水晶
        '2004' => 'hand_assetio', //资产出入账查询
        '2006' => 'hand_drawpkg', //提现
            //以下是android
    );

    /**
     * @return string the associated database table name
     */
    public static function tableName($date = '') {
        $dateid = $date ? date('Ymd', strtotime($date)) : date('Ymd');
        return self::getTableName($dateid); //'t_' . get_class() . '_' . $dateid;
    }

    public static $_db;

    public static function getDbConnection() {
        if (self::$_db !== null)
            return self::$_db;
        else {
            self::$_db = Yii::$app->db_luckyminer;
            if (self::$_db instanceof CDbConnection)
                return self::$_db;
            else
                throw new CDbException(Yii::t('yii', 'Active Record requires a "db" CDbConnection application component.'));
        }
    }

    public static function getTableName($dateid = '') {
        $id        = $dateid ? $dateid : date('Ymd');
        $tableName = 't_' . get_class() . '_' . (YII_DEBUG ? 'test_' . $id : $id);
        return $tableName;
    }

    public static function createTable($tableName) {
        try {
            self::getDbConnection()->createCommand()->createTable($tableName, array(
                'id'        => 'pk',
                'actionid'  => 'int(11) default 0',
                'action'    => 'varchar(64)', //true is Deposits false is withdrawals
                'userid'    => 'int(11)',
                'ctime'     => 'int(11)', //
                'origin'    => 'tinyint(1) default 4',
                'count'     => 'int(11) default 0',
                'handcount' => 'int(11) default 0', //0为自动操作，非0为手动操作
                'ext'       => 'varchar(255) default NULL',
                'time_id'   => 'int(11) unsigned DEFAULT NULL',
            ))->execute();
//创建索引
            self::getDbConnection()->createCommand()->createIndex('uid_actid_timeid_index', $tableName, 'userid,actionid,time_id')->execute();
        } catch (\yii\db\Exception $exc) {
            CUtil::writeLog('getTableName', 0, 'table name:' . $tableName . ' is create failed!!!!', 1, 'error', __METHOD__);
//return false;
        }
    }

    /**
     * Returns the static model of the specified AR class.
     * @return t_user the static model class
     */
    public static function model($className = __CLASS__) {
        return new ActionRecord(); //parent::model($className);
    }

    /**
     * @param $userid  user id
     * @param $withdraw  withdraw or not
     * @param $amount amount
     * @param $ctime create time
     * @param $hand hand or not
     * @param $remarks description
     * @param $origin action of origin device
     * @param $type
     * @throws CDbException
     */
    public static function RecordAction($userid, $act, $hand = 0, $ctime = '', $origin = '', $ext = '') {
        $func     = __FUNCTION__;
        $start    = microtime(TRUE);
        $actionid = 0;
        try {
            if (is_numeric($act)) {
                $actionid = (isset(self::$ACCOUNTDESID[$act])) ? $act : 0;
            } elseif (!!strval($act)) {
                $action = strtolower($act);
                if (!!$action && array_search($action, self::$ACCOUNTDESID)) {
                    $keys = array_keys(self::$ACCOUNTDESID);
                    foreach ($keys as $key => $value) {
                        if (isset(self::$ACCOUNTDESID[$value]) && self::$ACCOUNTDESID[$value] == $action) {
                            $actionid = intval($value);
                            break;
                        }
                    }
                }
            }

            $action = self::$ACCOUNTDESID[$actionid];
            $userid = intval($uid);
//记录用户详细行为

            $time      = $ctime ? $ctime : time();
            $time_id   = date('Ymd');
            $tablename = self::tableName();
            $arf       = array();
            try {
                $sql     = "select id,count,userid,action from {$tablename} where userid=:userid and actionid=:actionid and time_id=:time_id";
                $command = self::getDbConnection()->createCommand($sql);
                $command->bindParam(":userid", $userid);
                $command->bindParam(":actionid", $actionid);
                $command->bindParam(":time_id", $time_id);
                $arf     = self::getDbConnection()->createCommand($sql)->queryOne();
            } catch (Exception $ex) {
                if (preg_match("/Base table or view not found/", $ex->getMessage())) { // 表不存在
                    self::createTable($tablename);
                }
            }

            if ($arf && isset($arf['userid'])) {
//$msg = "  action:{$arf['action']} id:". intval($arf['id'])." count:".(intval($arf['count']) + 1)." old count:{$arf['count']}";
                $sql = "update {$tablename} set " . ((!intval($hand)) ? "count=count+1" : "handcount=handcount+1") . " where id={$arf['id']}";
                self::getDbConnection()->createCommand($sql)->execute();
            } else {
//插入数据
                $origin    = (!!$origin) ? $origin : Controller::device_typeid();
                list($_handcount, $_count) = (intval($hand)) ? array(1, 0) : array(0, 1);
                $sqlInsert = "insert into {$tablename}(actionid,action,userid,ctime,origin,count,handcount,ext,time_id) "
                        . "values(:actionid,:action,:userid,:ctime,:origin,:count,:handcount,:ext,:time_id)";
                $command   = self::getDbConnection()->createCommand($sqlInsert);
                $command->bindParam(":actionid", $actionid);
                $command->bindParam(":action", $action);
                $command->bindParam(":userid", $userid);
                $command->bindParam(":ctime", $time);
                $command->bindParam(":origin", $origin);
                $command->bindParam(":count", $_count);
                $command->bindParam(":handcount", $_handcount);
                $command->bindParam(":ext", $ext);
                $command->bindParam(":time_id", $time_id);
                self::getDbConnection()->createCommand($sqlInsert)->execute();
            }
            return TRUE;
        } catch (Exception $exc) {
            CUtil::writeLog($func, 99, 'insert data to ' . self::tableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

}
