<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\CUtil;

class SiteController extends \app\components\CMyController {

    public $layout    = false;
    public $auth_code = 'fwagfwa4fg5132';

    /**
     * @inheritdoc
     */
    public function actions() {
        return [
            'error'   => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class'           => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex() {
        return $this->render('index');
    }

    /**
     * CRC16算法
     * @return type
     */
    public function actionCrc16() {
        $ip        = Yii::$app->request->userIP;
        $server    = new \app\components\CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_EXTINFO_CALL, $ip);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        $hash = strval($this->getRequestParam('default', 'hash', ""));
        $r    = CUtil::genCRC($hash);
        return ['r' => 0, 'rd' => "OK", 'data' => ['crc16' => $r]];
    }

}
