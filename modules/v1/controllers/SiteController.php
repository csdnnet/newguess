<?php

namespace app\modules\v1\controllers;

use Yii;
use app\modules\v1\models\CrystalAsset;

class SiteController extends \app\modules\v1\components\CMyController {

    public function afterAction($action, $result) {
        if (is_array($result) && isset($result['r']) && isset($result['rd'])) {
            if (count($result) == 3 && isset($result['data'])) {
                $r = json_encode($result);
            } else {
                $r         = [];
                $r['r']    = $result['r'];
                $r['rd']   = $result['rd'];
                unset($result['r']);
                unset($result['rd']);
                $r['data'] = $result;
                $r         = json_encode($r);
            }
        } else {
            $r = $result;
        }

        return parent::afterAction($action, $r);
    }

}
