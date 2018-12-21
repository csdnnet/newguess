<?php

namespace app\modules\mineraward\models;

use Yii;
use yii\db\ActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_dots".
 *
 * The followings are the available columns in table 't_game_dots':
 * @property integer $userid
 * @property integer $minerid
 * @property integer $type
 * @property integer $ext
 * @property string $ext2
 */
class TGameDots extends ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return self::tableName();
    }

    public static function tableName() {
        return 't_game_dots';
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
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('userid', 'required'),
            array('userid, minerid, type, ext', 'numerical', 'integerOnly' => true),
            array('ext2', 'length', 'max' => 255),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('userid, minerid, type, ext, ext2', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array();
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'userid'  => 'User id',
            'minerid' => 'Miner id',
            'type'    => 'Type',
            'ext'     => 'Ext',
            'ext2'    => 'Ext2',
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
     * @return CActiveDataProvider the data provider that can return the models
     * based on the search/filter conditions.
     */
    public function search() {
        // @todo Please modify the following code to remove attributes that should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('userid', $this->userid);
        $criteria->compare('minerid', $this->minerid);
        $criteria->compare('type', $this->type);
        $criteria->compare('ext', $this->ext);
        $criteria->compare('ext2', $this->ext2, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGameDots the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    /**
     * 
     * @param int $userid
     * @param int $minerid
     * @return boolean
     */
    public static function isDot($userid = '', $minerid = '') {
        try {
            $tablename = self::tableName();
            if ($userid) {
                $sql = "select minerid from {$tablename} WHERE userid={$userid}";
            } elseif ($minerid) {
                $sql = "select userid from {$tablename} WHERE minerid={$minerid}";
            } else {
                return false;
            }
            $user = self::getDb()->createCommand($sql)->queryOne();
            if ($user && $userid && isset($user['minerid']) || ($minerid && isset($user['userid']))) {
                return true;
            }
        } catch (Exception $ex) {
            
        }
        return false;
    }

    /**
     * 
     * @param int $num
     * @return array(userid,minerid)
     */
    public function getDots($num = 1) {
        $count    = intval($num);
        $sql      = "select userid,minerid from " . self::tableName() . " order by rand() LIMIT $count";
        $randuser = self::getDb()->createCommand($sql)->queryAll();
        return $randuser;
    }

}
