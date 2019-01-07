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
use app\modules\mineraward\models\TGameUser;

/**
 * Site controller
 */
class TestController extends Controller {

    public function actionTest() {
        \app\modules\mineraward\models\TSendmail::sendWarningMailNow(["546427000@qq.com"], "test", "test");
    }

}
