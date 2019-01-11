<?php

/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\mineraward\controllers;

use app\models\CUtil;
use Yii;
use app\components\CMyController;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\GXCApi;
use app\modules\mineraward\models\voucher\VoucherList;
use app\components\CFrequency;

class VoucherController extends CMyController {

    const GAME_NAME = TGuessJewel::GAME_NAME;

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

    public function actionIndex() {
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
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if ($shared)
            $_COOKIE["shared"] = $shared;
        $code              = TGameUser::getSharedCodeByUserid($user_id);
        return $this->render('index', ['agent' => $agent, 'code' => $code]);
    }

    /**
     * 活动状态
     * @return int
     */
    public function actionWorking() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $user_id   = $this->get_user_id();
            $server    = new \app\components\CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }
            $r = VoucherList::isWorking();
            if (!$r) {
                $ret = ['r' => -1, 'rd' => '活动未开始'];
            }
            $has = VoucherList::getVoucherByUserId($user_id);
            if (!$has) {
                return ['r' => 0, 'rd' => 'OK'];
            }
            return ['r' => -2, 'rd' => '您已经领取过代金券'];
        }
        return $ret;
    }

    /**
     * 我的代金券列表
     * @return string
     */
    public function actionList() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $user_id   = $this->get_user_id();
            $server    = new \app\components\CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }
            $list = VoucherList::getListByUserId($user_id);
            return ['r' => 0, 'rd' => 'OK', 'list' => $list, 'can_use' => $can_use];
        }
        return $ret;
    }

    /**
     * 领取代金券
     * @return string
     */
    public function actionGet() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $user_id   = $this->get_user_id();
            $server    = new \app\components\CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }
            $result = VoucherList::getVoucher($user_id);
            $has    = VoucherList::getVoucherByUserId($user_id);
            if ($result) {
                return ['r' => 0, 'rd' => 'OK', 'voucher' => $has];
            } else {
                if ($has) {
                    $ret = ['r' => -1, 'rd' => '您已经领取过'];
                } else {
                    $ret = ['r' => -1, 'rd' => '没有存货了'];
                }
            }
        }
        return $ret;
    }

}
