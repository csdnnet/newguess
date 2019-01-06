<?php

namespace app\modules\backend\models;

use Yii;
use \PDO;
use \Exception;
use app\modules\mineraward\models\TGameJewelFollow;

/**
 * 整个MIU的Action ID记录
 */
class TUserTrapped extends \yii\db\ActiveRecord {

    /**
     * @inheritdoc
     */
    public static function tableName($date = 0, $testTable = TRUE) {
        $dt = $date ? $date : date("Ymd");
        return self::getTableName($dt, $testTable);
    }

    public static $tablename = null;

    public static function getTableName($date = 0, $testTable = TRUE) {
        $dt        = $date ? $date : date("Ymd");
        $tablename = "t_user_trapped_{$dt}";
        if (!$testTable) {
            return $tablename;
        }

        if (self::$tablename == $tablename) {
            return self::$tablename;
        }
        if ($dt > date("Ymd") || $dt < '20190103') {
            return FALSE;
        }
        $db = self::getDb();
        try {
            $db->createCommand("SHOW FULL COLUMNS FROM  $tablename")->queryAll();
        } catch (\yii\db\Exception $e) {
            $tableOptions = "CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB";
            $db->createCommand()->createTable($tablename, array(
                'userid'  => "int(11) DEFAULT 0 COMMENT '用户ID'",
                'fresh'   => "tinyint(1) DEFAULT 0 COMMENT '是否为新用户'",
                'day0'    => "tinyint(1) DEFAULT 0 COMMENT '0天'",
                'day1'    => "tinyint(1) DEFAULT 0 COMMENT '1天'",
                'day2'    => "tinyint(1) DEFAULT 0 COMMENT '2天'",
                'day3'    => "tinyint(1) DEFAULT 0 COMMENT '3天'",
                'day4'    => "tinyint(1) DEFAULT 0 COMMENT '4天'",
                'day5'    => "tinyint(1) DEFAULT 0 COMMENT '5天'",
                'day6'    => "tinyint(1) DEFAULT 0 COMMENT '6天'",
                'day7'    => "tinyint(1) DEFAULT 0 COMMENT '7天'",
                'day8'    => "tinyint(1) DEFAULT 0 COMMENT '8天'",
                'day9'    => "tinyint(1) DEFAULT 0 COMMENT '9天'",
                'day10'   => "tinyint(1) DEFAULT 0 COMMENT '10天'",
                'day11'   => "tinyint(1) DEFAULT 0 COMMENT '11天'",
                'day12'   => "tinyint(1) DEFAULT 0 COMMENT '12天'",
                'day13'   => "tinyint(1) DEFAULT 0 COMMENT '13天'",
                'day14'   => "tinyint(1) DEFAULT 0 COMMENT '14天'",
                'day15'   => "tinyint(1) DEFAULT 0 COMMENT '15天'",
                'day16'   => "tinyint(1) DEFAULT 0 COMMENT '16天'",
                'day17'   => "tinyint(1) DEFAULT 0 COMMENT '17天'",
                'day18'   => "tinyint(1) DEFAULT 0 COMMENT '18天'",
                'day19'   => "tinyint(1) DEFAULT 0 COMMENT '19天'",
                'day20'   => "tinyint(1) DEFAULT 0 COMMENT '20天'",
                'day21'   => "tinyint(1) DEFAULT 0 COMMENT '21天'",
                'day22'   => "tinyint(1) DEFAULT 0 COMMENT '22天'",
                'day23'   => "tinyint(1) DEFAULT 0 COMMENT '23天'",
                'day24'   => "tinyint(1) DEFAULT 0 COMMENT '24天'",
                'day25'   => "tinyint(1) DEFAULT 0 COMMENT '25天'",
                'day26'   => "tinyint(1) DEFAULT 0 COMMENT '26天'",
                'day27'   => "tinyint(1) DEFAULT 0 COMMENT '27天'",
                'day28'   => "tinyint(1) DEFAULT 0 COMMENT '28天'",
                'day29'   => "tinyint(1) DEFAULT 0 COMMENT '29天'",
                'day30'   => "tinyint(1) DEFAULT 0 COMMENT '30天'",
                'day31'   => "tinyint(1) DEFAULT 0 COMMENT '31天'",
                'exttext' => "text DEFAULT NULL COMMENT 'text扩展'",
                    ), $tableOptions)->execute();
            $db->createCommand()->addPrimaryKey('table_key', $tablename, ['user_id'])->execute();
        }
        return self::$tablename = $tablename;
    }

    public static function getDbId() {
        return "db_log";
    }

    /**
     * @return \yii\db\Connection the database connection used by this AR class.
     */
    public static function getDb() {
        return Yii::$app->get(self::getDbId());
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['userid'], 'required'],
            [['userid', 'fresh'], 'integer'],
            [
                [
                    'userid', 'fresh', 'day0', 'day1', 'day2', 'day3', 'day4', 'day5', 'day6', 'day7',
                    'day8', 'day9', 'day10', 'day11', 'day12', 'day13', 'day14', 'day15', 'day16', 'day17', 'day18', 'day19',
                    'day20', 'day21', 'day22', 'day23', 'day24', 'day25', 'day26', 'day27', 'day28', 'day29', 'day30', 'day31', 'exttext', 'type'
                ],
                'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'userid'  => '用户ID',
            'fresh'   => '是否为新用户',
            'day0'    => '0天',
            'day1'    => '1天',
            'day2'    => '2天',
            'day3'    => '3天',
            'day4'    => '4天',
            'day5'    => '5天',
            'day6'    => '6天',
            'day7'    => '7天',
            'day8'    => '8天',
            'day9'    => '9天',
            'day10'   => '10天',
            'day11'   => '11天',
            'day12'   => '12天',
            'day13'   => '13天',
            'day14'   => '14天',
            'day15'   => '15天',
            'day16'   => '16天',
            'day17'   => '17天',
            'day18'   => '18天',
            'day19'   => '19天',
            'day20'   => '20天',
            'day21'   => '21天',
            'day22'   => '22天',
            'day23'   => '23天',
            'day24'   => '24天',
            'day25'   => '25天',
            'day26'   => '26天',
            'day27'   => '27天',
            'day28'   => '28天',
            'day29'   => '29天',
            'day30'   => '30天',
            'day31'   => '31天',
            'exttext' => '扩展'
        ];
    }

    public function collectData($date = 0) {
        try {
            $time         = strtotime($date > 0 ? $date : date("Y-m-d", time()));
            $dt           = date('Ymd', $time);
            $begin        = $time;
            $end          = $time + 60 * 60 * 24;
            $tablename    = TGameJewelFollow::getTableName($time, FALSE);
            $tempQuerySQL = "select distinct userid from {$tablename} where ctime>={$begin} and ctime<$end";
            echo $tempQuerySQL . " \r\n";
            $tempResult   = TGameJewelFollow::getDb()->createCommand($tempQuerySQL)->query();

            if ($tempResult && $tempResult->rowCount > 1) {
                echo "insert into " . self::tableName($dt) . " count:" . $tempResult->rowCount . "\r\n";
                $tempResult->next();
                $row = $tempResult->current();
                while ($row) {
                    $userid      = $row['userid'];
                    $fresh       = \app\modules\mineraward\models\TGameUser::isFresh($userid, $date);
                    $tableInsert = "insert into " . self::tableName($dt) . "(userid,fresh) values({$userid},{$fresh})";
                    self::getDb()->createCommand($tableInsert)->execute();

                    for ($i = 1; $i < 32; $i++) {
                        $tdt       = date("Ymd", $begin - $i * 24 * 60 * 60);
                        $tablename = self::tableName($tdt, FALSE);
                        if ($tablename) {
                            $sql = "update {$tablename} set day{$i} = 1 where userid={$userid}";
                            $r   = self::getDb()->createCommand($sql)->execute();
                        }
                    }

                    $tempResult->next();
                    $row = $tempResult->current();
                }
            }
        } catch (\Exception $exc) {
            echo $exc->getTraceAsString();
            return ['iRet' => -99, 'iData' => $exc->getTraceAsString()];
        }

        if (!$message) {
            return ['iRet' => 0, 'iData' => 'ok'];
        } else {
            return ['iRet' => -99, 'iData' => $message];
        }
    }

}
