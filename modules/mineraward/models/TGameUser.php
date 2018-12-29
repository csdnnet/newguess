<?php

namespace app\modules\mineraward\models;

use Yii;
use app\modules\mineraward\components\CGameActiveRecord;
use yii\base\Exception;
use app\modules\mineraward\models\GXCApi;

/**
 * This is the model class for table "t_game_jewel_follow".
 *
 * The followings are the available columns in table 't_game_jewel_follow':
 * @property integer $id
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $cost
 * @property string $game
 */
class TGameUser extends CGameActiveRecord {

    public static function tableName() {
        return self::getTableName();
    }

    public static function getTableName() {
        $logTableName = 't_game_user';
        $db           = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $logTableName")->queryAll();
        } catch (Exception $e) {
            $command      = $db->createCommand();
            $tableOptions = "AUTO_INCREMENT=65956 CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $command->createTable($logTableName, array(
                'id'     => 'pk',
                'userid' => 'varchar(64) NOT NULL',
                'uuid'   => 'varchar(64) NOT NULL',
                'status' => "int(11) DEFAULT '1'",
                'cost'   => 'decimal(20,8) default 0',
                'ctime'  => 'int(11) default 0',
                'extint' => 'int(11) default 0',
                'code'   => 'varchar(32) default NULL'
                    ), $tableOptions)->execute();
            $command->createIndex("index_userid", $logTableName, array('userid'))->execute();
        }
        return $logTableName;
    }

    public static function getGameUserInfoByUid($UID) {
        $sql = "select * from " . self::tableName() . " where userid=`{$UID}` ";
        $r   = self::getDb()->createCommand($sql)->queryOne();
        return $r;
    }

    public static function getGameUserInfoByUserid($userid) {
        $sql = "select * from " . self::tableName() . " where id=`{$userid}` ";
        $r   = self::getDb()->createCommand($sql)->queryOne();
        return $r;
    }

    public static function getUserIdByUID($UID) {
        $sql = "select * from " . self::tableName() . " where userid=:userid ";
        $r   = self::getDb()->createCommand($sql)->bindParam(":userid", $UID)->queryOne();
        if ($r) {
            return $r['id'];
        }
        return false;
    }

    public static function getUIDByUserId($user_id) {
        $sql = "select * from " . self::tableName() . " where id=:id ";
        $r   = self::getDb()->createCommand($sql)->bindParam(":id", $user_id)->queryOne();
        if ($r) {
            return $r['userid'];
        }
        return false;
    }

    public static function getSharedByUserId($user_id) {
        $sql = "select extint from " . self::tableName() . " where id=:id ";
        $r   = self::getDb()->createCommand($sql)->bindParam(":id", $user_id)->queryOne();
        if ($r) {
            return $r['extint'];
        }
        return false;
    }

    public static function updateGameUser($UID, $uuid, $shared = 0) {
        $sql     = "insert into " . self::tableName() . "(userid,uuid,extint)value(:userid,:uuid,:extint)";
        $command = self::getDb()->createCommand($sql);
        $command->bindParam(":userid", $UID);
        $command->bindParam(":uuid", $uuid);
        $command->bindParam(":extint", $shared);
        $r       = $command->execute();
        if ($r) {
            return true;
        }
        return false;
    }

    public static function getSharedCodeByUserid($user_id) {
        $sql = "select code from " . self::tableName() . " where id=:id ";
        $r   = self::getDb()->createCommand($sql)->bindParam(":id", $user_id)->queryOne();
        if ($r && $r['code']) {
            return $r['code'];
        }
        $result = GXCApi::getShareCode($user_id);
        Yii::error(json_encode($result), "jewel");
        if ($result && isset($result['code']) && ($result['code'] == "success" || $result['code'] == 100)) {
            $code    = $result['data'];
            $sql     = "update " . self::tableName() . " set code=:code where id=:id ";
            $command = self::getDb()->createCommand($sql);
            $command->bindParam(":code", $code);
            $command->bindParam(":id", $user_id);
            $command->execute();
            return $code;
        }
        return false;
    }

    private static $instance = null;

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your \yii\db\ActiveRecord descendants!
     * @param string $className active record class name.
     * @return TGuessJewelRound the static model class
     */
    public static function model() {
        if (!self::$instance) {
            self::$instance = new TGameJewelFollow();
        }
        return self::$instance;
    }

}
