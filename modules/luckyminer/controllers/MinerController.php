<?php

namespace app\modules\luckyminer\controllers;

use Yii;
use app\models\CUtil;
use app\modules\luckyminer\components\CGameActiveRecord;
use app\modules\luckyminer\models\TGameConfig;
use app\modules\luckyminer\models\TGuessJewelRound;
use app\modules\luckyminer\models\TGameGuessJewelTotal;
use app\modules\luckyminer\models\TGuessJewel;
use app\modules\luckyminer\models\TGuessJewelRoundTotal;
use app\modules\luckyminer\components\CFrequency;
use app\modules\luckyminer\models\CrystalAsset;
use app\modules\luckyminer\models\TGameJewelFollow;
use app\modules\luckyminer\models\GXCApi;
use app\modules\luckyminer\models\TGameUser;
use app\components\CDevice;
use app\modules\luckyminer\models\TGuessJewelTopAward;
use app\modules\luckyminer\models\Notice;

class MinerController extends SiteController {

    const GAME_NAME      = TGuessJewelRound::GAME_NAME;
    const GAME_RANK_OPEN = true;

    public function afterAction($action, $result) {
        if (is_array($result) && isset($result['r']) && isset($result['rd'])) {
            $r         = [];
            $r['r']    = $result['r'];
            $r['rd']   = $result['rd'];
            unset($result['r']);
            unset($result['rd']);
            $r['data'] = $result;
            $r         = json_encode($r);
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

        $server    = new CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if ($shared)
            $_COOKIE["shared"] = $shared;
        $code              = TGameUser::getSharedCodeByUserid($user_id);
        if (CDevice::isMobile()) {
            return $this->render('gemquiz2', ["lang" => Yii::$app->language, 'agent' => $agent, 'code' => $code, 'userid' => $user_id, 'openrank' => self::GAME_RANK_OPEN]);
        } else {
            return $this->render('pcindex', ["lang" => Yii::$app->language, 'agent' => $agent, 'code' => $code, 'userid' => $user_id, 'openrank' => self::GAME_RANK_OPEN]);
        }
    }

    //个人中心
    public function actionUsercenter() {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        $ret          = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 403) {
            return $this->redirect(GXCApi::getAuthUrl());
        }

        $user_id   = $this->get_user_id();
        $server    = new CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        return $this->render('usercenter', ["lang" => Yii::$app->language, 'agent' => $agent]);
    }

    //代金券展示页
    public function actionCoupon() {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        $ret          = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 403) {
            return $this->redirect(GXCApi::getAuthUrl());
        }

        $user_id   = $this->get_user_id();
        $server    = new CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        return $this->render('coupon', ["lang" => Yii::$app->language, 'agent' => $agent, 'userid' => $user_id]);
    }

    public function actionClick() {
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        $id    = intval($this->getRequestParam('default', 'clickid', 0));
        if (($ret['r'] == 0 || $ret['r'] == -100 ) && in_array($id, array(1, 2, 3, 4))) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));
            $crypto  = floatval($this->getRequestParam('default', 'crypto', 0));
            $money   = floatval($this->getRequestParam('default', 'amount', 0));
            $minBet  = TGuessJewelRound::MIN_BET;
            $maxBet  = TGuessJewelRound::MAX_BET;

            $userid = $this->get_user_id();
            if ($money < $minBet) {
                return $ret = [
                    'r'  => -1,
                    'rd' => '投入最低为' . $minBet
                ];
            }
            if ($money > $maxBet) {
                return $ret = [
                    'r'  => -1,
                    'rd' => '最高投入为' . $maxBet
                ];
            }
            try {
                $guessJewel = TGuessJewelRound::getRound($roundid, $turnid); // $command->queryOne();

                $bldid = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance();
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND userid=:userid AND crypto=:crypto";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $command->bindParam(":roundid", $roundid);
                    $command->bindParam(":turnid", $turnid);
                    $command->bindParam(":userid", $userid);
                    $command->bindParam(":crypto", $crypto);
                    $comresult = $command->queryOne();
                    $money     = floor($money * 1000) / 1000;
                    $cost      = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
                        if (floatval($comresult["box{$id}"]) + $money > $maxBet) {
                            return $ret = [
                                'r'  => -1,
                                'rd' => '单局每个矿石最高投入为' . $maxBet
                            ];
                        }
                    }

                    $consumeresult = $crystalAsset->harvest($userid, $crypto, CrystalAsset::HAVEST_TYPE_PUT, $money);
                    if ($consumeresult['r'] == 0) {
                        TGameJewelFollow::saveFollow($roundid, $turnid, $userid, $crypto, $cost, TGameJewelFollow::TYPE_BET, isset($consumeresult['orderid']) ? $consumeresult['orderid'] : '');
                        if (!!$comresult && $comresult['status'] == $status) {
                            $comresult["box{$id}"] = floatval($comresult["box{$id}"]) + $money;
                            $sql                   = "update " . TGuessJewel::getTableName() . " set box{$id}=box{$id}+{$money}  where roundid={$roundid} AND turnid={$turnid} AND userid={$userid}";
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
                                $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=turnid AND userid=userid AND crypto=:crypto";
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(":roundid", $roundid);
                                $command->bindParam(":turnid", $turnid);
                                $command->bindParam(":userid", $userid);
                                $command->bindParam(":crypto", $crypto);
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
                                    ]
                                ];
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
                                            $ret = ['r' => 2, 'rd' => '正在开矿，停止投入'];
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
                    } else {
                        switch ($consumeresult['r']) {
                            case 104:
                                return array('r' => -2, 'rd' => "余额不足");
                            case 105:
                                return array('r' => -3, 'rd' => "提现异常，请联系客服");
                            case 106:
                                return array('r' => -4, 'rd' => "资产更新异常，请联系客服");
                        }
                        $ret = array('r' => -5, 'rd' => '操作失败:' . $consumeresult['rd']);
                    }

                    if ($ret['r'] === 0) {
                        $ret['turn'] = TGuessJewel::getTurn($roundid, $turnid, false); //turn
                        $asset       = $crystalAsset->getAssertByUserid($userid, $crypto);
                        if ($asset && $asset['r'] == 0) {
                            $ret['amount'] = floor(floatval($asset['amount']) * 1000) / 1000;
                        } else {
                            $ret['amount'] = 0;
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
                        $ret = array('r' => -99, 'rd' => '本局未开始');                // 'expire' => $jewel->expire, //超时时间校对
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

    public function actionClicks() {
        $start  = microtime(true);
        $time   = time();
        $ret    = $this->authCheck(self::GAME_NAME);
        $crypto = floatval($this->getRequestParam('default', 'crypto', 0));
        $id1    = floatval($this->getRequestParam('default', 'click1', 0));
        $id2    = floatval($this->getRequestParam('default', 'click2', 0));
        $id3    = floatval($this->getRequestParam('default', 'click3', 0));
        $id4    = floatval($this->getRequestParam('default', 'click4', 0));
        $minBet = TGuessJewelRound::MIN_BET;
        $maxBet = TGuessJewelRound::MAX_BET;

        if ($id1 < $minBet || $id2 < $minBet || $id3 < $minBet || $id4 < $minBet) {
            return $ret = [
                'r'  => -1,
                'rd' => '投入最低为' . $minBet
            ];
        }
        if (($id1 > $maxBet ) || ($id2 > $maxBet ) || ($id3 > $maxBet ) || ($id4 > $maxBet )) {
            return $ret = [
                'r'  => -1,
                'rd' => '最高投入为' . $maxBet
            ];
        }

        if ($ret['r'] == 0) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));

            try {
                $userid     = $this->get_user_id();
                $sql        = "select status,start_block,expire_block_no from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $guessJewel = $command->queryOne();

                $bldid = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance();
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND userid=:userid and crypto=:crypto";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $command->bindParam(":roundid", $roundid);
                    $command->bindParam(":turnid", $turnid);
                    $command->bindParam(":userid", $userid);
                    $command->bindParam(":crypto", $crypto);
                    $comresult = $command->queryOne();

                    $id1 = floor(($id1) * 1000) / 1000;
                    $id2 = floor(($id2) * 1000) / 1000;
                    $id3 = floor(($id3) * 1000) / 1000;
                    $id4 = floor(($id4) * 1000) / 1000;

                    $money = floor(($id1 + $id2 + $id3 + $id4) * 1000) / 1000;
                    $cost  = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
                        if ((floatval($comresult["box1"]) + $id1 > $maxBet) || (floatval($comresult["box2"]) + $id2 > $maxBet) || (floatval($comresult["box3"]) + $id3 > $maxBet) || floatval($comresult["box4"]) + $id4 > $maxBet) {
                            return $ret = [
                                'r'  => -1,
                                'rd' => '单局每个矿石最高投入为' . $maxBet
                            ];
                        }
                    }

                    $consumeresult = $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_PUT, $money);
                    if ($consumeresult['r'] == 0) {
                        TGameJewelFollow::saveFollow($roundid, $turnid, $userid, $crypto, $cost, TGameJewelFollow::TYPE_BET, isset($consumeresult['orderid']) ? $consumeresult['orderid'] : '');
                        if (!!$comresult) {
                            $comresult["box1"] = floatval($comresult["box1"]) + $id1;
                            $comresult["box2"] = floatval($comresult["box2"]) + $id2;
                            $comresult["box3"] = floatval($comresult["box3"]) + $id3;
                            $comresult["box4"] = floatval($comresult["box4"]) + $id4;
                            $sql               = "update " . TGuessJewel::getTableName() . " set box1=box1+{$id1},box2=box2+{$id2},box3=box3+{$id3},box4=box4+{$id4}  where roundid=:roundid AND turnid=:turnid AND userid=:userid and crypto=:crypto";
                            $command           = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(":roundid", $roundid);
                            $command->bindParam(":turnid", $turnid);
                            $command->bindParam(":userid", $userid);
                            $command->bindParam(":crypto", $crypto);
                            $result            = $command->execute();
                            if ($result) {
                                $ret = [
                                    'r'       => 0,
                                    'rd'      => 'ok',
                                    'roundid' => $roundid,
                                    'turnid'  => $turnid,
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
                            list($box[1], $box[2], $box[3], $box[4]) = [$id1, $id2, $id3, $id4];
                            $status    = TGuessJewel::STATUS_GUESSING;
                            $time      = time();
                            $sql       = "insert into  " . TGuessJewel::getTableName()
                                    . "(roundid, turnid, userid,crypto, box1, box2, box3, box4, status, ctime)
                                         value(:roundid, :turnid, :userid,:crypto, :box1, :box2, :box3, :box4, :status, :ctime)
                                         ON DUPLICATE KEY UPDATE  box1=box1+{$id1},box2=box2+{$id2},box3=box3+{$id3},box4=box4+{$id4}";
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
                                $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND userid=:userid and crypto=:crypto";
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(':roundid', $roundid);
                                $command->bindParam(':turnid', $turnid);
                                $command->bindParam(':userid', $userid);
                                $command->bindParam(':crypto', $crypto);
                                $result  = $command->queryOne();
                                $ret     = [
                                    'r'       => 0,
                                    'rd'      => 'ok',
                                    'roundid' => $roundid,
                                    'turnid'  => $turnid,
                                    'myturn'  => [
                                        '1' => (floatval($result['box1'])),
                                        '2' => (floatval($result['box2'])),
                                        '3' => (floatval($result['box3'])),
                                        '4' => (floatval($result['box4'])),
                                    ]
                                ];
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
                    } else {
                        switch ($consumeresult['r']) {
                            case 104:
                                return array('r' => -2, 'rd' => "余额不足");
                            case 105:
                                return array('r' => -3, 'rd' => "提现异常，请联系客服");
                            case 106:
                                return array('r' => -4, 'rd' => "资产更新异常，请联系客服");
                        }
                        $ret = array('r' => -5, 'rd' => '操作失败:' . $consumeresult['rd']);
                    }

                    if ($ret['r'] === 0) {
                        $ret['turn'] = TGuessJewel::getTurn($roundid, $turnid, false); //turn
                        $asset       = $crystalAsset->getAssertByUserid($userid);
                        if ($asset && $asset['r'] == 0) {
                            $ret['amount'] = floor(floatval($asset['amount']) * 1000) / 1000;
                        } else {
                            $ret['amount'] = 0;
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

    public function getRoundList($rid, $status) {
        $filecache = Yii::$app->redisCache;
        $key       = __METHOD__ . "_" . $rid;
        $result    = $filecache->get($key);
        if (!$result || $result['status'] != $status) {
            $resultlist  = '';
            $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid=:roundid";
            $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $rid);
            $resultarray = $command->queryOne();
            if ($resultarray && count($resultarray)) {
                $resultlist = strval($resultarray['resultlist']);
                $l          = strlen($resultlist);
                if ($l < 30) {
                    $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid=" . ($rid - 1);
                    $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
                    $resultarray = $command->queryOne();
                    if ($resultarray && count($resultarray)) {
                        $resultlist = strval($resultarray['resultlist']) . $resultlist;
                        $resultlist = substr($resultlist, -30);
                    }
                }
            } else {
                $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid={$rid} AND status>" . TGuessJewelRound::STATUS_GAME_SETTLEMENTED . " order by turnid desc limit 50";
                $command     = TGuessJewelRound::getDb()->createCommand($sql);
                $resultarray = $command->queryAll();
                if ($resultarray && count($resultarray)) {
                    foreach ($resultarray as $i => $item) {
                        $resultlist = $item['resultboxid'] . $resultlist;
                    }
                }
                $l = strlen($resultlist);
                if ($l < 30) {
                    $limit       = 30 - $l;
                    $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid=" . ($rid - 1) . " AND status>" . TGuessJewelRound::STATUS_GAME_SETTLEMENTED . " order by turnid desc limit " . $limit;
                    $command     = TGuessJewelRound::getDb()->createCommand($sql);
                    $resultarray = $command->queryAll();
                    $resultlist2 = '';
                    if ($resultarray && count($resultarray)) {
                        foreach ($resultarray as $i => $item) {
                            $resultlist2 = $item['resultboxid'] . $resultlist2;
                        }
                    }
                    $resultlist = $resultlist2 . $resultlist;
                    $resultlist = substr($resultlist, -30);
                }
            }
            $result['list']   = $resultlist;
            $result['status'] = $status;
            $filecache->set($key, $result, 120);
        }
        return $result['list'];
    }

    /**
     * 获取最新一局状态信息
     * @throws CHttpException
     */
    public function actionInfo() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $ret       = array();
            $userid    = $this->get_user_id();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL, $userid);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }
            try {

                $crypto    = floatval($this->getRequestParam('default', 'crypto', 0));
                $filecache = Yii::$app->redisCache;

                $date      = date("Y-m-d");
                $comresult = TGuessJewelRound::getLastRound();
                if ($comresult && isset($comresult['roundid'])) {
                    $status = intval($comresult['status']);
                    $tid    = $comresult['turnid'];
                    $rid    = $comresult['roundid'];

                    $guessjewelconfig = TGameConfig::getConfig();

                    if ($status == TGuessJewelRound::STATUS_GAME_OVER) {
                        if (!$guessjewelconfig || !$guessjewelconfig['status']) {
                            $ret['r']  = -2;
                            $ret['rd'] = "系统正在维护";
                        } else {
                            $ret['r']  = -2;
                            $ret['rd'] = "游戏暂时停止，请等待...";
                        }
                        return $ret;
                    } else {
                        $lastsult = $comresult;
                        if ($status < TGuessJewelRound::STATUS_GUESSING) {
                            $lastsult = TGuessJewelRound::getLastResultRound();
                        }
                        $status = intval($lastsult['status']);
                        $tid    = $lastsult['turnid'];
                        $rid    = $lastsult['roundid'];
                        $ret    = array(
                            'lastround' => $this->getRoundResultStatic(intval($rid) - 1, $crypto),
                            'thisround' => $this->getRoundResultStatic(intval($rid), $crypto),
                            'roundid'   => $rid,
                            'turnid'    => $tid,
                            'top'       => $this->getToplist($userid, $rid, $tid, $crypto, $status, 2),
                            'round'     => $this->getRoundList($rid, $status),
                            'status'    => $status,
                            'chess'     => intval($lastsult['resultboxid'])
                        );

                        $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where   roundid=:roundid AND turnid=:turnid AND userid=:userid and crypto=:crypto ";
                        $command  = TGuessJewel::getDb()->createCommand($sql);
                        $command->bindParam(':roundid', $rid);
                        $command->bindParam(':turnid', $tid);
                        $command->bindParam(':userid', $userid);
                        $command->bindParam(':crypto', $crypto);
                        $myresult = $command->queryOne();
//我的得奖
                        if ($status > TGuessJewelRound::STATUS_GAME_SETTLEMENTED || $status < TGuessJewelRound::STATUS_GUESSING) {
                            $roundid  = $lastsult['roundid'];
                            $turnid   = $lastsult['turnid'];
                            $sql      = "select box1,box2,box3,box4,status from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND userid=:userid and crypto=:crypto";
                            $command  = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(':roundid', $roundid);
                            $command->bindParam(':turnid', $turnid);
                            $command->bindParam(':userid', $userid);
                            $command->bindParam(':crypto', $crypto);
                            $myresult = $command->queryOne();

                            $myget     = ($myresult && $lastsult['resultboxid']) ?
                                    floatval($myresult["box{$lastsult['resultboxid']}"]) * $lastsult["resultmul"] : 0;
                            $ret['my'] = floor($myget * 1000) / 1000;

                            if ($myresult['status'] == TGuessJewel::STATUS_UNREAD_BY_USER) {
                                $sql     = "update  " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_GAME_OVER . " where roundid={$rid} AND turnid={$tid} AND userid={$userid} and crypto='{$crypto}' AND status=" . TGuessJewel::STATUS_UNREAD_BY_USER;
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->execute();
                            }
                        }
                        $myturn        = $myresult ?
                                [
                            '1' => floatval($myresult['box1']),
                            '2' => floatval($myresult['box2']),
                            '3' => floatval($myresult['box3']),
                            '4' => floatval($myresult['box4'])
                                ] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
                        $ret['myturn'] = $myturn;

                        $ret['block_info'] = [
                            'start_blockid'         => $lastsult['start_block'] ? intval($lastsult['start_block']) : 0,
                            'end_block'             => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no']) : 0,
                            'settlement_block'      => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM) : 0,
                            'settlement_block_info' => ($lastsult['settlement_block']),
                        ];
                        $ret['turn']       = TGuessJewel::getTurn($rid, $tid, true); //本轮所有人投入情况
                        $ret['pool']       = $guessjewelconfig ? $guessjewelconfig['income'] : 0;
                        $ret['r']          = 0;
                        $ret['rd']         = "OK";
                    }
                } else {
                    $ret['r']  = 99;
                    $ret['rd'] = "网络异常，请稍候再试";
                    CUtil::writeLog(__FUNCTION__, 0, "DB Error:" . json_encode($ret) . " \t No roundid or turnid data!", microtime(TRUE) - $start, 'error', __METHOD__);
                }
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        if ($ret['r'] != 0 || (microtime(TRUE) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(TRUE) - $start, 'warning', __METHOD__);
        }
        return $ret;
    }

    public function actionBlockId() {
        $bldid          = $this->getBlockId();
        $ret['r']       = 0;
        $ret['rd']      = "OK";
        $ret['blockid'] = $bldid;
        return $ret;
    }

    public function actionAmount() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL, $userid)) {
                $ret = array('r' => 403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $crypto = CUtil::getRequestParam('default', 'crypto', 0);
                $cache  = Yii::$app->redisCache;
                $asset  = $cache->get(__FUNCTION__ . $userid);
                if (!$asset) {
                    $asset = CrystalAsset::getInstance()->getAssertByUserid($userid, $crypto);
                    $cache->set(__FUNCTION__ . $userid, $asset, 1);
                }
                $ret = ($asset && $asset['r'] == 0) ? array(
                    'crypto' => $crypto,
                    'amount' => floor(floatval($asset['amount']) * 100) / 100, 'r'      => 0,
                    'rd'     => 'ok'
                        ) : array('amount' => 0, 'crypto' => $crypto, 'r' => -1, 'rd' => 'get failed！');
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        if ($ret['r'] != 0 || (microtime(true) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(true) - $start, 'warning', __METHOD__);
        }
        return $ret;
    }

    /**
     * 排行榜状态
     * @return string
     */
    public function actionAwardstatus() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 4403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $crypto     = CUtil::getRequestParam('default', 'crypto', 0);
                $filecache  = Yii::$app->redisCache;
                $awardmodel = TGuessJewelTopAward::model();
                $lastrecord = $filecache->get(self::GAME_NAME . 'lastrecord');
                if (!$lastrecord) {
                    $lastrecord = $awardmodel->getLastRecord();
                    $filecache->set(self::GAME_NAME . 'lastrecord', $lastrecord, 60);
                }

                $ret['r']  = 0;
                $ret['rd'] = "ok";
                $id        = date('Ymd');
                if (($awardmodel->awardWorking() || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT)) {
                    $bet = $awardmodel->getUserBet($userid, $crypto, $id);
                    $mye = intval($this->exchangeFunc(floatval($bet)));

                    $ret['my'] = intval($this->exchangeFunc($mye));
                    $left      = $awardmodel->awardLefttime();
                    $lefttime  = ($left && isset($left['working']) && $left['working'] == 1) ? intval($left['left']) : 0;
                    if ($lefttime < 0) {
                        $ret['left']   = (180 + $lefttime) > 0 ? (180 + $lefttime) : 0;
                        $ret['status'] = 2; //等待结算
                    } else {
                        $ret['left']   = $lefttime;
                        $ret['status'] = 1; //活动进行中
                    }
                } else {
                    $working       = $awardmodel->awardWorking();
                    $left          = $working ? 0 : $awardmodel->awardLefttime();
                    $ret['left']   = ($left && isset($left['left'])) ? intval($left['left']) : 0;
                    $ret['status'] = -1; //活动未开始
                }
                $ret['id'] = $id;
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    /**
     * 获取最新的排行榜列表
     * @return int
     */
    public function actionAwardlist() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 4403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $crypto     = CUtil::getRequestParam('default', 'crypto', 0);
                $filecache  = Yii::$app->redisCache;
                $awardmodel = TGuessJewelTopAward::model();
                $lastrecord = $filecache->get(self::GAME_NAME . 'lastrecord');
                if (!$lastrecord) {
                    $lastrecord = $awardmodel->getLastRecord();
                    $filecache->set(self::GAME_NAME . 'lastrecord', $lastrecord, 60);
                }

                $working = $awardmodel->awardWorking();
                $award   = FALSE;
                //活动进行中。。。
                if ($working || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT) {
                    $lastround = TGuessJewelRound::getLastResultRound();
                    $key       = self::GAME_NAME . 'awardlist' . $crypto;
                    $award     = $filecache->get($key);
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist(false);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $alllist = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
                            if ($alllist && isset($alllist[$crypto])) {
                                $list = $alllist[$crypto];
                                if ($list && is_array($list) && count($list)) {
                                    foreach ($list as $rank => $user) {
                                        if (!isset($user['luck']) || $user['luck'] == 0) {
                                            $top[] = array(
                                                'rank'     => $rank + 1,
                                                'nickname' => $user['nickname'],
                                                'userid'   => $user['userid'],
                                                'bet'      => floatval($this->exchangeFunc($user['bet'])),
                                                'will'     => floor($user['will'] * 1000) / 1000,
                                            );
                                        }
                                    }
                                }
                            }
                        }
                        $award['top']     = $top;
                        $award['id']      = date('Ymd');
                        $award['roundid'] = $lastround['roundid'];
                        $award['turnid']  = $lastround['turnid'];
                        $filecache->set($key, $award, 60);
                    }
                    $left     = $awardmodel->awardLefttime();
                    $lefttime = ($left && isset($left['working']) && $left['working'] == 1) ? intval($left['left']) : 0;
                    if ($lefttime < 0) {
                        $lefttime = (180 + $lefttime) > 0 ? (180 + $lefttime) : 0;
                        $status   = 2; //等待结算
                    } else {
                        $lefttime = $lefttime;
                        $status   = 1; //活动进行中
                    }
                } else {
                    $key   = self::GAME_NAME . 'lastawardlist' . $crypto;
                    $award = $filecache->get($key);
                    if (!$award || $lastrecord['id'] != $award['id'] || $lastrecord['status'] != $award['status']) {
                        $toplist = $awardmodel->getSettlementlist();
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $alllist = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
                            if ($alllist && isset($alllist[$crypto])) {
                                $list = $alllist[$crypto];
                                if ($list && is_array($list) && count($list)) {
                                    foreach ($list as $rank => $user) {
                                        $top[] = array(
                                            'rank'     => isset($user['rank']) ? $user['rank'] : 0,
                                            'nickname' => $user['nickname'],
                                            'userid'   => $user['userid'],
                                            'bet'      => intval($this->exchangeFunc($user['bet'])),
                                            'award'    => isset($user['award']) ? $user['award'] : 0
                                        );
                                    }
                                }
                            }
                        }
                        $award['id']     = $toplist['id'];
                        $award['top']    = $top;
                        $award['status'] = $lastrecord['status'];
                        $filecache->set($key, $award, 60);
                    }
                    $left     = $working ? 0 : $awardmodel->awardLefttime();
                    $lefttime = ($left && isset($left['left'])) ? intval($left['left']) : 0;
                    $status   = -1; //未开始
                }

                $dbcache = Yii::$app->redisCache;
                $key     = self::GAME_NAME . "_{$userid}_my" . $crypto;
                $my      = $dbcache->get($key);
                if (!$my || !isset($my[$award['id']])) {
                    $bet = $awardmodel->getUserBet($userid, $crypto, $award['id']);
                    $mye = intval($this->exchangeFunc(floatval($bet)));
                    if ($mye > 0) {
                        $my[$award['id']] = $mye;
                        $dbcache->set($key, $my, $working ? 30 : 3600);
                    } else {
                        $my[$award['id']] = 0;
                    }
                }
                $ret = array(
                    'r'      => 0,
                    'rd'     => 'ok',
                    'my'     => $my[$award['id']],
                    'top'    => $award['top'],
                    'id'     => $award['id'],
                    'status' => $status,
                    'left'   => $lefttime
                );
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    /**
     * @param last 非0：获取最后一轮活动结果列表，0：获取正在进行中的结果列表，如果没有进行，则返回未到活动时间
     * @return string
     */
    public function actionAward() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 4403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $ret['r']  = 0;
                $ret['rd'] = "ok";

                $crypto     = CUtil::getRequestParam('default', 'crypto', 0);
                $last       = intval($this->getRequestParam('default', 'last', 0));
                $filecache  = Yii::$app->redisCache;
                $awardmodel = TGuessJewelTopAward::model();
                $lastrecord = $filecache->get(self::GAME_NAME . 'lastrecord');
                if (!$lastrecord) {
                    $lastrecord = $awardmodel->getLastRecord();
                    $filecache->set(self::GAME_NAME . 'lastrecord', $lastrecord, 60);
                }
                if ($last) {
                    $key       = self::GAME_NAME . '_lastawardlist_' . $crypto;
                    $lastaward = $filecache->get($key);
                    if (!$lastaward || $lastrecord['id'] != $lastaward['id'] || $lastrecord['status'] != $lastaward['status']) {
                        $toplist = $awardmodel->getSettlementlist();
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $alllist = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
                            if ($alllist && isset($alllist[$crypto])) {
                                $list = $alllist[$crypto];
                                if ($list && is_array($list) && count($list)) {
                                    foreach ($list as $rank => $user) {
                                        $top[] = array(
                                            'rank'     => isset($user['rank']) ? $user['rank'] : 0,
                                            'nickname' => $user['nickname'],
                                            "userid"   => $user['userid'],
                                            'bet'      => intval($this->exchangeFunc($user['bet'])),
                                            'award'    => isset($user['award']) ? $user['award'] : 0
                                        );
                                    }
                                }
                            }
                        }
                        $lastaward['id']     = $toplist['id'];
                        $lastaward['top']    = $top;
                        $lastaward['status'] = $lastrecord['status'];
                        $filecache->set($key, $lastaward, 60);
                    }
                }

                if (!$last && ($awardmodel->awardWorking() || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT )) {
                    $lastround = TGuessJewelRound::getLastResultRound();
                    $key       = self::GAME_NAME . '_awardlist_' . $crypto;
                    $award     = $filecache->get($key);
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist($last);
                        $top     = array();
                        $id      = date("Ymd");
                        if ($toplist && isset($toplist['toplist'])) {
                            $alllist = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
                            if ($alllist && isset($alllist[$crypto])) {
                                $list = $alllist[$crypto];
                                if ($list && is_array($list) && count($list)) {
                                    foreach ($list as $rank => $user) {
                                        if (!isset($user['luck']) || $user['luck'] == 0) {
                                            $top[] = array(
                                                'rank'     => $rank + 1,
                                                "userid"   => $user['userid'],
                                                'nickname' => $user['nickname'],
                                                'bet'      => intval($this->exchangeFunc($user['bet'])),
                                                'will'     => floor($user['will'] * 1000) / 1000,
                                            );
                                        }
                                    }
                                }
                            }
                            $id = $toplist['id'];
                        }
                        $award['top']     = $top;
                        $award['id']      = $id;
                        $award['roundid'] = $lastround['roundid'];
                        $award['turnid']  = $lastround['turnid'];
                        $filecache->set($key, $award, 60);
                    }
                    $id         = isset($award['id']) ? $award['id'] : date("Ymd");
                    $ret['id']  = $id;
                    $ret['top'] = $award['top'];
                    $bet        = $awardmodel->getUserBet($userid, $crypto, $id);
                    $mye        = intval($this->exchangeFunc(floatval($bet)));
                    $ret['my']  = $mye;
                    $left       = $awardmodel->awardLefttime();
                    $lefttime   = ($left && isset($left['working']) && $left['working'] == 1) ? intval($left['left']) : 0;
                    if ($lefttime < 0) {
                        $ret['left']   = (180 + $lefttime) > 0 ? (180 + $lefttime) : 0;
                        $ret['status'] = 2; //等待结算
                    } else {
                        $ret['left']   = $lefttime;
                        $ret['status'] = 1; //活动进行中
                    }
                } elseif ($last) {
                    $working    = $awardmodel->awardWorking();
                    $ret['top'] = $lastaward['top'];
                    $ret['id']  = $lastaward['id'];
                    $dbcache    = Yii::$app->redisCache;
                    $my         = $dbcache->get(self::GAME_NAME . "_{$userid}_my");
                    if (!$my) {
                        $bet = $awardmodel->getUserBet($userid, $crypto, $lastaward['id']);
                        $my  = intval($this->exchangeFunc(floatval($bet)));
                        $dbcache->set(self::GAME_NAME . "_{$userid}_my", $my, $working ? 30 : 3600);
                    }
                    $ret['my']   = $my;
                    $left        = $working ? 0 : $awardmodel->awardLefttime();
                    $ret['left'] = ($left && isset($left['left'])) ? intval($left['left']) : 0;
                } else {
                    $working   = $awardmodel->awardWorking();
                    $left      = $working ? 0 : $awardmodel->awardLefttime();
                    $ret       = array('r' => -1, 'rd' => '未到活动时间', 'left' => ($left && isset($left['left']) ? intval($left['left']) : 0));
                    $ret['id'] = date('Ymd');
                }
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    public function actionPay() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $userid = $this->get_user_id();
            $crypto = $this->getRequestParam('default', 'crypto', 0);
            $amount = floatval($this->getRequestParam('default', 'amount', 0));
            $amount = floor($amount * 1000) / 1000;
            if ($amount < 1) {
                return array('r' => -2, 'rd' => "充值额度至少1GXC");
            }

            $ret = CrystalAsset::getInstance()->harvest($userid, CrystalAsset::HAVEST_TYPE_PAY, $amount, $crypto);
            switch ($ret['r']) {
                case 0:
                    CUtil::writeLog(__FUNCTION__, 0, "Pay:" . json_encode($ret), microtime(TRUE) - $start, 'info', __METHOD__);
                    return $ret;
                case 104:
                    $ret = array('r' => -2, 'rd' => "余额不足");
                    break;
                case 105:
                    $ret = array('r' => -2, 'rd' => "提现异常，请联系客服");
                    break;
                case 106:
                    $ret = array('r' => -2, 'rd' => "资产更新异常，请联系客服");
                    break;
                default :
                    $ret = array('r' => -2, 'rd' => '操作失败:' . $ret['rd']);
                    break;
            }
            CUtil::writeLog(__FUNCTION__, 0, "Pay:" . json_encode($ret), microtime(TRUE) - $start, 'error', __METHOD__);
            return $ret;
        }
        return $ret;
    }

    public function actionWithdraw() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0 || $ret['r'] == -100)) {
            $crypto = $this->getRequestParam('default', 'crypto', 0);
            $amount = floatval($this->getRequestParam('default', 'amount', 0));
            $amount = floor($amount * 1000) / 1000;
            if ($amount < 1) {
                return array('r' => -2, 'rd' => "提现额小于1，无法提现");
            }
            $userid = $this->get_user_id();

            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WITHDRAW, $userid)) {
                $ret = array('r' => 403, 'rd' => '提现每分钟只允许操作1次');
                return $ret;
            }


            $ca  = CrystalAsset::getInstance();
            $ret = $ca->harvest($userid, CrystalAsset::HAVEST_TYPE_WITHDRAW, $amount, $crypto);
            switch ($ret['r']) {
                case 0:
                    return array('r' => 0, 'rd' => "OK");
                case 104:
                    return array('r' => -2, 'rd' => "余额不足");
                case 105:
                    return array('r' => -2, 'rd' => "提现异常，请联系客服");
                case 106:
                    return array('r' => -2, 'rd' => "资产更新异常，请联系客服");
            }
            return array('r' => -2, 'rd' => '操作失败:' . $ret['rd']);
        }
        return $ret;
    }

    public function actionGetUserinfo() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $userid = $this->get_user_id();
            $result = TGameUser::getDetailInfo($userid);
            if ($result) {
                return ['r' => 0, 'rd' => "OK", 'nickname' => $result['nickname'], 'headimg' => isset($result['headimg']) ? $result['headimg'] : ''];
            }
            return ['r' => -1, 'rd' => "Get user info failed"];
        }
        return $ret;
    }

    public function actionGetCode() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $userid = $this->get_user_id();
            $code   = TGameUser::getSharedCodeByUserid($userid);
            if ($code) {
                return ['r' => 0, 'rd' => "OK", 'code' => $code];
            }
            return ['r' => -1, 'rd' => "Get share code failed"];
        }
        return $ret;
    }

    /**
     * 获取历史投返记录
     * @return type
     */
    public function actionUserHistory() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $userid     = $this->get_user_id();
            $crypto     = $this->getRequestParam('default', 'crypto', 0);
            $filecache  = Yii::$app->redisCache;
            $key        = __METHOD__ . $userid . "_" . $crypto;
            $lastrecord = $filecache->get($key);
            if (!$lastrecord) {
                $sql        = "select u.roundid as roundid,u.turnid as turnid,u.box1 as box1,u.box2 as box2,u.box3 as box3,u.box4 as box4,"
                        . "u.status as status,u.ctime as ctime,u.income as income,t.start_block as start_block_id,(t.start_block+t.expire_block_no) as end_block_id,"
                        . "(t.start_block+t.expire_block_no+" . TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM . ") as settlement_block_id,t.settlement_block as settlement_block_info,t.resultboxid "
                        . " from " . TGuessJewel::getTableName() . " u," . TGuessJewelRound::tableName() . " t where u.crypto='{$crypto}' and u.userid={$userid} and t.roundid=u.roundid and t.turnid=u.turnid order by ctime desc limit 100";
                $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                foreach ($lastrecord as $i => $value) {
                    if (isset($value['settlement_block_info'])) {
                        $info = json_decode($value['settlement_block_info'], true);
                        if (isset($info['blockHash'])) {
                            $lastrecord[$i]['crc16'] = CUtil::genCRC($info['blockHash']);
                        }
                    }
                }
                $filecache->set($key, $lastrecord, 30);
            }
            return ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
        }
        return $ret;
    }

    /**
     * 获取历史投返记录
     * @return type
     */
    public function actionHistory() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $crypto     = $this->getRequestParam('default', 'crypto', 0);
            $filecache  = Yii::$app->redisCache;
            $key        = __METHOD__ . "_" . $crypto;
            $lastrecord = $filecache->get($key);
            if (!$lastrecord) {
                $sql        = "select roundid,turnid,start_block as start_block_id,start_block+expire_block_no as end_block_id,"
                        . "start_block+expire_block_no+" . TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM . " as settlement_block_id,settlement_block as settlement_block_info,resultboxid,status,resultmul from "
                        . TGuessJewelRound::getTableName() . " where status>" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING . " order by ctime desc limit 100";
                $lastrecord = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
                foreach ($lastrecord as $i => $value) {
                    if (isset($value['settlement_block_info'])) {
                        $info = json_decode($value['settlement_block_info'], true);
                        if (isset($info['blockHash'])) {
                            $lastrecord[$i]['crc16'] = CUtil::genCRC($info['blockHash']);
                        }
                    }
                }
                $filecache->set($key, $lastrecord, 30);
            }
            return ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
        }
        return $ret;
    }

    /**
     * 
     * 获取邀请人奖励记录
     * @return type
     */
    public function actionSharedHistory() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $userid     = $this->get_user_id();
            $crypto     = $this->getRequestParam('default', 'crypto', 0);
            $filecache  = Yii::$app->redisCache;
            $key        = __METHOD__ . $userid . "_" . $crypto;
            $lastrecord = $filecache->get($key);
            if (!$lastrecord) {
                $time   = time();
                $sql    = "select shared as userid,sum(cost) as sharedaward,ctime from " . TGameJewelFollow::tableName($time) . " where userid={$userid} and cost>0 group by shared";
                $result = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                if ($result && count($result)) {
                    foreach ($result as $i => $value) {
                        $rst['userid']      = $value['userid'];
                        $rst['sharedaward'] = $value['sharedaward'];
                        $rst['month']       = date("Y-m", $value['ctime']);
                        $uid                = $value['userid'];
                        $info               = TGameUser::getDetailInfo($uid);
                        $nickname           = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                        $rst['nickname']    = $nickname;
                        $lastrecord[]       = $rst;
                    }
                }
                $time   = strtotime("-1 month", time());
                $sql    = "select shared as userid,sum(cost) as sharedaward,ctime from " . TGameJewelFollow::getTableName($time) . " where userid={$userid} and cost>0 group by shared";
                $result = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                if ($result && count($result)) {
                    foreach ($result as $i => $value) {
                        $rst['userid']      = $value['userid'];
                        $rst['sharedaward'] = $value['sharedaward'];
                        $rst['month']       = date("Y-m", $value['ctime']);
                        $uid                = $value['userid'];
                        $info               = TGameUser::getDetailInfo($uid);
                        $nickname           = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                        $rst['nickname']    = $nickname;
                        $lastrecord[]       = $rst;
                    }
                }
                $filecache->set($key, $lastrecord, 30);
            }
            return ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
        }
        return $ret;
    }

    /**
     * 获取邀请人奖励对应某一个被邀请人记录详细
     * @return type
     */
    public function actionSharedDetailHistory() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $crypto  = $this->getRequestParam('default', 'crypto', 0);
            $shareid = floatval($this->getRequestParam('default', 'userid', 0));
            if ($shareid) {
                $userid     = $this->get_user_id();
                $filecache  = Yii::$app->redisCache;
                $key        = __METHOD__ . $userid . $shareid . "_" . $crypto;
                $lastrecord = $filecache->get($key);
                if (!$lastrecord) {
                    $time       = time();
                    $sql        = "select roundid,turnid,cost,shared as userid,ctime from " . TGameJewelFollow::getTableName($time) . " where userid={$userid} and shared={$shareid} order by ctime desc limit 30";
                    $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                    $time    = strtotime("-1 month", time());
                    $sql     = "select roundid,turnid,cost,shared as userid,ctime from " . TGameJewelFollow::getTableName($time) . " where userid={$userid} and shared={$shareid} order by ctime desc limit 30";
                    $lrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                    if ($lrecord && count($lrecord)) {
                        foreach ($lrecord as $id => $value) {
                            $lastrecord[] = $value;
                        }
                    }
                    $filecache->set($key, $lastrecord, 60);
                }
                return ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
            }
            return ['r' => 0, 'rd' => "OK", 'history' => []];
        }
        return $ret;
    }

    /**
     * CRC16算法
     * @return type
     */
    public function actionCryptoList() {
        $r = TGuessJewel::supportCryptoList();
        return ['r' => 0, 'rd' => "OK", 'data' => ['list' => $r]];
    }

    /**
     * CRC16算法
     * @return type
     */
    public function actionCrc16() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $ip        = Yii::$app->request->userIP;
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_EXTINFO_CALL, $ip);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }

            $hash = strval($this->getRequestParam('default', 'hash', ""));
            $r    = CUtil::genCRC($hash);
            return ['r' => 0, 'rd' => "OK", 'data' => ['crc16' => $r]];
        }
        return $ret;
    }

    /**
     * Notice
     * @return type
     */
    public function actionNewNotice() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $ret    = [];
            $userid = $this->get_user_id();
            $notice = new Notice();
            if ($notice->isReadNotice($userid)) {
                return [
                    'r'  => -1,
                    'rd' => "OK",
                ];
            }
        }
        return [
            'r'  => 0,
            'rd' => "OK",
        ];
    }

    /**
     * Notice
     * @return type
     */
    public function actionReadNotice() {
        $ret = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $ret    = [];
            $userid = $this->get_user_id();
            $notice = new Notice();
            $notice->ReadNotice($userid);
            return [
                'r'  => 0,
                'rd' => "OK",
            ];
        }
        return [
            'r'  => -1,
            'rd' => "Failed",
        ];
    }

    /**
     * Notice内容
     * @return type
     */
    public function actionNotice() {
        $notice = new Notice();
        $data   = $notice->noticeData();
        return [
            'r'    => 0,
            'rd'   => "OK",
            'data' => $data
        ];
    }

    /**
     * 获取开奖结果
     * @return type
     */
    public function actionResult() {
        $blockhash = $this->getRequestParam('default', 'hash', null);
        $data      = ['result' => TGuessJewelRound::getResult($blockhash)];
        return [
            'r'    => 0,
            'rd'   => "OK",
            'data' => $data
        ];
    }

    /**
     * CRC16算法
     * @return type
     */
    public function actionList() {
        $cache = Yii::$app->cache;
        $sql   = "select * from " . TGuessJewel::tableName() . " order by ctime desc limit 100;";
        $model = TGuessJewel::getDb()->createCommand($sql)->queryAll();
        return $this->render('list', ['model' => $model]);
    }

}
