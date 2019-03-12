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

    public $layout = false;

    /**
     * @inheritdoc
     */
    public function actions() {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex() {
        $lang = Yii::$app->language; //$this->getRequestParam('get', 'lang', 'zh-CN');
        return $this->render('index', ['lang' => $lang]);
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
