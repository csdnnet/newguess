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
use app\modules\luckygxcminer\models\TGuessJewelRound;
use app\modules\luckygxcminer\models\TGameConfig;
use app\modules\luckygxcminer\models\TGameConfig;

/**
 * Site controller
 */
class TestController extends Controller {

    public function actionTest() {
        $start = microtime(true);
        $r     = \app\modules\luckygxcminer\models\CrystalAsset::getInstance()->getBetPage('1.2.1120183', 0, 100);
        echo "cost:" . (microtime(true) - $start);
    }

}
