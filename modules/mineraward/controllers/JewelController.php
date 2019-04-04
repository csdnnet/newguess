<?php

namespace app\modules\mineraward\controllers;

use Yii;
use app\models\CUtil;
use app\modules\mineraward\components\CGameActiveRecord;
use app\modules\mineraward\models\TGameConfig;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameGuessJewelTotal;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\TGuessJewelRoundTotal;
use app\modules\mineraward\components\CFrequency;
use app\modules\mineraward\models\CrystalAsset;
use app\modules\mineraward\models\TGameJewelFollow;
use app\modules\mineraward\models\GXCApi;
use app\modules\mineraward\models\TGameUser;
use app\components\CDevice;
use app\modules\mineraward\models\TGuessJewelTopAward;
use app\modules\mineraward\models\Notice;

class JewelController extends SiteController {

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

    public function actionGemquiz() {
        $this->redirect("https://luckyminers.io/luckygxcminer/gxc/index");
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

        if (!$shared) {
            $shared = $this->getRequestParam('cookie', 'shared', false);
        }
        if ($agent) {
            $this->redirect("/mineraward/jewel/gemquiz" . ($shared ? "?shared={$shared}" : ""));
        }

        return $this->render('gemquiz2', ['agent' => $agent, 'code' => $code, 'userid' => $user_id, 'openrank' => self::GAME_RANK_OPEN]);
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

        return $this->render('usercenter', ['agent' => $agent]);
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

        return $this->render('coupon', ['agent' => $agent]);
    }

    public function actionClick() {
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        $id    = intval($this->getRequestParam('default', 'clickid', 0));
        if (($ret['r'] == 0 || $ret['r'] == -100 ) && in_array($id, array(1, 2, 3, 4))) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));
            $money   = floatval($this->getRequestParam('default', 'crypto', 0));

            if ($money < 0.5) {
                return $ret = [
                    'r'  => -1,
                    'rd' => '投入最低为0.5'
                ];
            }
            if ($money > 100) {
                return $ret = [
                    'r'  => -1,
                    'rd' => '最高投入为100'
                ];
            }
            try {
                $userid = $this->get_user_id();

                $guessJewel = TGuessJewelRound::getRound($roundid, $turnid);
                $bldid      = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance();
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND userid={$userid}";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $comresult = $command->queryOne();
                    $money     = floor($money * 1000) / 1000;
                    $cost      = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
                        if (floatval($comresult["box{$id}"]) + $money > 100) {
                            return $ret = [
                                'r'  => -1,
                                'rd' => '单局每个矿石最高投入为100'
                            ];
                        }
                    }

                    $consumeresult = $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_PUT, $money);
                    if ($consumeresult['r'] == 0) {
                        TGameJewelFollow::saveFollow($roundid, $turnid, $userid, $cost, TGameJewelFollow::TYPE_BET, isset($consumeresult['orderid']) ? $consumeresult['orderid'] : '');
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
                                    . "(roundid, turnid, userid, box1, box2, box3, box4, status, ctime)
                                         value(:roundid, :turnid, :userid, :box1, :box2, :box3, :box4, :status, :ctime)
                                         ON DUPLICATE KEY UPDATE  box{$id}=box{$id}+{$money}";
                            $command   = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(':roundid', $roundid);
                            $command->bindParam(':turnid', $turnid);
                            $command->bindParam(':userid', $userid);
                            $command->bindParam(':box1', $box[1]);
                            $command->bindParam(':box2', $box[2]);
                            $command->bindParam(':box3', $box[3]);
                            $command->bindParam(':box4', $box[4]);
                            $command->bindParam(':status', $status);
                            $command->bindParam(':ctime', $time);
                            $comresult = $command->execute();
                            if ($comresult) {
                                $status  = TGuessJewel::STATUS_GUESSING;
                                $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND userid={$userid}";
                                $command = TGuessJewel::getDb()->createCommand($sql);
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
                        $ret['turn'] = $this->getTurn($roundid, $turnid, false); //turn
                        $asset       = $crystalAsset->getAssertByUserid($userid);
                        if ($asset && $asset['r'] == 0) {
                            $ret['crypto'] = floor(floatval($asset['crypto']) * 100) / 100;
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
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        $id1   = floatval($this->getRequestParam('default', 'click1', 0));
        $id2   = floatval($this->getRequestParam('default', 'click2', 0));
        $id3   = floatval($this->getRequestParam('default', 'click3', 0));
        $id4   = floatval($this->getRequestParam('default', 'click4', 0));
        if (($id1 > 0 && $id1 < 0.5) || ($id2 > 0 && $id2 < 0.5) || ($id3 > 0 && $id3 < 0.5) || ($id4 > 0 && $id4 < 0.5)) {
            return $ret = [
                'r'  => -1,
                'rd' => '投入最低为0.5'
            ];
        }
        if (($id1 > 100 ) || ($id2 > 100 ) || ($id3 > 100 ) || ($id4 > 100 )) {
            return $ret = [
                'r'  => -1,
                'rd' => '最高投入为100'
            ];
        }

        if ($ret['r'] == 0) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));

            try {
                $userid     = $this->get_user_id();
                $sql        = "select status,start_block,expire_block_no,cost from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $guessJewel = $command->queryOne();

                $bldid = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance();
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND userid={$userid}";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $comresult = $command->queryOne();

                    $id1 = floor(($id1) * 1000) / 1000;
                    $id2 = floor(($id2) * 1000) / 1000;
                    $id3 = floor(($id3) * 1000) / 1000;
                    $id4 = floor(($id4) * 1000) / 1000;

                    $money = floor(($id1 + $id2 + $id3 + $id4) * 1000) / 1000;
                    $cost  = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
                        if ((floatval($comresult["box1"]) + $id1 > 100) || (floatval($comresult["box2"]) + $id2 > 100) || (floatval($comresult["box3"]) + $id3 > 100) || floatval($comresult["box4"]) + $id4 > 100) {
                            return $ret = [
                                'r'  => -1,
                                'rd' => '单局每个矿石最高投入为100'
                            ];
                        }
                    }

                    $consumeresult = $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_PUT, $money);
                    if ($consumeresult['r'] == 0) {
                        TGameJewelFollow::saveFollow($roundid, $turnid, $userid, $cost, TGameJewelFollow::TYPE_BET, isset($consumeresult['orderid']) ? $consumeresult['orderid'] : '');
                        if (!!$comresult) {
                            $comresult["box1"] = floatval($comresult["box1"]) + $id1;
                            $comresult["box2"] = floatval($comresult["box2"]) + $id2;
                            $comresult["box3"] = floatval($comresult["box3"]) + $id3;
                            $comresult["box4"] = floatval($comresult["box4"]) + $id4;
                            $sql               = "update " . TGuessJewel::getTableName() . " set box1=box1+{$id1},box2=box2+{$id2},box3=box3+{$id3},box4=box4+{$id4}  where roundid={$roundid} AND turnid={$turnid} AND userid={$userid}";
                            $result            = TGuessJewel::getDb()->createCommand($sql)->execute();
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
                                    . "(roundid, turnid, userid, box1, box2, box3, box4, status, ctime)
                                         value(:roundid, :turnid, :userid, :box1, :box2, :box3, :box4, :status, :ctime)
                                         ON DUPLICATE KEY UPDATE  box1=box1+{$id1},box2=box2+{$id2},box3=box3+{$id3},box4=box4+{$id4}";
                            $command   = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(':roundid', $roundid);
                            $command->bindParam(':turnid', $turnid);
                            $command->bindParam(':userid', $userid);
                            $command->bindParam(':box1', $box[1]);
                            $command->bindParam(':box2', $box[2]);
                            $command->bindParam(':box3', $box[3]);
                            $command->bindParam(':box4', $box[4]);
                            $command->bindParam(':status', $status);
                            $command->bindParam(':ctime', $time);
                            $comresult = $command->execute();
                            if ($comresult) {
                                $status  = TGuessJewel::STATUS_GUESSING;
                                $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid={$roundid} AND turnid={$turnid} AND userid={$userid}";
                                $command = TGuessJewel::getDb()->createCommand($sql);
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
                        $ret['turn'] = $this->getTurn($roundid, $turnid, false); //turn
                        $asset       = $crystalAsset->getAssertByUserid($userid);
                        if ($asset && $asset['r'] == 0) {
                            $ret['crypto'] = floor(floatval($asset['crypto']) * 100) / 100;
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
                $filecache = Yii::$app->redisCache;

                $date = date("Y-m-d");


                /**                $key     = __METHOD__ . "_reback0319_" . $userid;
                  $voucher = $filecache->get($key);
                  if (!$voucher) {
                  $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
                  $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
                  $list = [
                  68361 => 2357.59, 65966 => 817.26, 76147 => 447.42, 66323 => 441.15,
                  82282 => 399.54, 82601 => 236.77, 67005 => 190.47, 73241 => 155.485, 77181 => 143.60,
                  69560 => 101, 92066 => 41.11, 67243 => 31.97, 75824 => 23.06, 68253 => 16.80, 73326 => 14.89, 89854 => 12.63,
                  92225 => 12.13, 91902 => 10, 73861 => 9.99, 86835 => 7.57, 66038 => 5,
                  83189 => 3.06, 92269 => 3, 76534 => 2.91, 85008 => 1.88, 91062 => 1.78,
                  92296 => 1.71, 70143 => 1.18, 91416 => 1, 80105 => 0.5,
                  ];
                  if (isset($list[$userid])) {
                  $crystalAsset = CrystalAsset::getInstance();
                  $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $list[$userid]);
                  $ret          = ['r' => 100, 'rd' => "3月18日至19日凌晨多次出现网络异常，经排查为后台服务器网络异常导致，给各位玩家带来了不好的体验，实在抱歉！现决定对今日上午10点至暂停维护阶段有亏损的玩家进行回滚补偿，经统计，应补偿您{$list[$userid]}GXC，点击确定查收"];
                  return $ret;
                  }
                  }
                 */


                $key     = __METHOD__ . "_reback04031_" . $userid;
                $voucher = $filecache->get($key);
                if (!$voucher) {
                    $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
                    $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
                    $list              = [
                        69223 => 2500.66, 86835 => 1492.262, 88773 => 1183.935, 68361 => 950.632, 90894 => 909.879, 73824 => 494.425, 73241 => 465.547, 66640 => 363.245, 71771 => 329.372,
                        93447 => 238.922, 66957 => 219.504, 77181 => 207.209, 65966 => 140.076, 82282 => 127.872, 85008 => 110.015, 92030 => 110.01, 76147 => 107.735, 68432 => 74.499, 73861 => 65.09,
                        73617 => 35.747, 83850 => 31.515, 66258 => 20.72, 80105 => 20.357, 69595 => 18.659, 76962 => 17.978, 81422 => 11.945, 66917 => 9.663, 67433 => 9.508, 93168 => 7.759, 69943 => 6.175,
                        68558 => 5.088, 69835 => 4.135, 93570 => 3, 83931 => 2.297, 65987 => 2.06, 66038 => 2, 93931 => 1.545, 68053 => 1.468, 94122 => 0.62
                    ];
                    if (isset($list[$userid])) {
                        $cost         = floor($list[$userid] * 100) / 100;
                        $crystalAsset = CrystalAsset::getInstance();
                        $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                        $ret          = ['r' => 100, 'rd' => "4月1号当天亏损用户进行回滚，经统计，应补偿您{$cost}GXC，点击确定查收"];
                        return $ret;
                    }
                }


                $key     = __METHOD__ . "_reback0432_" . $userid;
                $voucher = $filecache->get($key);
                if (!$voucher) {
                    $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
                    $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
                    $list              = [
                        68361 => 6489.81828, 73326 => 5722.90902, 67433 => 4943.83518, 68970 => 4233.37644, 86835 => 4102.3818, 66038 => 2902.23108, 65977 => 2735.199, 65976 => 2694.7008, 66258 => 2294.7795,
                        65966 => 2261.061, 68782 => 2249.09514, 66288 => 2175.471, 65960 => 1981.27692, 66026 => 1312.90308, 71771 => 1273.00878, 68515 => 1174.94694, 77015 => 1119.40434, 66323 => 1014.90498,
                        66039 => 1000.27962, 73655 => 982.6353, 67252 => 946.60614, 65987 => 944.75052, 73056 => 928.60128, 78776 => 903.63474, 71855 => 872.39808, 69443 => 870.55128, 73824 => 814.54698,
                        86419 => 812.16, 66957 => 808.11324, 76147 => 795.89412, 67594 => 790.24608, 74092 => 777.04146, 90894 => 767.87856, 82282 => 764.76312, 86983 => 762.33744, 84311 => 760.77576,
                        66293 => 747.39096, 66618 => 743.22, 69943 => 721.64898, 77415 => 709.06374, 66123 => 574.00272, 67400 => 572.82426, 68324 => 526.67928, 68148 => 500.20092, 77951 => 479.03472,
                        91115 => 478.0611, 68778 => 423.51192, 68466 => 418.72878, 66499 => 417.7971, 77339 => 413.89056, 66088 => 401.26464, 73241 => 393.4539, 85008 => 389.58912, 67243 => 379.65384,
                        66917 => 378.25524, 88773 => 376.24914, 75824 => 368.05932, 70654 => 364.02408, 72213 => 360.15876, 67005 => 359.71056, 77181 => 356.3514, 67508 => 344.03094, 66437 => 327.26736,
                        67551 => 323.67474, 77716 => 309.09132, 66640 => 308.78046, 66160 => 308.55078, 69595 => 304.32078, 73068 => 294.05844, 83931 => 280.61874, 89669 => 280.15812, 72875 => 272.6658,
                        67311 => 259.74, 69312 => 258.3963, 90622 => 257.3991, 67483 => 247.06764, 68432 => 246.34962, 66498 => 240.8031, 68558 => 232.63704, 71780 => 227.45682, 66180 => 224.262,
                        70185 => 220.87764, 76578 => 218.7, 65982 => 217.52892, 66743 => 216.80136, 71790 => 215.54874, 68382 => 213.47136, 70143 => 211.76532, 84594 => 210.49164, 66652 => 204.17562,
                        72999 => 201.28104, 82363 => 200.07954, 90550 => 198.71928, 66458 => 198.07452, 72761 => 194.88474, 68093 => 194.21856, 75653 => 193.36554, 73861 => 188.01756, 67811 => 185.16438,
                        71464 => 180.80856, 71031 => 179.52696, 76043 => 176.66658, 93447 => 170.75502, 68546 => 164.87982, 66703 => 158.75892, 66305 => 158.41674, 90049 => 154.58904, 68025 => 153.70182,
                        70822 => 153.44982, 89655 => 149.14332, 73987 => 145.73268, 66654 => 140.74308, 67315 => 136.21338, 66256 => 135.53964, 92547 => 132.354, 68287 => 129.01014, 82862 => 128.97072,
                        69372 => 128.09412, 78742 => 126.26658, 70853 => 126.16902, 81422 => 120.01806, 69124 => 118.57212, 70424 => 118.51632, 70548 => 118.07856, 66745 => 116.58582, 66352 => 116.05716,
                        77347 => 114.0975, 66679 => 111.46428, 66732 => 110.07738, 67382 => 105.88752, 72219 => 104.19822, 76727 => 102.22524, 68188 => 101.40966, 69167 => 100.34838, 66186 => 99.02682,
                        68445 => 97.37982, 72602 => 97.36614, 66144 => 97.0272, 66041 => 91.1754, 85770 => 90.82656, 69572 => 89.99604, 70055 => 89.2926, 86127 => 87.59322, 69555 => 87.5007, 68276 => 87.29928,
                        90105 => 86.0508, 78829 => 82.98, 90007 => 81.70182, 77430 => 80.8947, 83189 => 80.50338, 90588 => 77.77098, 69225 => 73.61982, 77815 => 73.53846, 70954 => 73.0332, 66493 => 71.60184,
                        72392 => 70.72506, 87546 => 70.2486, 81137 => 70.13142, 69634 => 70.12242, 70797 => 65.35836, 87971 => 63.86328, 66274 => 61.49538, 67207 => 61.0551, 91914 => 60.83838, 73189 => 60.81408,
                        72551 => 60.3846, 93042 => 59.72904, 76049 => 59.21946, 66872 => 59.04036, 90357 => 56.8062, 68205 => 55.8126, 68835 => 55.25928, 67867 => 54.97632, 67580 => 54.513, 66754 => 54.34704,
                        81347 => 54.27666, 69399 => 53.99928, 70246 => 53.99622, 72628 => 53.91378, 73411 => 53.88822, 66331 => 53.86536, 70180 => 53.41176, 72601 => 53.10216, 66257 => 52.55316, 77216 => 52.01982,
                        85719 => 51.87654, 76765 => 51.8256, 78296 => 51.3792, 92030 => 51.29856, 72599 => 51.19956, 75771 => 51.11982, 69315 => 50.19318, 67608 => 49.76586, 71767 => 49.2102, 67638 => 49.15566,
                        66114 => 48.17214, 83850 => 47.79216, 68355 => 45.89514, 79694 => 45.2043, 72604 => 45.16686, 69526 => 44.79948, 70165 => 44.11926, 70273 => 43.8984, 68309 => 43.61292, 66080 => 43.46442,
                        69099 => 42.81516, 92952 => 41.84856, 80711 => 41.58, 92873 => 40.75722, 72207 => 40.67856, 71729 => 39.7791, 66786 => 38.70054, 66003 => 38.67858, 67615 => 38.42964, 80105 => 38.29176,
                        89894 => 37.86228, 66094 => 37.77804, 93884 => 37.56438, 67643 => 37.008, 70019 => 36.89964, 72561 => 36.71982, 88511 => 36.35946, 91304 => 35.99982, 89506 => 35.81946, 68137 => 35.81514,
                        69358 => 35.68554, 71432 => 35.48178, 76596 => 34.52364, 75213 => 33.95196, 68333 => 33.6591, 68319 => 32.76018, 69288 => 32.57982, 72788 => 32.31018, 74545 => 32.09688, 66371 => 31.70862,
                        67711 => 31.49982, 66035 => 31.16322, 92711 => 30.5271, 75765 => 30.46554, 71537 => 29.84832, 75156 => 29.8197, 66416 => 29.81448, 89852 => 29.54124, 73235 => 29.1546, 65991 => 29.10744,
                        66276 => 28.94094, 70431 => 28.89018, 86910 => 28.07982, 92066 => 27.71676, 68427 => 27.27828, 68536 => 27.2448, 68380 => 27.17658, 76209 => 26.89902, 76039 => 26.37, 90423 => 26.25228,
                        70788 => 25.52778, 74405 => 25.3134, 72644 => 24.82182, 70978 => 24.64758, 66388 => 24.40836, 66244 => 23.4396, 86134 => 22.85946, 66615 => 22.67838, 72461 => 22.31856, 68288 => 21.95586,
                        74881 => 21.24702, 69140 => 21.01788, 85838 => 20.62926, 67604 => 20.37474, 68583 => 20.1825, 79875 => 19.7334, 76853 => 19.63836, 88399 => 19.3599, 89697 => 19.31112, 92346 => 18.80118,
                        66316 => 18.7074, 73996 => 18.6435, 92533 => 18.48618, 68592 => 18.16416, 87608 => 18.08154, 93363 => 17.99856, 66262 => 17.9892, 66365 => 17.97138, 66350 => 17.9208, 69560 => 17.88912,
                        68920 => 17.82, 89491 => 17.81838, 75697 => 17.79984, 91294 => 17.71128, 66268 => 17.6112, 67242 => 17.469, 68190 => 17.27946, 91343 => 17.22978, 90174 => 17.16012, 73718 => 16.74,
                        90095 => 16.5069, 77617 => 16.48926, 66504 => 16.28316, 70605 => 16.15896, 92794 => 16.09542, 66085 => 15.62508, 66011 => 15.5988, 87744 => 15.45984, 69040 => 15.29946, 66647 => 14.75964,
                        67097 => 14.58, 71563 => 14.56758, 76585 => 14.20164, 72608 => 14.03784, 75155 => 13.85964, 76962 => 13.71924, 90657 => 13.59324, 67595 => 13.4991, 88633 => 13.40856, 73825 => 13.27662,
                        66750 => 13.17762, 66956 => 13.176, 71603 => 13.149, 66046 => 13.11786, 90519 => 12.546, 66122 => 12.49254, 66522 => 12.393, 70970 => 12.31164, 66152 => 12.01986, 80833 => 11.95164,
                        66188 => 11.72052, 93303 => 11.68254, 92225 => 11.58192, 66247 => 11.50074, 74837 => 11.3166, 68595 => 10.99332, 76619 => 10.80018, 80152 => 10.79928, 65959 => 10.74078, 68600 => 10.73988,
                        68608 => 10.701, 77388 => 10.6956, 91560 => 10.24056, 93194 => 10.1592, 76849 => 10.09854, 87462 => 9.7749, 66730 => 9.73764, 67281 => 9.68958, 73240 => 9.52578, 93570 => 9.3465,
                        88979 => 9.3456, 67109 => 9.1188, 89250 => 9.0486, 89400 => 8.99928, 91984 => 8.9991, 74634 => 8.99712, 70119 => 8.98128, 65958 => 8.93934, 71009 => 8.9208, 69619 => 8.8596,
                        87483 => 8.8146, 66610 => 8.7984, 69432 => 8.775, 89051 => 8.63838, 66686 => 8.5941, 66569 => 8.56404, 86908 => 8.46, 90546 => 7.8741, 67813 => 7.65054, 67871 => 7.39836, 84168 => 7.3404,
                        73853 => 7.2342, 66544 => 7.2, 66317 => 7.16886, 91879 => 7.05366, 91008 => 7.0416, 66946 => 7.01856, 70784 => 6.9444, 65957 => 6.89148, 69914 => 6.86286, 82991 => 6.77214, 68253 => 6.73218,
                        90570 => 6.7302, 77977 => 6.6123, 66432 => 6.3414, 67896 => 6.17976, 81966 => 6.08796, 86477 => 5.8536, 78078 => 5.6817, 73952 => 5.5728, 85538 => 5.4702, 75968 => 5.382, 71005 => 5.33142,
                        77678 => 5.2425, 91238 => 5.1543, 68572 => 5.1381, 66083 => 5.1111, 72050 => 5.04, 67927 => 4.9788, 73531 => 4.887, 68053 => 4.85874, 89854 => 4.8375, 82663 => 4.7511, 71595 => 4.6881,
                        80652 => 4.6512, 78090 => 4.54896, 74944 => 4.5027, 88085 => 4.4991, 66727 => 4.4514, 70572 => 4.4379, 66785 => 4.4235, 69299 => 4.32, 88584 => 4.30848, 71036 => 4.08618, 83796 => 4.04874,
                        89226 => 3.96558, 86770 => 3.96, 90114 => 3.9591, 81197 => 3.9456, 87610 => 3.8808, 69963 => 3.81474, 71053 => 3.7908, 84766 => 3.78, 66385 => 3.77874, 66746 => 3.73374, 79354 => 3.6,
                        86478 => 3.58524, 66613 => 3.564, 77997 => 3.537, 68620 => 3.5289, 71450 => 3.44772, 73196 => 3.4245, 66192 => 3.4146, 66056 => 3.39768, 65984 => 3.38112, 68921 => 3.3066, 68637 => 3.2364,
                        66454 => 3.2328, 67377 => 3.1518, 83405 => 3.0537, 87037 => 3.0402, 91422 => 2.9052, 92402 => 2.88, 69928 => 2.88, 66042 => 2.8584, 69439 => 2.8503, 72315 => 2.8458, 71816 => 2.835,
                        88628 => 2.8062, 79353 => 2.72376, 75705 => 2.7, 75551 => 2.6451, 66418 => 2.6415, 68244 => 2.6118, 66318 => 2.6064, 92484 => 2.5893, 66176 => 2.52, 71670 => 2.52, 71806 => 2.4408,
                        79495 => 2.4381, 78804 => 2.43, 83397 => 2.43, 90394 => 2.3976, 93242 => 2.3418, 90941 => 2.34, 75443 => 2.33874, 82083 => 2.3193, 68366 => 2.3022, 80345 => 2.20536, 66514 => 2.1978,
                        93214 => 2.1951, 70406 => 2.1807, 72399 => 2.1663, 73437 => 2.1618, 74470 => 2.15982, 71500 => 2.151, 72252 => 2.0934, 79191 => 2.08512, 82074 => 2.0745, 66719 => 2.04786, 73226 => 2.0439,
                        71184 => 2.01492, 66017 => 2.01492, 91902 => 1.97892, 71895 => 1.97874, 75034 => 1.9611, 66478 => 1.94364, 84991 => 1.9332, 73076 => 1.9224, 69366 => 1.9188, 79227 => 1.8567, 65961 => 1.8
                    ];
                    if (isset($list[$userid])) {
                        $cost         = floor($list[$userid] * 100) / 100;
                        $crystalAsset = CrystalAsset::getInstance();
                        $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                        $ret          = ['r' => 100, 'rd' => "奖池处理，经统计，应补偿您{$cost}GXC，点击确定查收"];
                        return $ret;
                    }
                }


//                $key     = __METHOD__ . "_reback0322_" . $userid;
//                $voucher = $filecache->get($key);
//                if (!$voucher) {
//                    $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
//                    $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
//                    $list              = [
//                        86983 => 1231.34, 68970 => 545.82, 82282 => 520.54, 66136 => 506.09, 73824 => 327.34, 66957 => 300.716, 92225 => 260.35,
//                        89664 => 200.01, 66293 => 190.594, 92030 => 172.579, 77181 => 132.219, 67483 => 115.22, 90049 => 95.384, 67005 => 92.996,
//                        86835 => 56.427, 66160 => 52.321, 65966 => 51.5, 69912 => 43, 67243 => 41.99, 71771 => 40.308, 91458 => 34.83, 71754 => 26,
//                        89854 => 22.91, 90007 => 22.191, 66114 => 20, 84168 => 19.955, 91294 => 19, 90174 => 17.18, 68253 => 16.807, 67242 => 13.666,
//                        73068 => 10.646, 91115 => 10.331, 85008 => 10.012, 73861 => 10, 89655 => 9.702, 92452 => 8.665, 92496 => 7.92, 90423 => 5.5,
//                        92552 => 2.56, 67564 => 1.5, 86904 => 1.27, 79774 => 1, 90961 => 1, 68267 => 1, 90894 => 0.8, 87806 => 0.5, 91259 => 0.03
//                    ];
//                    if (isset($list[$userid])) {
//                        $cost         = floor($list[$userid] * 100) / 100;
//                        $crystalAsset = CrystalAsset::getInstance();
//                        $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
//                        $ret          = ['r'  => 100, 'rd' => "由于用户鉴权接口对接布洛克城的连接'网络异常'频繁发生，时常无法连接布洛克城用户态验证服务器，导致用户经常被踢出去需要重新授权，甚至经常授权无法通过，对游戏体验造成了非常不好的影响。
//经过连续两天加班加点的寻找方法策略，目前已经应用了新的权限验证机制，由于该问题造成的影响，深表歉意！同时，由于20日之前发生频率较低，而20日频率突然升高，权衡利弊决定对3月20日所有有亏损的玩家进行回滚补偿，经统计，应补偿您{$cost}GXC，点击确定查收"];
//                        return $ret;
//                    }
//                }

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
                        if ($status < TGuessJewelRound::STATUS_GUESSING || $status > TGuessJewelRound::STATUS_GAME_STATISED) {
                            $t = $comresult['turnid'] == 1 ? TGuessJewelRound::MAXROUNDID : ($comresult['turnid'] - 1);
                            $r = $comresult['turnid'] == 1 ? ($comresult['roundid'] - 1) : $comresult['roundid'];

                            $sql      = "select * from " . TGuessJewelRound::getTableName() . "  where roundid=:roundid AND turnid=:turnid";
                            $command  = TGuessJewelRound::getDb()->createCommand($sql);
                            $command->bindParam(":roundid", $r);
                            $command->bindParam(":turnid", $t);
                            $lastsult = $command->queryOne();
                        }
                        $status = intval($lastsult['status']);
                        $tid    = $lastsult['turnid'];
                        $rid    = $lastsult['roundid'];
                        $ret    = array(
                            'lastround' => $this->getRoundResultStatic(intval($rid) - 1),
                            'thisround' => $this->getRoundResultStatic(intval($rid)),
                            'roundid'   => $rid,
                            'turnid'    => $tid,
                            'top'       => $this->getToplist($userid, $rid, $tid, $status, 2),
                            'round'     => $this->getRoundList($rid, $status),
                            'status'    => $status,
                            'chess'     => intval($lastsult['resultboxid'])
                        );

                        $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where roundid=:roundid and turnid=:turnid and userid=:userid";
                        $command  = TGuessJewel::getDb()->createCommand($sql);
                        $command->bindParam(":roundid", $rid);
                        $command->bindParam(":turnid", $tid);
                        $command->bindParam(":userid", $userid);
                        $myresult = $command->queryOne();
                        //我的得奖
                        if ($status > TGuessJewelRound::STATUS_GAME_SETTLEMENTED || $status < TGuessJewelRound::STATUS_GUESSING) {
                            $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where roundid=:roundid and turnid=:turnid and userid=:userid";
                            $command  = TGuessJewel::getDb()->createCommand($sql);
                            $roundid  = $lastsult['roundid'];
                            $turnid   = $lastsult['turnid'];
                            $command->bindParam(":roundid", $roundid);
                            $command->bindParam(":turnid", $turnid);
                            $command->bindParam(":userid", $userid);
                            $myresult = $command->queryOne();

                            $myget     = ($myresult && $lastsult['resultboxid']) ?
                                    floatval($myresult["box{$lastsult['resultboxid']}"]) * $lastsult["resultmul"] : 0;
                            $ret['my'] = floor($myget * 1000) / 1000;

                            if ($myresult['status'] == TGuessJewel::STATUS_UNREAD_BY_USER) {
                                $sql     = "update  " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_GAME_OVER . " where roundid=:roundid AND turnid=:turnid AND userid=:userid AND status=" . TGuessJewel::STATUS_UNREAD_BY_USER;
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(":roundid", $rid);
                                $command->bindParam(":turnid", $tid);
                                $command->bindParam(":userid", $userid);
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

                        //    $bldid             = $this->getBlockId();
                        $ret['block_info'] = [
                            //       'blockid'               => $bldid,
                            'start_blockid'         => $lastsult['start_block'] ? intval($lastsult['start_block']) : 0,
                            'end_block'             => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no']) : 0,
                            'settlement_block'      => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM) : 0,
                            'settlement_block_info' => ($lastsult['settlement_block']),
                        ];

                        $ret['turn'] = $this->getTurn($rid, $tid, true); //本轮所有人投入情况
                        $ret['pool'] = $guessjewelconfig ? $guessjewelconfig['income'] : 0;
                        $ret['r']    = 0;
                        $ret['rd']   = "OK";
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

    /**
     * 获取某局统计下注汇总
     * @param type $roundid
     * @param type $turnid
     * @param type $cache
     * @return type
     */
    protected function getTurn($roundid, $turnid, $cache = true) {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'turn_' . $roundid . $turnid;
        if ($cache) {
            $turn = $filecache->get($key);
        } else {
            $turn = FALSE;
        }

        if (!$turn || !$cache) {
            $sql     = "select SUM(box1) AS box1sum, SUM(box2)  AS box2sum , SUM(box3) AS box3sum, SUM(box4) AS box4sum "
                    . "from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $roundid);
            $command->bindParam(":turnid", $turnid);
            $result  = $command->queryOne();

            $turn = $result ?
                    [
                '1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']),
                '4' => floatval($result['box4sum'])
                    ] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
            $filecache->set($key, $turn, 2); //两秒刷新一次本轮结果
        }
        return $turn;
    }

    /**
     * 获取某轮统计
     * @param type $roundid
     * @return int
     */
    protected function getRoundResultStatic($roundid) {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'round_statis_' . $roundid;
        $result    = $filecache->get($key);
        $fresh     = FALSE;
        $lastR     = TGuessJewelRound::getLastResultRound();
        if ($lastR['roundid'] == $roundid && $result && $result['status'] != $lastR['status']) {
            $fresh = true;
        }
        if (!$result || !$fresh) {
            $lastroundid = intval($roundid);
            $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid={$lastroundid}";
            $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
            $last        = $command->queryOne();
            $lastround   = array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
            if ($last && isset($last['resultlist']) && strlen($last['resultlist']) == TGuessJewelRound::MAXROUNDID) {
                $resultliststr  = $last['resultlist'];
                $lastround["1"] = substr_count($resultliststr, '1');
                $lastround["2"] = substr_count($resultliststr, '2');
                $lastround["3"] = substr_count($resultliststr, '3');
                $lastround["4"] = substr_count($resultliststr, '4');
            } else {
                $sql             = "select box1,box2 ,box3,box4,resultboxid from " . TGuessJewelRound::getTableName() . "  where roundid={$lastroundid} AND status>" . TGuessJewelRound::STATUS_GAME_SETTLEMENTED;
                $command         = TGuessJewelRound::getDb()->createCommand($sql);
                $lastroundresult = $command->queryAll();
                if ($lastroundresult && count($lastroundresult) > 0) {
                    foreach ($lastroundresult as $i => $item) {
                        if (isset($lastround["{$item['resultboxid']}"])) {
                            $lastround["{$item['resultboxid']}"] += 1;
                        }
                    }
                }
            }
            $result['round']  = $lastround;
            $result['status'] = $lastR['roundid'] > $roundid ? TGuessJewelRound::STATUS_GAME_OVER : $lastR['status'];

            $filecache->set($key, $result, 60 * 60);
        }

        return $result['round'];
    }

    /**
     * 获取最后一轮配置信息……每秒刷新一次
     * @return type
     */
    protected function getLastResultRound() {
        $filecache = Yii::$app->redisCache;
        $comresult = $filecache->get(self::GAME_NAME . 'lastresultround');
        if (!$comresult) {
            $sql       = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
            $command   = TGuessJewelRound::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set(self::GAME_NAME . 'lastresultround', $comresult, 1);
        }
        return $comresult;
    }

    /**
     * 获取头名信息
     * @param type $userid
     * @param type $roundid
     * @param type $turnid
     * @param type $status
     * @param type $num
     * @return type
     */
    protected function getToplist($userid, $roundid, $turnid, $status, $num = 2) {
        $top   = [];
        $round = TGuessJewelRound::getRound($roundid, $turnid, $status);
        if ($round['status'] > TGuessJewelRound::STATUS_GAME_SETTLEMENTED) {
            $r = $roundid;
            $t = $turnid;
        } else {
            $t     = $turnid == 1 ? TGuessJewelRound::MAXROUNDID : ($turnid - 1);
            $r     = ($t === TGuessJewelRound::MAXROUNDID) ? ($roundid - 1) : $roundid;
            $round = TGuessJewelRound::getRound($r, $t);
        }
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . __METHOD__ . $r . "_" . $t . "_" . $num;
        $top       = $filecache->get($key);
        if (!$top) {
            $sql       = "select toplist,resultid from " . TGameGuessJewelTotal::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command   = TGameGuessJewelTotal::getDb()->createCommand($sql);
            $topresult = $command->queryOne();
            if ($topresult && isset($topresult['toplist'])) {
                $toplist = json_decode($topresult['toplist'], true);
                if ($toplist && count($toplist)) {
                    foreach ($toplist as $key => $item) {
                        if ($item["box"] > 0) {
                            $info             = TGameUser::getDetailInfo($item['userid']);
                            $nickname         = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                            $top['god']       = floor(floatval($item["box"]) * floatval($round["resultmul"]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        } else {
                            break;
                        }
                    }
                }
            } else {
                $sql     = "select MAX(box{$round['resultboxid']}) max from " . TGuessJewel::getTableName() . " where roundid={$r} AND turnid={$t}";
                $command = TGuessJewel::getDb()->createCommand($sql);
                $max     = $command->queryOne();
                $maxid   = $max ? floatval($max['max']) : 0;

                $sql       = "select userid,box{$round['resultboxid']} from " . TGuessJewel::getTableName()
                        . " where roundid={$r} AND turnid={$t} AND box{$round['resultboxid']} ={$maxid} ";
                $command   = TGuessJewel::getDb()->createCommand($sql);
                $topresult = $command->queryAll();
                if ($topresult && count($topresult) > 0) {
                    foreach ($topresult as $key => $item) {
                        if ($item["box{$round['resultboxid']}"] > 0) {
                            $info             = TGameUser::getDetailInfo($item['userid']);
                            $nickname         = isset($info['nickname']) ? $info['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                            $count            = $item["box{$round['resultboxid']}"];
                            $top['god']       = floor(floatval($count) * floatval($round["resultmul"]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        }
                    }
                }
                unset($topresult);
            }
            $filecache->set($key, $top, 60);
        }
        if (isset($top['minerid']) && count($top['minerid']) > 2) {
            $info     = TGameUser::getDetailInfo($userid);
            $nickname = isset($info['nickname']) ? $info['nickname'] : 'unknown';
            foreach ($top['minerid'] as $id => $value) {
                if ($value == $nickname) {
                    $tmp                 = $top['minerid'][0];
                    $top['minerid'][0]   = $value;
                    $top['minerid'][$id] = $tmp;
                }
            }
        }

        return $top;
    }

    /**
     * 热度指数计算方法
     * @param type $inparam
     * @return int
     */
    protected function exchangeFunc($inparam) {
        $param = floatval($inparam);
        if ($param < 1)
            return 0;
        return intval(pow(3, log($param, 2) - log($param, 7) - log($param, 8)) - pow(2, log($param, 2) - log($param, 7) - log($param, 8)) + 3000);
    }

    public function actionCrypto() {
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
                $cache = Yii::$app->redisCache;
                $asset = $cache->get(__FUNCTION__ . $userid);
                if (!$asset) {
                    $asset = CrystalAsset::getInstance()->getAssertByUserid($userid);
                    $cache->set(__FUNCTION__ . $userid, $asset, 1);
                }
                $ret = ($asset && $asset['r'] == 0) ? array(
                    'crypto' => floor(floatval($asset['crypto']) * 100) / 100, 'r'      => 0,
                    'rd'     => 'ok'
                        ) : array('crypto' => 0, 'r' => -1, 'rd' => 'get failed！');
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
            $ret    = [];
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 4403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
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
                    $bet = $awardmodel->getUserBet($userid, $id);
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
            $ret    = [];
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 4403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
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
                if ($working || ($lastrecord['status'] > TGuessJewelTopAward::STATUS_PREPARE && $lastrecord['status'] < TGuessJewelTopAward::STATUS_OVER)) {
                    $lastround = TGuessJewelRound::getLastResultRound();
                    $award     = $filecache->get(self::GAME_NAME . 'awardlist');
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist(false);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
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
                        $award['top']     = $top;
                        $award['id']      = date('Ymd');
                        $award['roundid'] = $lastround['roundid'];
                        $award['turnid']  = $lastround['turnid'];
                        $filecache->set(self::GAME_NAME . 'awardlist', $award, 60);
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
                    $award = $filecache->get(self::GAME_NAME . 'lastawardlist');
                    if (!$award || $lastrecord['id'] != $award['id'] || $lastrecord['status'] != $award['status']) {
                        $toplist = $awardmodel->getSettlementlist();
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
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
                        $award['id']     = $toplist['id'];
                        $award['top']    = $top;
                        $award['status'] = $lastrecord['status'];
                        $filecache->set(self::GAME_NAME . 'lastawardlist', $award, 60);
                    }
                    $left     = $working ? 0 : $awardmodel->awardLefttime();
                    $lefttime = ($left && isset($left['left'])) ? intval($left['left']) : 0;
                    $status   = -1; //未开始
                }

                $dbcache = Yii::$app->redisCache;
                $my      = $dbcache->get(self::GAME_NAME . "_{$userid}_my");
                if (!$my || !isset($my[$award['id']])) {
                    $bet = $awardmodel->getUserBet($userid, $award['id']);
                    $mye = intval($this->exchangeFunc(floatval($bet)));
                    if ($mye > 0) {
                        $my[$award['id']] = $mye;
                        $dbcache->set(self::GAME_NAME . "_{$userid}_my", $my, $working ? 30 : 3600);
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
            $ret    = [];
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 4403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $ret        = array(
                    'r'  => 0,
                    'rd' => 'ok',
                );
                $last       = intval($this->getRequestParam('default', 'last', 0));
                $filecache  = Yii::$app->redisCache;
                $awardmodel = TGuessJewelTopAward::model();
                $lastrecord = $filecache->get(self::GAME_NAME . 'lastrecord');
                if (!$lastrecord) {
                    $lastrecord = $awardmodel->getLastRecord();
                    $filecache->set(self::GAME_NAME . 'lastrecord', $lastrecord, 60);
                }
                if ($last) {
                    $lastaward = $filecache->get(self::GAME_NAME . 'lastawardlist');
                    if (!$lastaward || $lastrecord['id'] != $lastaward['id'] || $lastrecord['status'] != $lastaward['status']) {
                        $toplist = $awardmodel->getSettlementlist();
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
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
                        $lastaward['id']     = $toplist['id'];
                        $lastaward['top']    = $top;
                        $lastaward['status'] = $lastrecord['status'];
                        $filecache->set(self::GAME_NAME . 'lastawardlist', $lastaward, 60);
                    }
                }

                if (!$last && ($awardmodel->awardWorking() || ($lastrecord['status'] > TGuessJewelTopAward::STATUS_PREPARE && $lastrecord['status'] < TGuessJewelTopAward::STATUS_OVER) )) {
                    $lastround = TGuessJewelRound::getLastResultRound();
                    $award     = $filecache->get(self::GAME_NAME . 'awardlist');
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist($last);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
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
                        $award['top']     = $top;
                        $award['roundid'] = $lastround['roundid'];
                        $award['turnid']  = $lastround['turnid'];
                        $filecache->set(self::GAME_NAME . 'awardlist', $award, 60);
                    }

                    $ret['id']  = date('Ymd');
                    $ret['top'] = $award['top'];
                    $bet        = $awardmodel->getUserBet($userid, $ret['id']);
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
                        $bet = $awardmodel->getUserBet($userid, $lastaward['id']);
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
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    public function actionPay() {
        return array('r' => -2, 'rd' => "停止充值，请转移至Token-G（https://tokeng.io下载GXC钱包）继续您的游戏之旅！谢谢配合！");
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $ret    = array(
                'r'  => 0,
                'rd' => 'ok',
            );
            $userid = $this->get_user_id();
            $crypto = floatval($this->getRequestParam('default', 'crypto', 0));
            $crypto = floor($crypto * 1000) / 1000;
            if ($crypto < 1) {
                return array('r' => -2, 'rd' => "充值额度至少1GXC");
            }
            $ca  = CrystalAsset::getInstance();
            $ret = $ca->harvest($userid, CrystalAsset::HAVEST_TYPE_PAY, $crypto, "GXC");
            switch ($ret['r']) {
                case 0:
                    CUtil::writeLog(__FUNCTION__, 0, "Pay:" . json_encode($ret), microtime(TRUE) - $start, 'info', __METHOD__);
                    return $ret;
                case 99:
                    $ret = array('r' => -2, 'rd' => "连接布洛克城充值超时，请勿连续操作，以防误充值，如有账户对不上，请联系客服协助解决");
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
            $ret    = array(
                'r'  => 0,
                'rd' => 'ok',
            );
            $crypto = floatval($this->getRequestParam('default', 'crypto', 0));
            $crypto = floor($crypto * 1000) / 1000;
            if ($crypto < 1) {
                return array('r' => -2, 'rd' => "提现额小于1，无法提现");
            }
            $userid = $this->get_user_id();

            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WITHDRAW, $userid)) {
                $ret = array('r' => 403, 'rd' => '提现每分钟只允许操作1次');
                return $ret;
            }


            $ca  = CrystalAsset::getInstance();
            $ret = $ca->harvest($userid, CrystalAsset::HAVEST_TYPE_WITHDRAW, $crypto, "GXC");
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
            $ret    = array(
                'r'  => 0,
                'rd' => 'ok',
            );
            $userid = $this->get_user_id();
            $result = TGameUser::getDetailInfo($userid);
            if ($result) {
                return ['r' => 0, 'rd' => "OK", 'userid' => $userid, 'nickname' => $result['nickname'], 'headimg' => isset($result['headimg']) ? $result['headimg'] : ''];
            }
            return ['r' => -1, 'rd' => "Get user info failed"];
        }
        return $ret;
    }

    public function actionGetCode() {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $ret    = array(
                'r'  => 0,
                'rd' => 'ok',
            );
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
            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__ . $userid);
            if (!$lastrecord) {
                $sql        = "select u.roundid as roundid,u.turnid as turnid,u.box1 as box1,u.box2 as box2,u.box3 as box3,u.box4 as box4,"
                        . "u.status as status,u.ctime as ctime,u.income as income,t.start_block as start_block_id,(t.start_block+t.expire_block_no) as end_block_id,"
                        . "(t.start_block+t.expire_block_no+1) as settlement_block_id,t.settlement_block as settlement_block_info,t.resultboxid "
                        . " from " . TGuessJewel::getTableName() . " u," . TGuessJewelRound::tableName() . " t where u.userid={$userid} and t.roundid=u.roundid and t.turnid=u.turnid order by ctime desc limit 100";
                $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                foreach ($lastrecord as $i => $value) {
                    if (isset($value['settlement_block_info'])) {
                        $info = json_decode($value['settlement_block_info'], true);
                        if (isset($info['blockHash'])) {
                            $lastrecord[$i]['crc16'] = CUtil::genCRC($info['blockHash']);
                        }
                    }
                }
                $filecache->set(__METHOD__ . $userid, $lastrecord, 30);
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
            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__);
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
                $filecache->set(__METHOD__, $lastrecord, 30);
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
            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__ . $userid);
            if (!$lastrecord) {
                $time   = time();
                $sql    = "select extint as userid,sum(cost) as sharedaward,ctime from " . TGameJewelFollow::tableName($time) . " where userid={$userid} and extint>0 group by extint";
                $result = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                if ($result && count($result)) {
                    foreach ($result as $i => $value) {
                        $rst['userid']      = $value['userid'];
                        $rst['sharedaward'] = $value['sharedaward'];
                        $rst['month']       = date("Y-m", $value['ctime']);
                        $uid                = $value['userid'];
                        $info               = GXCApi::getUserInfo($uid);
                        $nickname           = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                        $rst['nickname']    = $nickname;
                        $lastrecord[]       = $rst;
                    }
                }
                $time   = strtotime("-1 month", time());
                $sql    = "select extint as userid,sum(cost) as sharedaward,ctime from " . TGameJewelFollow::getTableName($time) . " where userid={$userid} and extint>0 group by extint";
                $result = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                if ($result && count($result)) {
                    foreach ($result as $i => $value) {
                        $rst['userid']      = $value['userid'];
                        $rst['sharedaward'] = $value['sharedaward'];
                        $rst['month']       = date("Y-m", $value['ctime']);
                        $uid                = $value['userid'];
                        $info               = GXCApi::getUserInfo($uid);
                        $nickname           = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                        $rst['nickname']    = $nickname;
                        $lastrecord[]       = $rst;
                    }
                }
                $filecache->set(__METHOD__ . $userid, $lastrecord, 30);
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
            $shareid = floatval($this->getRequestParam('default', 'userid', 0));
            if ($shareid) {
                $userid     = $this->get_user_id();
                $filecache  = Yii::$app->redisCache;
                $lastrecord = $filecache->get(__METHOD__ . $userid . $shareid);
                if (!$lastrecord) {
                    $time       = time();
                    $sql        = "select roundid,turnid,cost,extint as userid,ctime from " . TGameJewelFollow::getTableName($time) . " where userid={$userid} and extint={$shareid} order by ctime desc limit 30";
                    $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                    $time    = strtotime("-1 month", time());
                    $sql     = "select roundid,turnid,cost,extint as userid,ctime from " . TGameJewelFollow::getTableName($time) . " where userid={$userid} and extint={$shareid} order by ctime desc limit 30";
                    $lrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();
                    if ($lrecord && count($lrecord)) {
                        foreach ($lrecord as $id => $value) {
                            $lastrecord[] = $value;
                        }
                    }
                    $filecache->set(__METHOD__ . $userid . $shareid, $lastrecord, 60);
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
        /**
          'roundid' => "int(11) NOT NULL",
          'turnid'  => "int(11) NOT NULL",
          'userid'  => "int(11) NOT NULL",
          'type'    => "int(11) DEFAULT '1'",
          'box1'    => "decimal(20,8) DEFAULT 0  COMMENT 'First box click number'",
          'box2'    => "decimal(20,8) DEFAULT 0 COMMENT 'Second box click number'",
          'box3'    => "decimal(20,8) DEFAULT 0 COMMENT 'Third box click number'",
          'box4'    => "decimal(20,8) DEFAULT 0 COMMENT 'Four box click number'",
          'status'  => "int(3) DEFAULT '0' COMMENT 'Status 0:guessing 1:locked 2:Settlemented and unread 3:game over'",
         */
        $sql   = "select * from " . TGuessJewel::tableName() . " order by ctime desc limit 100;";
        $model = TGuessJewel::getDb()->createCommand($sql)->queryAll();
        return $this->render('list', ['model' => $model]);
    }

}
