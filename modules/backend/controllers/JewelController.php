<?php

namespace app\modules\mineraward\controllers;

use Yii;
use app\modules\mineraward\models\TGameConfig;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameGuessJewelTotal;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\TGuessJewelDot;
use app\modules\mineraward\models\TGuessJewelRoundTotal;
use app\components\CFrequency;
use app\modules\mineraward\models\CrystalAsset;
use app\models\CUtil;
use app\modules\mineraward\models\TGameJewelFollow;
use app\modules\mineraward\models\TUser;
use app\modules\mineraward\models\GXCApi;
use app\modules\mineraward\models\TGameUser;

class JewelController extends \app\components\CMyController {

    const GAME_NAME = TGuessJewel::GAME_NAME;

    // 宝石猜猜秘银
    public function actionGemquiz() {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        $shared       = $this->getRequestParam('get', 'shared', null);
        $ret          = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 403) {
            if ($shared) {
                Yii::$app->response->cookies->add(new \yii\web\Cookie([
                    'name'     => "shared",
                    'value'    => $shared,
                    'path'     => '/',
                    'domain'   => Yii::$app->params['root_domain'],
                    'expire'   => time() + 3600 * 24 * 7,
                    'httpOnly' => FALSE,
                    'secure'   => YII_ENV == "prod" ? true : false
                ]));
            }
            return $this->redirect(GXCApi::getAuthUrl());
        }
        $user_id = $this->get_user_id();

        $server    = new \app\components\CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if ($shared)
            $_COOKIE["shared"] = $shared;
        $code              = TGameUser::getSharedCodeByUserid($user_id);
        return $this->render('gemquiz', ['agent' => $agent, 'code' => $code]);
    }

}
