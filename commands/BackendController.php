<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\backend\models\TUserTrapped;

/**
 * Site controller
 */
class BackendController extends Controller {

    public function actionUserTrapped($date = false) {
        date_default_timezone_set('Asia/Shanghai');
        $date         = $date ? $date : date("Ymd", time() - 24 * 60 * 60);
        $TUserTrapped = new TUserTrapped();
        return $TUserTrapped->collectData($date);
    }

    public function actionUserTrappedLucky($date = false) {
        date_default_timezone_set('Asia/Shanghai');
        $date         = $date ? $date : date("Ymd", time() - 24 * 60 * 60);
        $TUserTrapped = new \app\modules\lucky\models\TUserTrapped();
        return $TUserTrapped->collectData($date);
    }

    /**
     * m全体用户活跃留存数据
     */
    public function actionLoginStatis($date = false, $fresh = false) {
        date_default_timezone_set('Asia/Shanghai');
        $time       = $date ? strtotime($date) : time();
        $begin_time = $time - 31 * 24 * 60 * 60;
        $end_time   = $time;
        //查询本页显示的数据
        $key        = "USER_TRAPPED_DATA" . "_{$begin_time}_{$end_time}_fresh_{$fresh}";
        $fileCache  = Yii::$app->get("cache");
        $data       = (YII_ENV_DEV) ? FALSE : $fileCache->get($key);
        if (!$data) {
            $data    = [];
            $sql_pre = "select count(*) usercount,"
                    . "sum(day1) day1num,sum(day2) day2num,sum(day3) day3num,sum(day4) day4num,sum(day5) day5num,sum(day6) day6num,sum(day7) day7num,sum(day8) day8num,sum(day9) day9num,"
                    . "sum(day10) day10num,sum(day11) day11num,sum(day12) day12num,sum(day13) day13num,sum(day14) day14num,sum(day15) day15num,sum(day16) day16num,sum(day17) day17num,sum(day18) day18num,sum(day19) day19num,"
                    . "sum(day20) day20num,sum(day21) day21num,sum(day22) day22num,sum(day23) day23num,sum(day24) day24num,sum(day25) day25num,sum(day26) day26num,sum(day27) day27num,sum(day28) day28num,sum(day29) day29num,"
                    . "sum(day30) day30num,sum(day31) day31num from ";
            $sql_ext = '';
            if ($fresh > 0) {
                $sql_ext .= " and fresh=1 ";
            }
            for ($i = $begin_time; $i <= $end_time; $i = $i + 24 * 60 * 60) {
                $id     = date('Ymd', $i);
                $tbname = TUserTrapped::tableName($id);
                if (!$tbname) {
                    continue;
                }
                $sql       = $sql_pre . $tbname . " where userid>0 " . $sql_ext;
                $rd        = TUserTrapped::getDb()->createCommand($sql)->queryOne();
                $data[$id] = $rd;
            }
            count($data) > 0 && $fileCache->set($key, $data, 6 * 60 * 60);
        }

        $beginDate = date("Ymd", $begin_time);
        $endDate   = date('Ymd', $end_time - 24 * 60 * 60);
        $result    = Yii::$app->mailer->compose('loginstatis', ['data' => $data, 'begindate' => $beginDate, 'enddate' => $endDate])//'text/html', ['contactForm' => $param]
                ->setTo(["546427000@qq.com", "fbx1340@dingtalk.com", "oscar@lendx.vip"])
                ->setSubject("MinerAward日活留存" . ($fresh ? "[新用户]" : ""))
                ->send();
    }

    /**
     * m全体用户活跃留存数据
     */
    public function actionLoginLuckyStatis($date = false, $fresh = false) {
        date_default_timezone_set('Asia/Shanghai');
        $time       = $date ? strtotime($date) : time();
        $begin_time = $time - 31 * 24 * 60 * 60;
        $end_time   = $time;
        //查询本页显示的数据
        $key        = "USER_TRAPPED_DATA" . "_{$begin_time}_{$end_time}_fresh_{$fresh}";
        $fileCache  = Yii::$app->get("cache");
        $data       = (YII_ENV_DEV) ? FALSE : $fileCache->get($key);
        if (!$data) {
            $data    = [];
            $sql_pre = "select count(*) usercount,"
                    . "sum(day1) day1num,sum(day2) day2num,sum(day3) day3num,sum(day4) day4num,sum(day5) day5num,sum(day6) day6num,sum(day7) day7num,sum(day8) day8num,sum(day9) day9num,"
                    . "sum(day10) day10num,sum(day11) day11num,sum(day12) day12num,sum(day13) day13num,sum(day14) day14num,sum(day15) day15num,sum(day16) day16num,sum(day17) day17num,sum(day18) day18num,sum(day19) day19num,"
                    . "sum(day20) day20num,sum(day21) day21num,sum(day22) day22num,sum(day23) day23num,sum(day24) day24num,sum(day25) day25num,sum(day26) day26num,sum(day27) day27num,sum(day28) day28num,sum(day29) day29num,"
                    . "sum(day30) day30num,sum(day31) day31num from ";
            $sql_ext = '';
            if ($fresh > 0) {
                $sql_ext .= " and fresh=1 ";
            }
            for ($i = $begin_time; $i <= $end_time; $i = $i + 24 * 60 * 60) {
                $id     = date('Ymd', $i);
                $tbname = \app\modules\lucky\models\TUserTrapped::tableName($id);
                if (!$tbname) {
                    continue;
                }
                $sql       = $sql_pre . $tbname . " where userid>0 " . $sql_ext;
                $rd        = \app\modules\lucky\models\TUserTrapped::getDb()->createCommand($sql)->queryOne();
                $data[$id] = $rd;
            }
            count($data) > 0 && $fileCache->set($key, $data, 6 * 60 * 60);
        }

        $beginDate = date("Ymd", $begin_time);
        $endDate   = date('Ymd', $end_time - 24 * 60 * 60);
        $result    = Yii::$app->mailer->compose('loginstatis', ['data' => $data, 'begindate' => $beginDate, 'enddate' => $endDate])//'text/html', ['contactForm' => $param]
                ->setTo(["546427000@qq.com", "fbx1340@dingtalk.com", "oscar@lendx.vip"])
                ->setSubject("Lucky日活留存" . ($fresh ? "[新用户]" : ""))
                ->send();
    }

}
