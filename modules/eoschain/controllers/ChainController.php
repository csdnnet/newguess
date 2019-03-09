<?php

namespace app\modules\eoschain\controllers;

use Yii;

class ChainController extends \app\modules\eoschain\components\CMyController {

    public function actionGet_info() {
        $eos  = new \app\models\EOSBlockService();
        $data = $eos->getLatestBlockInfo();
        return json_encode($data);
    }

}
