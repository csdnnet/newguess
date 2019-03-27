<?php

namespace app\modules\luckyminer\models;

use Yii;
use app\modules\luckyminer\components\CGameActiveRecord;
use yii\base\Exception;

/**
 * This is the model class for table "t_game_luckyminer".
 *
 * The followings are the available columns in table 't_game_luckyminer':
 * @property integer $roundid
 * @property integer $turnid
 * @property integer $userid
 * @property string $box1
 * @property integer $box2
 * @property integer $box3
 * @property integer $box4
 * @property integer $status
 * @property integer $ctime
 * @property integer $expire
 */
class TGuessJewel extends CGameActiveRecord {

    const GAME_NAME                   = TGuessJewelRound::GAME_NAME;
    const STATUS_GUESSING             = 0;
    const STATUS_LOCKED_SETTLEMENTING = 1;
    const STATUS_UNREAD_BY_USER       = 2;
    const STATUS_GAME_OVER            = 3;
    const MAX_CLICK                   = 400;
    const SUPER_MULTI                 = 40;
    const SUPER_STEP                  = 10000;
    //默认支持币种
    const DEFAULT_SUPPORT_CRYPTO      = "USDT";

    public static function supportCryptoList() {
        return ["USDT", "EOS"];
    }

    public static function tableName() {
        return self::getTableName();
    }

    private static $tablename = '';

    public static function getTableName() {

        $tableName = 't_game_luckyminer';

        if (self::$tablename != $tableName) {
            $db = self::getDb();
            try {
                $db->createCommand("SHOW FULL COLUMNS FROM  $tableName")->queryAll();
            } catch (Exception $e) {
                $command = $db->createCommand();
                $command->createTable($tableName, array(
                    'roundid' => "int(11) NOT NULL",
                    'turnid'  => "int(11) NOT NULL",
                    'userid'  => "int(11) NOT NULL",
                    'crypto'  => "varchar(8) COLLATE utf8_bin NOT NULL",
                    'box1'    => "decimal(20,8) DEFAULT 0  COMMENT 'First box click number'",
                    'box2'    => "decimal(20,8) DEFAULT 0 COMMENT 'Second box click number'",
                    'box3'    => "decimal(20,8) DEFAULT 0 COMMENT 'Third box click number'",
                    'box4'    => "decimal(20,8) DEFAULT 0 COMMENT 'Four box click number'",
                    'status'  => "int(3) DEFAULT '0' COMMENT 'Status 0:guessing 1:locked 2:Settlemented and unread 3:game over'",
                    'ctime'   => "int(11) DEFAULT '0' COMMENT 'create time'",
                    'expire'  => "int(11) DEFAULT '0' COMMENT 'Expire time'",
                    'income'  => "decimal(20,8) DEFAULT 0",
                    'ext'     => "decimal(20,8) DEFAULT 0",
                    'ext1'    => "int(11) DEFAULT '0'",
                    'extstr'  => "varchar(11) COLLATE utf8_bin DEFAULT '0'",
                    'pid'     => "int(11) DEFAULT '0' COMMENT ''",
                ))->execute();
                $command->addPrimaryKey($tableName . "_key", $tableName, array('roundid', 'turnid', 'userid', 'crypto'))->execute();
                $command->createIndex("index_userid", $tableName, array('userid'))->execute();
            }
        }
        return self::$tablename = $tableName;
    }

    /**
     * 获取某局统计下注汇总
     * @param type $roundid
     * @param type $turnid
     * @param type $cache
     * @return type
     */
    public static function getTurn($roundid, $turnid, $crypto, $cache = true) {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . '_turn_' . $roundid . "_" . $turnid;
        if ($cache) {
            $turn = $filecache->get($key);
        } else {
            $turn = FALSE;
        }

        if (!$turn || !$cache) {
            $sql     = "select SUM(box1) AS box1sum, SUM(box2)  AS box2sum , SUM(box3) AS box3sum, SUM(box4) AS box4sum "
                    . "from " . TGuessJewel::tableName()
                    . " where roundid=:roundid AND turnid=:turnid and crypto=:crypto";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $roundid);
            $command->bindParam(":turnid", $turnid);
            $command->bindParam(":turnidcrypto, $crypto);
            $result  = $command->queryOne();

            $turn = $result ?
                    ['1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']), '4' => floatval($result['box4sum'])] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
            $filecache->set($key, $turn, 2); //两秒刷新一次本轮结果
        }
        return $turn;
    }


    public static function extfunc($roundid, $turnid, $resultboxid) {
        $sql = "select userid,crypto,(box1+box2+box3+box4)as total_push from " . self::tableName() . " where roundid={$roundid} and turnid={$turnid} group by userid,crypto";
        $all = self::getDb()->createCommand($sql)->queryAll();
        foreach ($all as $value) {
            dividend\TDividend::updateDividend($value['userid'],$value['crypto'], $value["total_push"]);
        }
    }

}
