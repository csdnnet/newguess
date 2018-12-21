<?php

/**
 * Created by PhpStorm.
 * User: admin
 * Date: 2017/6/7
 * Time: 17:45
 */

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\CError;

class TDbTarget extends ActiveRecord {

    private static $tablename = '';

    public static function dbConnection() {
        return Yii::$app->db_logcenter;
    }

    public static function getTableName($date) {
        $dt = 0;
        $dt = $date ? $date : date("Ymd");

        $tablename = "userlogs_{$dt}";
        if (self::$tablename == $tablename) {
            return self::$tablename;
        }
        return self::$tablename = $tablename;
    }

    private static $instance = null;

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGuess the static model class
     */
    public static function model() {
        if (!self::$instance) {
            self::$instance = new TGuess();
        }
        return self::$instance;
    }

}
