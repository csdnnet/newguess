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

    /**
      注意：在这里增加ID时务必在SVN：http://10.10.16.252/code_svn/xl_download/data_server/dcdn/trade/Doc/redCrystal/入账记录业务号ID分配情况CollectRecrod.xlsx 增加相应记录

      务必注意，以免引起冲突！！！！！！
     */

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

    /*
      注意：在这里增加ID时务必在SVN：http://10.10.16.252/code_svn/xl_download/data_server/dcdn/trade/Doc/redCrystal/入账记录业务号ID分配情况CollectRecrod.xlsx 增加相应记录

      务必注意，以免引起冲突！！！！！！
     */

    /**
     * @return string the associated database table name
     */
    public static function tableName() {
        //$tablename = $this->getTableName();
        return self::getTableName();
    }

    public static $_db;

    public function getDbConnection() {
        if (self::$_db !== null)
            return self::$_db;
        else {
            self::$_db = self::getDb();
            if (self::$_db instanceof CDbConnection)
                return self::$_db;
            else
                throw new CDbException(Yii::t('yii', 'Active Record requires a "db" CDbConnection application component.'));
        }
    }

    public static function getDb() {
        return Yii::$app->db;
    }

    private static $tableexist = '';

    public static function getTableName() {
        $tableName = 't_' . get_class();
        return $tableName;
        if (!self::$tableexist) {
            $sql = 'SHOW FULL COLUMNS FROM ' . $tableName;
            try {
                self::$tableexist = (self::getDb()->createCommand($sql)->queryAll());
            } catch (Exception $e) {
                self::$tableexist = false;
            }

            if (!self::$tableexist) {
                try {
                    self::getDb()->createCommand()->createTable($tableName, array(
                        'id'        => 'pk',
                        'withdraw'  => "tinyint(1) DEFAULT '0' COMMENT '1 is Deposits, 0 is withdrawals'", //0:取，非0：存
                        'amount'    => "decimal(20,4)  DEFAULT '0' COMMENT 'amount of withdraw or deposits'",
                        'type'      => "tinyint(4)  DEFAULT '0' COMMENT 'remarks type'",
                        'userid'    => "int(11)",
                        'ctime'     => 'int(11)',
                        'origin'    => "tinyint(1)  DEFAULT '0' COMMENT 'the type of device(1:android,2:ios,3:browser……)'",
                        'remarks'   => "varchar(255)  DEFAULT NULL COMMENT 'descript of collect record'",
                        'ext'       => 'varchar(255) DEFAULT NULL',
                        'device_id' => 'varchar(32) COLLATE utf8_bin DEFAULT NULL',
                    ))->execute();
                } catch (\yii\db\Exception $exc) {
                    CUtil::writeLog('getTableName', 0, 'table name:' . $tableName . ' is create failed!!!!', 1, 'error', 'db');
                    return self::$tableexist;
                }
            }
        }
        return $tableName;
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('withdraw,amount,userid', 'required'),
            array('userid,ctime,type,withdraw,origin', 'numerical', 'integerOnly' => true),
            array('userid, ctime', 'length', 'max' => 11),
            array('amount', 'length', 'max' => 20),
            array('withdraw,origin,type', 'length', 'max' => 4),
            array('remarks,ext', 'length', 'max' => 254),
            // The following rule is used by search().
            // Please remove those attributes that should not be searched.
            array('userid, amount, withdraw, ctime,id,remarks,ext,origin,type,device_id', 'safe', 'on' => 'search'),
        );
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     *
     * Typical usecase:
     * - Initialize the model fields with values from filter form.
     * - Execute this method to get CActiveDataProvider instance which will filter
     * models according to data in model fields.
     * - Pass data provider to CGridView, CListView or any similar widget.
     *
     * @return CActiveDataProvider the data provider that can return the models based on the search/filter conditions.
     */
    public function search() {
        // Warning: Please modify the following code to remove attributes that
        // should not be searched.
        $criteria = new CDbCriteria;
        $criteria->compare('userid', $this->userid, true);
        $criteria->compare('amount', $this->amount, true);
        $criteria->compare('id', $this->id, true);
        $criteria->compare('withdraw', $this->withdraw, true);
        $criteria->compare('ctime', $this->ctime, true);
        $criteria->compare('type', $this->type, true);
        $criteria->compare('origin', $this->origin, true);
        $criteria->compare('remarks', $this->remarks, true);
        $criteria->compare('ext', $this->ext, true);
        return new CActiveDataProvider($this->tableName(), array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * @return t_user the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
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
    public static function KeepAccount($userid, $withdraw, $amount, $ctime = 0, $type = 0, $origin = '', $ext = '', $device_id = null) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            $luserid    = intval($userid);
            $lwithdraw  = intval($withdraw);
            $lctime     = $ctime > 0 ? $ctime : time();
            $lamount    = intval($amount) | 0;
            $ltype      = intval($type) | 0;
            $lremarks   = self::$ACCOUNTDESID[$type];
            $lorigin    = (!!$origin) ? intval($origin) : Controller::device_typeid();
            $lext       = $ext | '';
            $ldevice_id = strval($device_id);
            $sql        = "insert HIGH_PRIORITY into " . self::getTableName() . "(userid, amount, withdraw, ctime,remarks,ext,origin,type,device_id)
                     value({$luserid}, {$lamount}, {$lwithdraw},{$lctime},'{$lremarks}','{$lext}',{$lorigin},{$ltype},'{$ldevice_id}')";
            self::getDb()->createCommand($sql)->execute();
        } catch (\yii\db\Exception $exc) {
            CUtil::writeLog($func, 99, 'insert data to ' . self::getTableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', 'db');
            throw $exc;
        }
    }

    function replaceStartFilter($string, $replacement, $start = 0, $length = 0) {
        $count = mb_strlen($string, 'UTF-8'); //此处传入编码，建议使用utf-8。此处编码要与下面mb_substr()所使用的一致
        if (!$count) {
            return $string;
        } elseif ($length < 1 || ($length + $start > $count)) {
            $end = $count;
        } else {
            $end = $start + $length;
        }

        $i            = 0;
        $returnString = '';
        while ($i < $count) {
            $tmpString    = mb_substr($string, $i, 1, 'UTF-8'); // 与mb_strlen编码一致
            $returnString .= ($start <= $i && $i < $end) ? $replacement : $tmpString; //$returnString .= '*';
            $i++;
        }
        return $returnString;
    }

}
