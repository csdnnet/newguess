<?php

namespace app\modules\mineraward\models;

/**
 * This is the model class for table "t_game_config".
 *
 * The followings are the available columns in table 't_game_config':
 * @property string $name
 * @property string $iconurl
 * @property string $url
 * @property string $config
 * @property integer $status
 * @property integer $type
 * @property string $ext
 * @property integer $ctime
 * @property integer $update
 */
class TDailyCrystal extends \yii\db\ActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return self::tableName();
        //return 't_user';
    }

    public static function tableName() {
        return 't_daily_cryst';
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
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGameConfig the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

}
