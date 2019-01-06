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

    public function actionUserTrapped($date) {
        $TUserTrapped = new TUserTrapped();
        return $TUserTrapped->collectData($date);
    }

}
