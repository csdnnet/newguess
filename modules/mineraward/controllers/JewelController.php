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
                $key     = __METHOD__ . "_reback0322_" . $userid;
                $voucher = $filecache->get($key);
                if (!$voucher) {
                    $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
                    $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
                    $list              = [
                        86983 => 1231.34, 68970 => 545.82, 82282 => 520.54, 66136 => 506.09, 73824 => 327.34, 66957 => 300.716, 92225 => 260.35,
                        89664 => 200.01, 66293 => 190.594, 92030 => 172.579, 77181 => 132.219, 67483 => 115.22, 90049 => 95.384, 67005 => 92.996,
                        86835 => 56.427, 66160 => 52.321, 65966 => 51.5, 69912 => 43, 67243 => 41.99, 71771 => 40.308, 91458 => 34.83, 71754 => 26,
                        89854 => 22.91, 90007 => 22.191, 66114 => 20, 84168 => 19.955, 91294 => 19, 90174 => 17.18, 68253 => 16.807, 67242 => 13.666,
                        73068 => 10.646, 91115 => 10.331, 85008 => 10.012, 73861 => 10, 89655 => 9.702, 92452 => 8.665, 92496 => 7.92, 90423 => 5.5,
                        92552 => 2.56, 67564 => 1.5, 86904 => 1.27, 79774 => 1, 90961 => 1, 68267 => 1, 90894 => 0.8, 87806 => 0.5, 91259 => 0.03
                    ];
                    if (isset($list[$userid])) {
                        $cost         = floor($list[$userid] * 100) / 100;
                        $crystalAsset = CrystalAsset::getInstance();
                        $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                        $ret          = ['r'  => 100, 'rd' => "由于用户鉴权接口对接布洛克城的连接'网络异常'频繁发生，时常无法连接布洛克城用户态验证服务器，导致用户经常被踢出去需要重新授权，甚至经常授权无法通过，对游戏体验造成了非常不好的影响。
经过连续两天加班加点的寻找方法策略，目前已经应用了新的权限验证机制，由于该问题造成的影响，深表歉意！同时，由于20日之前发生频率较低，而20日频率突然升高，权衡利弊决定对3月20日所有有亏损的玩家进行回滚补偿，经统计，应补偿您{$cost}GXC，点击确定查收"];
                        return $ret;
                    }
                }


                $key     = __METHOD__ . "_reback0325_" . $userid;
                $voucher = $filecache->get($key);
                if (!$voucher) {
                    $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
                    $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
                    $list              = [
                        69223 => 3305.821, 66258 => 1812.984, 73824 => 688.05, 65966 => 687.938, 89664 => 605.88,
                        67243 => 319.532, 77415 => 162.652, 90588 => 144.567, 66039 => 119.544, 66632 => 117.941,
                        82601 => 117.751, 67483 => 99, 77181 => 63.619, 91902 => 59.403, 69595 => 53.272, 72750 => 47.5,
                        76962 => 44.529, 92346 => 43.84, 92794 => 41.571, 69560 => 39.25, 90174 => 30.104, 91992 => 24.05,
                        91718 => 19.999, 90941 => 13, 73861 => 10, 65987 => 7.96, 91259 => 6, 80105 => 4.666, 91115 => 4.62,
                        66746 => 4.401, 81422 => 1.18, 67638 => 1, 83650 => 1
                    ];
                    if (isset($list[$userid])) {
                        $cost         = floor($list[$userid] * 100) / 100;
                        $crystalAsset = CrystalAsset::getInstance();
                        $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                        $ret          = ['r' => 100, 'rd' => "3月24日，用户授权系统依然频繁出问题，经排查，为程序逻辑考虑不周，在特殊情况下频繁请求布洛克城用户权限验证引起，由于该问题造成的影响，深表歉意！决定对3月24日10:30-23:00所有有亏损的玩家进行回滚补偿，经统计，应补偿您{$cost}GXC，点击确定查收"];
                        return $ret;
                    }
                }


                $key     = __METHOD__ . "_reback0322_" . $userid;
                $voucher = $filecache->get($key);
                if (!$voucher) {
                    $voucher['expire'] = strtotime(date("Y-m-d") . " 00:00:00");
                    $filecache->set($key, $voucher, 30 * 24 * 60 * 60);
                    $list              = [
                        86983 => 1231.34, 68970 => 545.82, 82282 => 520.54, 66136 => 506.09, 73824 => 327.34, 66957 => 300.716, 92225 => 260.35,
                        89664 => 200.01, 66293 => 190.594, 92030 => 172.579, 77181 => 132.219, 67483 => 115.22, 90049 => 95.384, 67005 => 92.996,
                        86835 => 56.427, 66160 => 52.321, 65966 => 51.5, 69912 => 43, 67243 => 41.99, 71771 => 40.308, 91458 => 34.83, 71754 => 26,
                        89854 => 22.91, 90007 => 22.191, 66114 => 20, 84168 => 19.955, 91294 => 19, 90174 => 17.18, 68253 => 16.807, 67242 => 13.666,
                        73068 => 10.646, 91115 => 10.331, 85008 => 10.012, 73861 => 10, 89655 => 9.702, 92452 => 8.665, 92496 => 7.92, 90423 => 5.5,
                        92552 => 2.56, 67564 => 1.5, 86904 => 1.27, 79774 => 1, 90961 => 1, 68267 => 1, 90894 => 0.8, 87806 => 0.5, 91259 => 0.03
                    ];
                    if (isset($list[$userid])) {
                        $cost         = floor($list[$userid] * 100) / 100;
                        $crystalAsset = CrystalAsset::getInstance();
                        $crystalAsset->harvest($userid, CrystalAsset::HAVEST_TYPE_SHARED_AWARD, $cost);
                        $ret          = ['r'  => 100, 'rd' => "由于用户鉴权接口对接布洛克城的连接'网络异常'频繁发生，时常无法连接布洛克城用户态验证服务器，导致用户经常被踢出去需要重新授权，甚至经常授权无法通过，对游戏体验造成了非常不好的影响。
经过连续两天加班加点的寻找方法策略，目前已经应用了新的权限验证机制，由于该问题造成的影响，深表歉意！同时，由于20日之前发生频率较低，而20日频率突然升高，权衡利弊决定对3月20日所有有亏损的玩家进行回滚补偿，经统计，应补偿您{$cost}GXC，点击确定查收"];
                        return $ret;
                    }
                }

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
