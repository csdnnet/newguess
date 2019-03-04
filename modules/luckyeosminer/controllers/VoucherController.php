<?php

/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\luckyeosminer\controllers;

use app\models\CUtil;
use Yii;
use app\modules\luckyeosminer\components\CMyController;
use app\modules\luckyeosminer\models\TGuessJewel;
use app\modules\luckyeosminer\models\GXCApi;
use app\modules\luckyeosminer\models\voucher\VoucherList;
use app\modules\luckyeosminer\components\CFrequency;
use app\modules\luckyeosminer\models\TGuessJewelRound;
use app\modules\luckyeosminer\models\TGameUser;
use app\modules\luckyeosminer\models\CrystalAsset;

class VoucherController extends SiteController {

    public function actionIndex() {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        $shared       = $this->getRequestParam('get', 'shared', null);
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
        $account = $this->get_account();

        $server    = new CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $account);
        if (!$frequency) {
            return $this->returnJson(4403, "访问过于频繁，请稍后再试");
        }

        if ($shared)
            $_COOKIE["shared"] = $shared;
        $code              = TGameUser::getSharedCodeByAccount($account);
        return $this->render('index', ['agent' => $agent, 'code' => $code]);
    }

    /**
     * 活动状态
     * @return int
     */
    public function actionWorking() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $accpunt   = $this->get_account();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $accpunt);
            if (!$frequency) {
                return $this->returnJson(4403, "访问过于频繁，请稍后再试");
            }
            $r = VoucherList::isWorking();
            if (!$r) {
                $ret = ['r' => -1, 'rd' => '活动未开始'];
            } else {
                $has = VoucherList::getVoucherByUserId($accpunt);
                if (!$has) {
                    $ret = ['r' => 0, 'rd' => 'OK'];
                } else {
                    $ret = ['r' => -2, 'rd' => '您已经领取过代金券'];
                }
            }
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 我的代金券列表
     * @return string
     */
    public function actionList() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $account   = $this->get_account();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $account);
            if (!$frequency) {
                return $this->returnJson(4403, "访问过于频繁，请稍后再试");
            }
            $list    = VoucherList::getListByAccount($account);
            $can_use = VoucherList::dateUsed($account) ? 0 : 1;
            $sql     = "select * from " . TGuessJewel::tableName() . " where account={$account}";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $command->bindParam(":account", $account);
            $history = $command->queryOne();
            if (!$history || count($history) < 1) {
                $can_use = 0;
            }
            $ret = ['r' => 0, 'rd' => 'OK', 'list' => $list, 'can_use' => $can_use];
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 领取代金券
     * @return string
     */
    public function actionGet() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $account   = $this->get_account();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $account);
            if (!$frequency) {
                return $this->returnJson(4403, "访问过于频繁，请稍后再试");
            }
            $result = VoucherList::getVoucher($account);
            $has    = VoucherList::getVoucherByAccount($account);
            if ($result) {
                $ret = ['r' => 0, 'rd' => 'OK', 'voucher' => $has];
            } else {
                if ($has) {
                    $ret = ['r' => -1, 'rd' => '您已经领取过'];
                } else {
                    $ret = ['r' => -1, 'rd' => '没有存货了'];
                }
            }
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

}
