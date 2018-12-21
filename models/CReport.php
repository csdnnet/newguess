<?php

/**
 * Created by PhpStorm.
 * User: admin
 * Date: 2017/6/8
 * Time: 16:17
 */

namespace app\models;

use yii;
use app\models\CUtil;
use app\models\CError;
use app\models\CAccount;
use app\models\TReportpv;

class CReport {

    //游戏任务
    const CH_TASK_1 = 1001;
    const CH_TASK_2 = 1002;
    const CH_TASK_3 = 1003;
    const CH_TASK_4 = 1004;
    const CH_TASK_5 = 1005;
    const CH_TASK_6 = 1006;
    const CH_TASK_7 = 1007;
    const CH_TASK_8 = 1008;
    const CH_TASK_9 = 1009;
    const CH_TASK_10 = 1010;
    const CH_TASK_11 = 1011;
    const CH_TASK_12 = 1012;
    const CH_TASK_13 = 1013;
    const CH_TASK_14 = 1014;
    const CH_TASK_15 = 1015;
    const CH_TASK_16 = 1016;
    const CH_TASK_17 = 1017;
    const CH_TASK_18 = 1018;
    const CH_TASK_19 = 1019;
    //每日任务
    const CH_TASK_2001 = 2001;
    const CH_TASK_2002 = 2002;
    const CH_TASK_2003 = 2003;
    const CH_TASK_2004 = 2004;
    const CH_TASK_2005 = 2005;
    //来抽奖渠道
    const CH_LOTTERY_3001 = 3001;//积分乐点击
    const CH_LOTTERY_3002 = 3002;//9元红包点击
    const CH_LOTTERY_3003 = 3003;//积分乐曝光
    const CH_LOTTERY_3004 = 3004;//9元红包曝光
    const CH_LOTTERY_3005 = 3005;//banner点击
    const CH_LOTTERY_3006 = 3006;//来抽奖中金币 前端
    const CH_LOTTERY_3007 = 3007;//来抽奖中金币 后端

    static public function getDB() {
        return Yii::$app->db_log;
    }

    /*
     * 插入新手任务记录
     * @param type $userid
     * @return number 
     */

    public function insertReport($userid, $ch) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        try {
            $connection = self::getDB();
            $tablename = TReportpv::getTableName();
            $sql = "insert into {$tablename} (user_id, ch) values (:user_id, :ch)";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $userid);
            $command->bindParam(":ch", $ch);
            $res = $command->execute();
            if ($res) {
                return ['iRet' => 0, 'sMsg' => 'ok'];
            } else {
                return ['iRet' => -99, 'sMsg' => 'error'];
            }
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => -99, 'sMsg' => 'error'];
        }
    }

    static public function getReportAppid($rid) {
        $taskarr = [
            1003 => "2017090408550279",
            1004 => "2017090508566356",
            1005 => "2017090108502293",
            1006 => "2017090508566176",
            1007 => "2017092208870109",
            1009 => "2017110209687640",
            1010 => "2017112900243210",
            1012 => "2017120600410982",
            1013 => "2017111509949928",
            1014 => "2017122101033593",
            1015 => "2018011601912530",
            1016 => "2018011701940705",
            1017 => "2018020702155213",
            1018 => "2018020102124672",
            1019 => "2018030702333286",
        ];
        return $taskarr[$rid];
    }

}
