<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\mineraward\models\CrystalAsset;

/**
 * Site controller
 */
class TestController extends Controller {

    public function actionTest() {
        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "test", "test");
    }

    public function actionTest1() {
        $time= time();
        for ($i = 65957; $i < 70000; $i++) {
            echo "{$i}\n";
            $sql="insert into t_game_guess_jewel(roundid,turnid,userid,box1,box2,box3,box4,status,ctime,expire)value(24,87,{$i},60,30,20,10,0,{$time},60);";
            \app\modules\mineraward\models\TGuessJewel::getDb()->createCommand($sql)->execute();
        }
    }

}
