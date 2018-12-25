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
        $r = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS)->harvest(100000, 1, "GXC", floatval(100));
        var_dump($r);
    }

}
