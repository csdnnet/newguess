<?php

namespace app\modules\mineraward\models;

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
class TUser extends \yii\db\ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return self::tableName();
    }

    public static function tableName() {
        return 't_user';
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
        return Yii::$app->db;
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('user_id', 'required'),
            array('unget_giftbox', 'numerical', 'integerOnly' => true),
            array('user_id, phone', 'length', 'max' => 11),
            array('total_crystal, crystal, unget_crystal, origin_traffic', 'length', 'max' => 20),
            array('weixin', 'length', 'max' => 255),
            // The following rule is used by search().
            // Please remove those attributes that should not be searched.
            array('user_id, total_crystal, crystal, unget_crystal, origin_traffic, unget_giftbox, phone, weixin', 'safe', 'on' => 'search'),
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
            'user_id'        => 'User',
            'total_crystal'  => 'Total Crystal',
            'crystal'        => 'Crystal',
            'unget_crystal'  => 'Unget Crystal',
            'origin_traffic' => 'Origin Traffic',
            'unget_giftbox'  => 'Unget Giftbox',
            'phone'          => 'Phone',
            'weixin'         => 'Weixin',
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
        $criteria->compare('user_id', $this->user_id, true);
        $criteria->compare('total_crystal', $this->total_crystal, true);
        $criteria->compare('crystal', $this->crystal, true);
        $criteria->compare('unget_crystal', $this->unget_crystal, true);
        $criteria->compare('origin_traffic', $this->origin_traffic, true);
        $criteria->compare('unget_giftbox', $this->unget_giftbox);
        $criteria->compare('phone', $this->phone, true);
        $criteria->compare('weixin', $this->weixin, true);
        return new CActiveDataProvider('t_user', array(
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

    public function getMinerID($userid) {
        try {
            $connection = $this->getDbConnection();
            //更新t_user表用户水晶余额
            $sql        = "select minerid from {$this->tableName()}  where user_id=:userid";
            $cmd        = $connection->createCommand($sql);
            $cmd->bindParam(":userid", $userid, PDO::PARAM_INT);
            $data       = $cmd->queryOne();
            if ($data == 0) {
                return 0; //array('r' => -1, 'rd' => '查无此人');
            }
            return $data['minerid'];
        } catch (Exception $ex) {
            return -99; //array('r' => 99, 'rd' => '系统错误');
        }
    }

    public static function getMinerIDByUserid($userid) {
        try {
            $connection = self::getDb();
            $tablename  = self::tableName();
            $sql        = "select miner_id from {$tablename}  where user_id=:userid";
            $cmd        = $connection->createCommand($sql);
            $cmd->bindParam(":userid", $userid, PDO::PARAM_INT);
            $data       = $cmd->queryOne();
            if ($data == 0) {
                return 0; //array('r' => -1, 'rd' => '查无此人');
            }
            return $data['miner_id'];
        } catch (Exception $ex) {
            return -99; //array('r' => 99, 'rd' => '系统错误');
        }
    }

    public static function getAssertByUserid($userid) {
        try {
            $connection = self::getDb();
            //更新t_user表用户水晶余额
            $tablename  = self::tableName();
            $sql        = "select crystal from {$tablename}  where user_id=:userid";
            $cmd        = $connection->createCommand($sql);
            $cmd->bindParam(":userid", $userid, PDO::PARAM_INT);
            $data       = $cmd->queryOne();
            if ($data == 0) {
                return 0; //array('r' => -1, 'rd' => '查无此人');
            }
            return intval($data['crystal']);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', 'user');
            return -99; //array('r' => 99, 'rd' => '系统错误');
        }
    }

}
