<?php

/**
 * This is the model class for table "t_game_luckyeosminer".
 *
 * The followings are the available columns in table 't_game_luckyeosminer':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $account
 * @property string $box1
 * @property integer $box2
 * @property integer $box3
 * @property integer $box4
 * @property integer $status
 * @property integer $ctime
 * @property integer $expire
 */

namespace app\modules\luckyeosminer\components;

use Yii;

class CGameActiveRecord {

    public static $_db;

    const ANDRIOD_ID = GANDROID_ID; // 水晶矿场app android
    const IOS_ID     = GIOS_ID; // 水晶矿场app ios
    const OTHER_ID   = GOTHER_ID; //水晶矿场客户端pc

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
        return Yii::$app->db_luckyeosminer;
    }

}
