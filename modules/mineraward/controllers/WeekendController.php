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
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\GXCApi;
use app\modules\mineraward\models\voucher\VoucherList;
use app\modules\mineraward\components\CFrequency;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameUser;
use app\modules\mineraward\models\CrystalAsset;

class WeekendController extends \app\modules\mineraward\controllers\SiteController {

    public function afterAction($action, $result) {
        return parent::afterAction($action, $result);
    }

    public function actionIndex() {
        $this->layout = false;
        return $this->render('index', ['agent' => $agent, 'code' => $code]);
    }

    public function action() {
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        $id    = intval($this->getRequestParam('default', 'clickid', 0));
        if (($ret['r'] == 0 || $ret['r'] == -100 ) && in_array($id, array(1, 2, 3, 4))) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));
            $vcode   = strval($this->getRequestParam('default', 'v_code', 0));

        }
        if ((microtime(TRUE) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
        }
        return $ret;
    }

    /**
     * 活动状态
     * @return int
     */
    public function actionWorking() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $user_id   = $this->get_user_id();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                return ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            }
            $r = VoucherList::isWorking();
            if (!$r) {
                return ['r' => -1, 'rd' => '活动未开始'];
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
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_VOUCHER_CALL, $user_id);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }
            $list    = VoucherList::getListByUserId($user_id);
            $can_use = VoucherList::dateUsed($user_id) ? 0 : 1;
            if (!$can_use) {
                $time    = time();
                $sql     = "select * from " . TGuessJewel::tableName() . " where userid={$user_id} and status=0 and expire>" . $time;
                $history = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                if ($history && count($history) > 0) {
                    $can_use = 1;
                }
            }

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
            $server    = new CFrequency();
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
