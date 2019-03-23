<?php

/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\luckyminer\controllers;

use app\models\CUtil;
use Yii;
use app\modules\luckyminer\components\CMyController;
use app\modules\luckyminer\models\TGuessJewel;
use app\modules\luckyminer\models\GXCApi;
use app\modules\luckyminer\models\voucher\VoucherList;
use app\modules\luckyminer\components\CFrequency;
use app\modules\luckyminer\models\TGuessJewelRound;
use app\modules\luckyminer\models\TGameUser;
use app\modules\luckyminer\models\CrystalAsset;

class VoucherController extends SiteController {

    public function afterAction($action, $result) {
        return parent::afterAction($action, $result);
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

        $server    = new CFrequency();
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

    public function actionClick() {
        $start  = microtime(true);
        $time   = time();
        $ret    = $this->authCheck(self::GAME_NAME);
        $id     = intval($this->getRequestParam('default', 'clickid', 0));
        $crypto = CUtil::getRequestParam('default', 'crypto', 0);
        if (($ret['r'] == 0 || $ret['r'] == -100 ) && in_array($id, array(1, 2, 3, 4))) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));
            $vcode   = strval($this->getRequestParam('default', 'v_code', 0));

            $userid = $this->get_user_id();

            $voucher = VoucherList::getVoucherByCode($vcode, $crypto);
            $money   = $voucher['amount'];
            try {
                $sql        = "select status,start_block,expire_block_no,cost from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $guessJewel = $command->queryOne();

                $bldid = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance();
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND userid={$userid} and crypto='{$crypto}'";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $comresult = $command->queryOne();
                    $money     = floor($money * 1000) / 1000;
                    $cost      = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
                        $v = VoucherList::updateVCodeForUse($userid, $vcode);
                        if (!$v) {
                            return $ret = [
                                'r'  => -1,
                                'rd' => '代金券无效或已经使用'
                            ];
                        }
                        $comresult["box{$id}"] = floatval($comresult["box{$id}"]) + $money;
                        $sql                   = "update " . TGuessJewel::getTableName() . " set box{$id}=box{$id}+{$money}  where roundid={$roundid} AND turnid={$turnid} AND userid={$userid} and crypto='{$crypto}'";
                        $command               = TGuessJewel::getDb()->createCommand($sql);
                        $result                = $command->execute();
                        if ($result) {
                            $ret = [
                                'r'       => 0,
                                'rd'      => 'ok',
                                'roundid' => $roundid,
                                'turnid'  => $turnid,
                                'crypto'  => $crypto,
                                'myturn'  => [
                                    '1' => floatval($comresult['box1']),
                                    '2' => floatval($comresult['box2']),
                                    '3' => floatval($comresult['box3']),
                                    '4' => floatval($comresult['box4'])
                                ]
                            ];
                        } else {
                            $ret = ['r' => 99, 'rd' => '网络异常1，请稍候再试'];
                        }
                    } elseif (!$comresult) {
                        $v = VoucherList::updateVCodeForUse($userid, $crypto, $vcode);
                        if (!$v) {
                            return $ret = [
                                'r'  => -1,
                                'rd' => '代金券无效或已经使用'
                            ];
                        }
                        list($box[1], $box[2], $box[3], $box[4]) = [0, 0, 0, 0];
                        $box[$id]  = $money;
                        $status    = TGuessJewel::STATUS_GUESSING;
                        $time      = time();
                        $sql       = "insert into  " . TGuessJewel::getTableName()
                                . "(roundid, turnid, userid,crypto, box1, box2, box3, box4, status, ctime)
                                         value(:roundid, :turnid, :userid,:crypto, :box1, :box2, :box3, :box4, :status, :ctime)
                                         ON DUPLICATE KEY UPDATE  box{$id}=box{$id}+{$money}";
                        $command   = TGuessJewel::getDb()->createCommand($sql);
                        $command->bindParam(':roundid', $roundid);
                        $command->bindParam(':turnid', $turnid);
                        $command->bindParam(':userid', $userid);
                        $command->bindParam(':crypto', $crypto);
                        $command->bindParam(':box1', $box[1]);
                        $command->bindParam(':box2', $box[2]);
                        $command->bindParam(':box3', $box[3]);
                        $command->bindParam(':box4', $box[4]);
                        $command->bindParam(':status', $status);
                        $command->bindParam(':ctime', $time);
                        $comresult = $command->execute();
                        if ($comresult) {
                            $status  = TGuessJewel::STATUS_GUESSING;
                            $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND userid={$userid} and crypto='{$crypto}";
                            $command = TGuessJewel::getDb()->createCommand($sql);
                            $result  = $command->queryOne();
                            $ret     = [
                                'r'       => 0,
                                'rd'      => 'ok',
                                'roundid' => $roundid,
                                'turnid'  => $turnid,
                                'crypto'  => $crypto,
                                'myturn'  => [
                                    '1' => (floatval($result['box1'])),
                                    '2' => (floatval($result['box2'])),
                                    '3' => (floatval($result['box3'])),
                                    '4' => (floatval($result['box4'])),
                            ]];
                        } else {
                            $ret = ['r' => 99, 'rd' => '网络异常2，请稍候再试'];
                        }
                    } else {
                        if ($comresult && $comresult['status'] !== $status) {
                            switch (intval($comresult['status'])) {
                                case TGuessJewelRound::STATUS_GUESSING: {
                                        $ret = ['r' => 1, 'rd' => '游戏已经结束'];
                                        break;
                                    }
                                case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING: {
                                        $ret = ['r' => 2, 'rd' => '正在开矿，停止购买'];
                                        break;
                                    }
                                case TGuessJewelRound::STATUS_GAME_SETTLEMENTED:
                                case TGuessJewelRound::STATUS_GAME_STATISED:
                                case TGuessJewelRound::STATUS_GAME_OVER: {
                                        $ret = ['r' => 3, 'rd' => '本局已经结束'];
                                        break;
                                    }
                                default:
                                    $ret = ['r' => 99, 'rd' => '网络异常3，请稍候再试'];
                            }
                        }
                    }


                    if ($ret['r'] === 0) {
                        $ret['turn'] = $this->getTurn($roundid, $turnid, $crypto, false); //turn
                        $asset       = $crystalAsset->getAssertByUserid($userid, $crypto);
                        if ($asset && $asset['r'] == 0) {
                            $ret['crypto'] = floor(floatval($asset['crypto']) * 1000) / 1000;
                        } else {
                            $ret['crypto'] = 0;
                        }
                    }
                } else {
                    if ($guessJewel) {
                        switch (intval($guessJewel['status'])) {
                            case TGuessJewelRound::STATUS_GUESSING: {
                                    $ret = array('r' => 1, 'rd' => '本局已经结束');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING: {
                                    $ret = array('r' => 2, 'rd' => '正在开矿，停止购买');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            case TGuessJewelRound::STATUS_GAME_SETTLEMENTED:
                            case TGuessJewelRound::STATUS_GAME_STATISED:
                            case TGuessJewelRound::STATUS_GAME_OVER: {
                                    $ret = array('r' => 3, 'rd' => '本局已经结束');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            default:
                                $ret = array('r' => 99, 'rd' => '网络异常4，请稍候再试');                // 'expire' => $jewel->expire, //超时时间校对
                        }
                    } else {
                        $ret = array('r' => -99, 'rd' => '本轮未开始');                // 'expire' => $jewel->expire, //超时时间校对
                    }
                }

                if ($guessJewel && isset($guessJewel['status'])) {
                    $ret['status'] = intval($guessJewel['status']);
                }
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常5，请稍候再试');
            }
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
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }
            $crypto = CUtil::getRequestParam('default', 'crypto', 0);
            $r      = VoucherList::isWorking();
            if (!$r) {
                return ['r' => -1, 'rd' => '活动未开始'];
            }
            $has = VoucherList::getVoucherByUserId($user_id, $crypto);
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
            $crypto  = CUtil::getRequestParam('default', 'crypto', 0);
            $list    = VoucherList::getListByUserId($user_id, $crypto);
            $can_use = 0; //VoucherList::dateUsed($user_id) ? 0 : 1;
            $time    = time();
            $sql     = "select * from " . TGuessJewel::tableName() . " where userid={$user_id} and crypto='{$crypto}' and status=0 and expire>" . $time;
            $history = TGuessJewel::getDb()->createCommand($sql)->queryOne();
            if (!$history || count($history) < 1) {
                $can_use = 0;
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
            $crypto = CUtil::getRequestParam('default', 'crypto', 0);
            $result = VoucherList::getVoucher($user_id, $crypto);
            $has    = VoucherList::getVoucherByUserId($user_id, $crypto);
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
