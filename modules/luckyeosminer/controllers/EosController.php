<?php

namespace app\modules\luckyeosminer\controllers;

use Yii;
use app\models\CUtil;
use app\modules\luckyeosminer\components\CGameActiveRecord;
use app\modules\luckyeosminer\models\TGameConfig;
use app\modules\luckyeosminer\models\TGuessJewelRound;
use app\modules\luckyeosminer\models\TGameGuessJewelTotal;
use app\modules\luckyeosminer\models\TGuessJewel;
use app\modules\luckyeosminer\models\TGuessJewelRoundTotal;
use app\modules\luckyeosminer\components\CFrequency;
use app\modules\luckyeosminer\models\CrystalAsset;
use app\modules\luckyeosminer\models\TGameJewelFollow;
use app\modules\luckyeosminer\models\GXCApi;
use app\modules\luckyeosminer\models\TGameUser;

class EosController extends \app\modules\luckyeosminer\components\CMyController
{

    const GAME_NAME = TGuessJewelRound::GAME_NAME;

    public function actionIndex()
    {
        $this->layout = false;
        $server       = new CFrequency();
        $lang         = Yii::$app->language; //$this->getRequestParam('get', 'lang', 'zh-CN');
        $frequency    = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, 111);
        if (!$frequency) {
            return $this->returnJson(4403, "访问过于频繁，请稍后再试", []);
        }

        if (isMobile()) {
            return $this->render('index', ['lang' => $lang]);
        } else {
            return $this->render('mindex', ['lang' => $lang]);
        }
    }

    //个人中心
    public function actionUsercenter()
    {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        if (YII_ENV_DEV) {
            return $this->render('usercenter', ['agent' => $agent]);
        } else {
            return $this->render('usercentermin', ['agent' => $agent]);
        }
    }

    //代金券展示页
    public function actionCoupon()
    {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        if (YII_ENV_DEV) {
            return $this->render('coupon', ['agent' => $agent]);
        } else {
            return $this->render('couponmin', ['agent' => $agent]);
        }
    }

    public function actionClick()
    {
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        $id    = intval($this->getRequestParam('default', 'clickid', 0));
        if (($ret['r'] == 0 || $ret['r'] == -100) && in_array($id, array(1, 2, 3, 4))) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));
            $money   = floatval($this->getRequestParam('default', 'crypto', 0));

            if ($money < 0.5) {
                return $this->returnJson(-1, "投入最低为0.5");
            }

            if ($money > 100) {
                return $this->returnJson(-1, "最高投入为100");
            }

            try {
                $account    = $this->get_user_id();
                $sql        = "select status,start_block,expire_block_no,cost from " . TGuessJewelRound::getTableName() . " where roundid=:roundid AND turnid=:turnid";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $command->bindParam(":roundid", $roundid);
                $command->bindParam(":turnid", $turnid);
                $guessJewel = $command->queryOne();

                $bldid = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance();
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND account=:account";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $command->bindParam(":roundid", $roundid);
                    $command->bindParam(":turnid", $turnid);
                    $command->bindParam(":account", $account);
                    $comresult = $command->queryOne();
                    $money     = floor($money * 10000) / 10000;
                    $cost      = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
                        if (floatval($comresult["box{$id}"]) + $money > 100) {
                            return $this->returnJson(-1, "单局每个矿石最高投入为100");
                        }
                    }

                    $consumeresult = $crystalAsset->harvest($account, CrystalAsset::HAVEST_TYPE_PUT, $money);
                    if ($consumeresult['r'] == 0) {
                        TGameJewelFollow::saveFollow($roundid, $turnid, $account, $cost, TGameJewelFollow::TYPE_BET,
                                                     isset($consumeresult['orderid']) ? $consumeresult['orderid'] : '');
                        if (!!$comresult && $comresult['status'] == $status) {
                            $comresult["box{$id}"] = floatval($comresult["box{$id}"]) + $money;
                            $sql                   = "update " . TGuessJewel::getTableName() . " set box{$id}=box{$id}+{$money}  where roundid=:roundid AND turnid=:turnid AND account=:account";
                            $command               = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(":roundid", $roundid);
                            $command->bindParam(":turnid", $turnid);
                            $command->bindParam(":account", $account);
                            $result                = $command->execute();
                            if ($result) {
                                $ret = [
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
                                . "(roundid, turnid, account, box1, box2, box3, box4, status, ctime)
                                         value(:roundid, :turnid, :account, :box1, :box2, :box3, :box4, :status, :ctime)
                                         ON DUPLICATE KEY UPDATE  box{$id}=box{$id}+{$money}";
                            $command   = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(':roundid', $roundid);
                            $command->bindParam(':turnid', $turnid);
                            $command->bindParam(':account', $account);
                            $command->bindParam(':box1', $box[1]);
                            $command->bindParam(':box2', $box[2]);
                            $command->bindParam(':box3', $box[3]);
                            $command->bindParam(':box4', $box[4]);
                            $command->bindParam(':status', $status);
                            $command->bindParam(':ctime', $time);
                            $comresult = $command->execute();
                            if ($comresult) {
                                $status  = TGuessJewel::STATUS_GUESSING;
                                $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND account=:account";
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(":roundid", $roundid);
                                $command->bindParam(":turnid", $turnid);
                                $command->bindParam(":account", $account);
                                $result  = $command->queryOne();
                                $ret     = [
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
<<<<<<< HEAD
                                switch (intval($comresult['status'])) {
                                    case TGuessJewelRound::STATUS_GUESSING:
                                        {
=======
                                switch(intval($comresult['status'])) {
                                    case TGuessJewelRound::STATUS_GUESSING: {
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                                            $ret = ['r' => 1, 'rd' => '游戏已经结束'];
                                            break;
                                        }
                                    case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING:
                                        {
                                            $ret = ['r' => 2, 'rd' => '正在开矿，停止购买'];
                                            break;
                                        }
                                    case TGuessJewelRound::STATUS_GAME_SETTLEMENTED:
                                    case TGuessJewelRound::STATUS_GAME_STATISED:
                                    case TGuessJewelRound::STATUS_GAME_OVER:
                                        {
                                            $ret = ['r' => 3, 'rd' => '本局已经结束'];
                                            break;
                                        }
                                    default:
                                        $ret = ['r' => 99, 'rd' => '网络异常3，请稍候再试'];
                                }
                            }
                        }
                    } else {
                        switch($consumeresult['r']) {
                            case 104:
                                $ret = array('r' => -2, 'rd' => "余额不足");
                            case 105:
                                $ret = array('r' => -3, 'rd' => "提现异常，请联系客服");
                            case 106:
                                $ret = array('r' => -4, 'rd' => "资产更新异常，请联系客服");
                            default:
                                $ret = array('r' => -5, 'rd' => '操作失败:' . $consumeresult['rd']);
                        }
                    }

                    if ($ret['r'] === 0) {
                        $ret['turn'] = $this->getTurn($roundid, $turnid, false); //turn
                    }
                } else {
                    if ($guessJewel) {
<<<<<<< HEAD
                        switch (intval($guessJewel['status'])) {
                            case TGuessJewelRound::STATUS_GUESSING:
                                {
=======
                        switch(intval($guessJewel['status'])) {
                            case TGuessJewelRound::STATUS_GUESSING: {
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                                    $ret = array('r' => 1, 'rd' => '本局已经结束');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING:
                                {
                                    $ret = array('r' => 2, 'rd' => '正在开矿，停止购买');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            case TGuessJewelRound::STATUS_GAME_SETTLEMENTED:
                            case TGuessJewelRound::STATUS_GAME_STATISED:
                            case TGuessJewelRound::STATUS_GAME_OVER:
                                {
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
<<<<<<< HEAD
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常5，请稍候再试');
            }
        }
        if ((microtime(true) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(true) - $start, 'warning', __METHOD__);
=======
            } catch(Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()),
                                                                                 microtime(TRUE) - $start, 'error',
                                                                                           __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常5，请稍候再试');
            }
        }
        if ((microtime(TRUE) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(TRUE) - $start, 'warning',
                                                                                         __METHOD__);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    public function actionClicks()
    {
        $start = microtime(true);
        $time  = time();
        $ret   = $this->authCheck(self::GAME_NAME);
        $id1   = floatval($this->getRequestParam('default', 'click1', 0));
        $id2   = floatval($this->getRequestParam('default', 'click2', 0));
        $id3   = floatval($this->getRequestParam('default', 'click3', 0));
        $id4   = floatval($this->getRequestParam('default', 'click4', 0));
        if (($id1 > 0 && $id1 < 0.5) || ($id2 > 0 && $id2 < 0.5) || ($id3 > 0 && $id3 < 0.5) || ($id4 > 0 && $id4 < 0.5)) {
            return $this->returnJson(-1, "投入最低为0.5");
        }
        if (($id1 > 100) || ($id2 > 100) || ($id3 > 100) || ($id4 > 100)) {
            return $this->returnJson(-1, "最高投入为100");
        }

        if ($ret['r'] == 0) {
            $roundid = intval($this->getRequestParam('default', 'roundid', 0));
            $turnid  = intval($this->getRequestParam('default', 'turnid', 0));

            try {
                $account    = $this->get_user_id();
                $sql        = "select status,start_block,expire_block_no,cost from " . TGuessJewelRound::getTableName() . " where roundid=:roundid AND turnid=:turnid";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $command->bindParam(":roundid", $roundid);
                $command->bindParam(":turnid", $turnid);
                $guessJewel = $command->queryOne();

                $bldid = $this->getBlockId();

                $crystalAsset = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS,
                                                          CrystalAsset::OSS_CRYSTAL_PAY_CRYSTAL);
                if ($guessJewel && ($guessJewel['start_block'] + $guessJewel['expire_block_no']) > $bldid && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
                    $status    = TGuessJewel::STATUS_GUESSING;
                    $sql       = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND account=:account";
                    $command   = TGuessJewel::getDb()->createCommand($sql);
                    $command->bindParam(":roundid", $roundid);
                    $command->bindParam(":turnid", $turnid);
                    $command->bindParam(":account", $account);
                    $comresult = $command->queryOne();

                    $id1 = floor(($id1) * 10000) / 10000;
                    $id2 = floor(($id2) * 10000) / 10000;
                    $id3 = floor(($id3) * 10000) / 10000;
                    $id4 = floor(($id4) * 10000) / 10000;

                    $money = floor(($id1 + $id2 + $id3 + $id4) * 10000) / 10000;
                    $cost  = 0 - $money;

                    if (!!$comresult && $comresult['status'] == $status) {
<<<<<<< HEAD
                        if (
                            (floatval($comresult["box1"]) + $id1 > 100) || (floatval($comresult["box2"]) + $id2 > 100) || (floatval($comresult["box3"]) + $id3 > 100) || floatval($comresult["box4"]) + $id4 > 100
                        ) {
=======
                        if ((floatval($comresult["box1"]) + $id1 > 100) || (floatval($comresult["box2"]) + $id2 > 100) || (floatval($comresult["box3"]) + $id3 > 100) || floatval($comresult["box4"]) + $id4 > 100) {
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                            return $this->returnJson(-1, "单局每个矿石最高投入为100");
                        }
                    }

                    $consumeresult = $crystalAsset->harvest($account, CrystalAsset::HAVEST_TYPE_PUT, $money);
                    if ($consumeresult['r'] == 0) {
                        TGameJewelFollow::saveFollow($roundid, $turnid, $account, $cost, TGameJewelFollow::TYPE_BET,
                                                     isset($consumeresult['orderid']) ? $consumeresult['orderid'] : '');
                        if (!!$comresult && $comresult['status'] == $status) {
                            $comresult["box1"] = floatval($comresult["box1"]) + $id1;
                            $comresult["box2"] = floatval($comresult["box2"]) + $id2;
                            $comresult["box3"] = floatval($comresult["box3"]) + $id3;
                            $comresult["box4"] = floatval($comresult["box4"]) + $id4;
                            $sql               = "update " . TGuessJewel::getTableName() . " set box1=box1+{$id1},box2=box2+{$id2},box3=box3+{$id3},box4=box4+{$id4}  where roundid=:roundid AND turnid=:turnid AND account=:account";
                            $command           = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(":roundid", $roundid);
                            $command->bindParam(":turnid", $turnid);
                            $command->bindParam(":account", $account);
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
                                . "(roundid, turnid, account, box1, box2, box3, box4, status, ctime)
                                         value(:roundid, :turnid, :account, :box1, :box2, :box3, :box4, :status, :ctime)
                                         ON DUPLICATE KEY UPDATE  box1=box1+{$id1},box2=box2+{$id2},box3=box3+{$id3},box4=box4+{$id4}";
                            $command   = TGuessJewel::getDb()->createCommand($sql);
                            $command->bindParam(':roundid', $roundid);
                            $command->bindParam(':turnid', $turnid);
                            $command->bindParam(':account', $account);
                            $command->bindParam(':box1', $box[1]);
                            $command->bindParam(':box2', $box[2]);
                            $command->bindParam(':box3', $box[3]);
                            $command->bindParam(':box4', $box[4]);
                            $command->bindParam(':status', $status);
                            $command->bindParam(':ctime', $time);
                            $comresult = $command->execute();
                            if ($comresult) {
                                $status  = TGuessJewel::STATUS_GUESSING;
                                $sql     = "select * from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid AND account=:account";
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(":roundid", $roundid);
                                $command->bindParam(":turnid", $turnid);
                                $command->bindParam(":account", $account);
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
<<<<<<< HEAD
                                switch (intval($comresult['status'])) {
                                    case TGuessJewelRound::STATUS_GUESSING:
                                        {
=======
                                switch(intval($comresult['status'])) {
                                    case TGuessJewelRound::STATUS_GUESSING: {
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                                            $ret = ['r' => 1, 'rd' => '游戏已经结束'];
                                            break;
                                        }
                                    case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING:
                                        {
                                            $ret = ['r' => 2, 'rd' => '正在开矿，停止购买'];
                                            break;
                                        }
                                    case TGuessJewelRound::STATUS_GAME_SETTLEMENTED:
                                    case TGuessJewelRound::STATUS_GAME_STATISED:
                                    case TGuessJewelRound::STATUS_GAME_OVER:
                                        {
                                            $ret = ['r' => 3, 'rd' => '本局已经结束'];
                                            break;
                                        }
                                    default:
                                        $ret = ['r' => 99, 'rd' => '网络异常3，请稍候再试'];
                                }
                            }
                        }
                    } else {
                        switch($consumeresult['r']) {
                            case 104:
                                $ret = array('r' => -2, 'rd' => "余额不足");
                            case 105:
                                $ret = array('r' => -3, 'rd' => "提现异常，请联系客服");
                            case 106:
                                $ret = array('r' => -4, 'rd' => "资产更新异常，请联系客服");
                            default:
                                $ret = array('r' => -5, 'rd' => '操作失败:' . $consumeresult['rd']);
                        }
                    }

                    if ($ret['r'] === 0) {
                        $ret['turn'] = $this->getTurn($roundid, $turnid, false); //turn
                    }
                } else {
                    if ($guessJewel) {
<<<<<<< HEAD
                        switch (intval($guessJewel['status'])) {
                            case TGuessJewelRound::STATUS_GUESSING:
                                {
=======
                        switch(intval($guessJewel['status'])) {
                            case TGuessJewelRound::STATUS_GUESSING: {
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                                    $ret = array('r' => 1, 'rd' => '本局已经结束');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING:
                                {
                                    $ret = array('r' => 2, 'rd' => '正在开矿，停止购买');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
                            case TGuessJewelRound::STATUS_GAME_SETTLEMENTED:
                            case TGuessJewelRound::STATUS_GAME_STATISED:
                            case TGuessJewelRound::STATUS_GAME_OVER:
                                {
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
<<<<<<< HEAD
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常5，请稍候再试');
            }
        }
        if ((microtime(true) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(true) - $start, 'warning', __METHOD__);
=======
            } catch(Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()),
                                                                                 microtime(TRUE) - $start, 'error',
                                                                                           __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常5，请稍候再试');
            }
        }
        if ((microtime(TRUE) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(TRUE) - $start, 'warning',
                                                                                         __METHOD__);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
        }

        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    public function getRoundList($rid, $status)
    {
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
                    foreach($resultarray as $i => $item) {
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
                        foreach($resultarray as $i => $item) {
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
    public function actionInfo()
    {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $ret       = array();
            $account   = $this->get_account();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL, $account);
            if (!$frequency) {
                return $this->returnJson(4403, "访问过于频繁，请稍后再试");
            }

            try {
                $filecache = Yii::$app->redisCache;
                $comresult = TGuessJewelRound::getLastResultRound();

                if ($comresult && isset($comresult['roundid'])) {
                    $status = intval($comresult['status']);
                    $tid    = $comresult['turnid'];
                    $rid    = $comresult['roundid'];

                    $guessjewelconfig = $filecache->get(self::GAME_NAME . 'config');
                    if (!$guessjewelconfig) {
                        $gamename         = self::GAME_NAME;
                        $sql              = "select status,income from " . TGameConfig::tableName() . " WHERE trim(name)=:name";
                        $command          = TGameConfig::getDb()->createCommand($sql);
                        $command->bindParam(":name", $gamename);
                        $guessjewelconfig = $command->queryOne();
                        $filecache->set(self::GAME_NAME . 'config', $guessjewelconfig, 1);
                    }

                    if ($status == TGuessJewelRound::STATUS_GAME_OVER) {
                        if (!$guessjewelconfig || !$guessjewelconfig['status']) {
                            $ret['r']  = -2;
                            $ret['rd'] = "系统正在维护";
                        } else {
                            $ret['r']  = -2;
                            $ret['rd'] = "游戏暂时停止，请等待...";
                        }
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
                            'top'       => $this->getToplist($account, $rid, $tid, 2),
                            'round'     => $this->getRoundList($rid, $status),
                            'status'    => $status,
                            'chess'     => intval($lastsult['resultboxid'])
                        );

                        $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where roundid=:roundid and turnid=:turnid and account=:account";
                        $command  = TGuessJewel::getDb()->createCommand($sql);
                        $command->bindParam(":roundid", $rid);
                        $command->bindParam(":turnid", $tid);
                        $command->bindParam(":account", $account);
                        $myresult = $command->queryOne();
                        //我的得奖
                        if ($status > TGuessJewelRound::STATUS_GAME_SETTLEMENTED || $status < TGuessJewelRound::STATUS_GUESSING) {
                            $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where roundid=:roundid and turnid=:turnid and account=:account";
                            $command  = TGuessJewel::getDb()->createCommand($sql);
                            $roundid  = $lastsult['roundid'];
                            $turnid   = $lastsult['turnid'];
                            $command->bindParam(":roundid", $roundid);
                            $command->bindParam(":turnid", $turnid);
                            $command->bindParam(":account", $account);
                            $myresult = $command->queryOne();

                            $myget     = ($myresult && $lastsult['resultboxid']) ?
                                floatval($myresult["box{$lastsult['resultboxid']}"]) * $lastsult["resultmul"] : 0;
                            $ret['my'] = floor($myget * 10000) / 10000;

                            if ($myresult['status'] == TGuessJewel::STATUS_UNREAD_BY_USER) {
                                $sql     = "update  " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_GAME_OVER . " where roundid=:roundid AND turnid=:turnid AND account=:account AND status=" . TGuessJewel::STATUS_UNREAD_BY_USER;
                                $command = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(":roundid", $rid);
                                $command->bindParam(":turnid", $tid);
                                $command->bindParam(":account", $account);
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

                        $bldid             = $this->getBlockId();
                        $ret['block_info'] = [
                            'blockid'               => $bldid,
                            'start_blockid'         => $lastsult['start_block'] ? intval($lastsult['start_block']) : 0,
                            'end_block'             => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no'])
                                : 0,
                            'settlement_block'      => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM)
                                : 0,
                            'settlement_block_info' => ($lastsult['settlement_block']),
                        ];

                        $ret['turn'] = $this->getTurn($rid, $tid, true); //本轮所有人投入情况
                        $ret['pool'] = $this->eosservice->getBalance("luckyminers1");; //$guessjewelconfig ? $guessjewelconfig['income'] : 0;
                        $ret['r']    = 0;
                        $ret['rd']   = "OK";
                    }
                } else {
                    $ret['r']  = 99;
                    $ret['rd'] = "网络异常，请稍候再试";
<<<<<<< HEAD
                    CUtil::writeLog(__FUNCTION__, 0, "DB Error:" . json_encode($ret) . " \t No roundid or turnid data!", microtime(true) - $start, 'error', __METHOD__);
                }
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        if ($ret['r'] != 0 || (microtime(true) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(true) - $start, 'warning', __METHOD__);
=======
                    CUtil::writeLog(__FUNCTION__, 0, "DB Error:" . json_encode($ret) . " \t No roundid or turnid data!",
                                                                               microtime(TRUE) - $start, 'error',
                                                                                         __METHOD__);
                }
            } catch(Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()),
                                                                                 microtime(TRUE) - $start, 'error',
                                                                                           __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        if ($ret['r'] != 0 || (microtime(TRUE) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(TRUE) - $start, 'warning',
                                                                                         __METHOD__);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    public function actionBlockId()
    {
        $service        = new \app\models\EOSBlockService();
        $bldid          = $service->getFreshBlockId();
        $ret['r']       = 0;
        $ret['rd']      = "OK";
        $ret['blockid'] = $bldid;
        $code           = isset($ret['r']) ? $ret['r'] : 0;
        $message        = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 获取某局统计下注汇总
     * @param type $roundid
     * @param type $turnid
     * @param type $cache
     * @return type
     */
    protected function getTurn($roundid, $turnid, $cache = true)
    {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'turn_' . $roundid . $turnid;
        if ($cache) {
            $turn = $filecache->get($key);
        } else {
            $turn = false;
        }

        if (!$turn || !$cache) {
            $sql     = "select SUM(box1) AS box1sum, SUM(box2)  AS box2sum , SUM(box3) AS box3sum, SUM(box4) AS box4sum "
                . "from " . TGuessJewel::getTableName() . " where roundid=:roundid AND turnid=:turnid";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $command->bindParam(":roundid", $roundid);
            $command->bindParam(":turnid", $turnid);
            $result  = $command->queryOne();

            $turn = $result ?
<<<<<<< HEAD
                ['1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']), '4' => floatval($result['box4sum'])] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
=======
                    ['1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']),
                '4' => floatval($result['box4sum'])] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
            $filecache->set($key, $turn, 2); //两秒刷新一次本轮结果
        }
        return $turn;
    }

    /**
     * 获取某轮统计
     * @param type $roundid
     * @return int
     */
    protected function getRoundResultStatic($roundid)
    {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'round_statis_' . $roundid;
        $result    = $filecache->get($key);
        $fresh     = false;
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
                    foreach($lastroundresult as $i => $item) {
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
    protected function getLastResultRound()
    {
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
     * @param type $account
     * @param type $roundid
     * @param type $turnid
     * @param type $status
     * @param type $num
     * @return type
     */
    protected function getToplist($account, $roundid, $turnid, $num = 2)
    {
        $top   = [];
        $round = TGuessJewelRound::getRound($roundid, $turnid);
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
                    foreach($toplist as $key => $item) {
                        if ($item["box"] > 0) {
                            $top['minerid'][] = $item['account'];
                            $top['god']       = floor(floatval($item["box"]) * intval($round["resultmul"]) * 10000) / 10000;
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

                $sql       = "select account,box{$round['resultboxid']} from " . TGuessJewel::getTableName()
                    . " where roundid={$r} AND turnid={$t} AND box{$round['resultboxid']} ={$maxid} ";
                $command   = TGuessJewel::getDb()->createCommand($sql);
                $topresult = $command->queryAll();
                if ($topresult && count($topresult) > 0) {
                    foreach($topresult as $key => $item) {
                        if ($item["box{$round['resultboxid']}"] > 0) {
                            $top['minerid'][] = $item['account'];;
                            $count            = $item["box{$round['resultboxid']}"];
                            $top['god']       = floor(floatval($count) * intval($round["resultmul"]) * 10000) / 10000;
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
            foreach($top['minerid'] as $id => $value) {
                if ($value == $account) {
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
    protected function exchangeFunc($inparam)
    {
        $param = floatval($inparam);
        if ($param < 1)
<<<<<<< HEAD
        return 0;
        return intval(pow(3, log($param, 2) - log($param, 7) - log($param, 8)) - pow(2, log($param, 2) - log($param, 7) - log($param, 8)) + 3000);
=======
            return 0;
        return intval(pow(3, log($param, 2) - log($param, 7) - log($param, 8)) - pow(2,
                                                                                     log($param, 2) - log($param, 7) - log($param,
                                                                                                                           8)) + 3000);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
    }

    public function actionCrypto()
    {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);

        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    public function actionAwardstatus()
    {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $account = $this->get_account();
            $server  = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $account)) {
                return $this->returnJson(403, '访问过于频繁，请稍后再试');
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
                if (($awardmodel->awardWorking() || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT)) {
                    $ret['myid'] = $account;
                    $ret['my']   = intval($this->exchangeFunc($awardmodel->getUserSilver($account)));
                    $left        = $awardmodel->awardLefttime();
                    $lefttime    = ($left && isset($left['working']) && $left['working'] == 1) ? intval($left['left']) : 0;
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
                    $ret['status'] = -1; //活动进行中
                }
                $ret['id'] = date('Ymd');
<<<<<<< HEAD
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
=======
            } catch(Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()),
                                                                                 microtime(TRUE) - $start, 'error',
                                                                                           __METHOD__);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    public function actionAwardlist()
    {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $account = $this->get_account();
            $server  = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $account)) {
                return $this->returnJson(403, '访问过于频繁，请稍后再试');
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
                if ($working || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT) {
                    $lastround = TGuessJewelRound::getLastResultRound();
                    $award     = $filecache->get(self::GAME_NAME . 'awardlist');
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist(false);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'],
                                                                                                      true);
                            if ($list && is_array($list) && count($list)) {
                                foreach($list as $rank => $user) {
                                    if (!isset($user['luck']) || $user['luck'] == 0) {
                                        $top[] = array('rank' => $rank + 1, 'minerid' => $user['minerid'], 'income' => floatval($this->exchangeFunc($user['income'])),
                                            'will' => $user['will']);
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
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'],
                                                                                                      true);
                            if ($list && is_array($list) && count($list)) {
                                foreach($list as $rank => $user) {
                                    $top[] = array('rank' => isset($user['rank']) ? $user['rank'] : 0, 'minerid' => $user['minerid'],
                                        'income' => intval($this->exchangeFunc($user['income'])), 'award' => isset($user['award'])
                                            ? $user['award'] : 0);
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
                $my      = $dbcache->get(self::GAME_NAME . "_{$account}_my");
                if (!$my || !isset($my[$award['id']])) {
                    $mye = intval($this->exchangeFunc($awardmodel->getUserSilver($account, $award['id'])));
                    if ($mye > 0) {
                        $my[$award['id']] = $mye;
                        $dbcache->set(self::GAME_NAME . "_{$account}_my", $my, $working ? 30 : 3600);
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
                    'myid'   => TUser::getMinerIDByUserid($account),
                    'left'   => $lefttime
                );
<<<<<<< HEAD
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
=======
            } catch(Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()),
                                                                                 microtime(TRUE) - $start, 'error',
                                                                                           __METHOD__);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    public function actionAward()
    {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $account = $this->get_account();
            $server  = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $account)) {
                $ret = array('r' => 403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $last       = intval($this->getRequestParam('default', 'last', 0));
                $filecache  = Yii::$app->redisCache;
                $awardmodel = \app\modules\luckyeosminer\models\TGuessJewelTopAward::model();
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
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'],
                                                                                                      true);
                            if ($list && is_array($list) && count($list)) {
                                foreach($list as $rank => $user) {
                                    $top[] = array('rank' => isset($user['rank']) ? $user['rank'] : 0, 'minerid' => $user['minerid'],
                                        'income' => intval($this->exchangeFunc($user['income'])), 'award' => isset($user['award'])
                                            ? $user['award'] : 0);
                                }
                            }
                        }
                        $lastaward['id']     = $toplist['id'];
                        $lastaward['top']    = $top;
                        $lastaward['status'] = $lastrecord['status'];
                        $filecache->set(self::GAME_NAME . 'lastawardlist', $lastaward, 60);
                    }
                }

                if (!$last && ($awardmodel->awardWorking() || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT)) {
                    $lastround = TGuessJewelRound::getLastResultRound();
                    $award     = $filecache->get(self::GAME_NAME . 'awardlist');
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist($last);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'],
                                                                                                      true);
                            if ($list && is_array($list) && count($list)) {
                                foreach($list as $rank => $user) {
                                    if (!isset($user['luck']) || $user['luck'] == 0) {
                                        $top[] = array('rank' => $rank + 1, 'minerid' => $user['minerid'], 'income' => intval($this->exchangeFunc($user['income'])),
                                            'will' => $user['will']);
                                    }
                                }
                            }
                        }
                        $award['top']     = $top;
                        $award['roundid'] = $lastround['roundid'];
                        $award['turnid']  = $lastround['turnid'];
                        $filecache->set(self::GAME_NAME . 'awardlist', $award, 60);
                    }
                    $ret['myid'] = TUser::getMinerIDByUserid($account);
                    $ret['top']  = $award['top'];
                    $ret['my']   = intval($this->exchangeFunc($awardmodel->getUserSilver($account)));
                    $left        = $awardmodel->awardLefttime();
                    $lefttime    = ($left && isset($left['working']) && $left['working'] == 1) ? intval($left['left']) : 0;
                    if ($lefttime < 0) {
                        $ret['left']   = (180 + $lefttime) > 0 ? (180 + $lefttime) : 0;
                        $ret['status'] = 2; //等待结算
                    } else {
                        $ret['left']   = $lefttime;
                        $ret['status'] = 1; //活动进行中
                    }
                    $ret['id'] = date('Ymd');
                } elseif ($last) {
                    $working     = $awardmodel->awardWorking();
                    $ret['myid'] = TUser::getMinerIDByUserid($account);
                    $ret['top']  = $lastaward['top'];
                    $ret['id']   = $lastaward['id'];
                    $dbcache     = Yii::$app->redisCache;
                    $my          = $dbcache->get(self::GAME_NAME . "_{$account}_my");
                    if (!$my) {
                        $my = intval($this->exchangeFunc($awardmodel->getUserSilver($account, $lastaward['id'])));
                        $dbcache->set(self::GAME_NAME . "_{$account}_my", $my, $working ? 30 : 3600);
                    }
                    $ret['my']   = $my;
                    $left        = $working ? 0 : $awardmodel->awardLefttime();
                    $ret['left'] = ($left && isset($left['left'])) ? intval($left['left']) : 0;
                } else {
                    $working   = $awardmodel->awardWorking();
                    $left      = $working ? 0 : $awardmodel->awardLefttime();
                    $ret       = array('r' => -1, 'rd' => '未到活动时间', 'left' => ($left && isset($left['left']) ? intval($left['left'])
                            : 0));
                    $ret['id'] = date('Ymd');
                }
<<<<<<< HEAD
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
=======
            } catch(Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()),
                                                                                 microtime(TRUE) - $start, 'error',
                                                                                           __METHOD__);
>>>>>>> 128474612545030d5a3f0fc02cedaeb62b53743f
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    public function actionGetCode()
    {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $account = $this->get_account();
            $code    = TGameUser::getSharedCodeByAccount($account);
            if ($code) {
                return $this->returnJson(0, "OK", ['code' => $code]);
            }
            return $this->returnJson(-1, "Get share code failed", []);
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 获取历史投返记录
     * @return type
     */
    public function actionUserHistory()
    {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $account    = $this->get_account();
            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__ . $account);
            if (!$lastrecord) {
                $sql        = "select u.roundid as roundid,u.turnid as turnid,u.box1 as box1,u.box2 as box2,u.box3 as box3,u.box4 as box4,"
                    . "u.status as status,u.ctime as ctime,u.income as income,t.start_block as start_block_id,(t.start_block+t.expire_block_no) as end_block_id,"
                    . "(t.start_block+t.expire_block_no+1) as settlement_block_id,t.settlement_block as settlement_block_info,t.resultboxid "
                    . " from " . TGuessJewel::getTableName() . " u," . TGuessJewelRound::tableName() . " t where u.account=:account and t.roundid=u.roundid and t.turnid=u.turnid order by ctime desc limit 100";
                $command    = TGuessJewel::getDb()->createCommand($sql);
                $command->bindParam(":account", $account);
                $lastrecord = $command->queryAll();
                foreach($lastrecord as $i => $value) {
                    if (isset($value['settlement_block_info'])) {
                        $info = json_decode($value['settlement_block_info'], true);
                        if (isset($info['blockHash'])) {
                            $lastrecord[$i]['crc16'] = CUtil::genCRC($info['blockHash']);
                        }
                    }
                }
                $filecache->set(__METHOD__ . $account, $lastrecord, 30);
            }
            $ret = ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 获取历史投返记录
     * @return type
     */
    public function actionHistory()
    {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $begin = floatval($this->getRequestParam('default', 'begin', 0));
            $size  = floatval($this->getRequestParam('default', 'size', 0));

            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__);
            if (!$lastrecord) {
                $sql        = "select roundid,turnid,start_block as start_block_id,start_block+expire_block_no as end_block_id,"
                    . "start_block+expire_block_no+1 as settlement_block_id,settlement_block as settlement_block_info,resultboxid,status,resultmul from "
                    . TGuessJewelRound::getTableName() . " where status>" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING . " order by ctime desc limit 100";
                $lastrecord = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
                foreach($lastrecord as $i => $value) {
                    if (isset($value['settlement_block_info'])) {
                        $info = json_decode($value['settlement_block_info'], true);
                        if (isset($info['blockHash'])) {
                            $lastrecord[$i]['crc16'] = CUtil::genCRC($info['blockHash']);
                        }
                    }
                }
                $filecache->set(__METHOD__, $lastrecord, 30);
            }
            $ret = ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 
     * 获取邀请人奖励记录
     * @return type
     */
    public function actionSharedHistory()
    {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $account    = $this->get_account();
            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__ . $account);
            if (!$lastrecord) {
                $sql     = "select shared as account,sum(cost) as sharedaward,ctime from " . TGameJewelFollow::tableName(time()) . " where account=:account and shared>'' group by shared";
                $command = TGuessJewel::getDb()->createCommand($sql);
                $command->bindParam(":account", $account);
                $result  = $command->queryAll();

                if ($result) {
                    foreach($result as $i => $value) {
                        $rst['account']     = $value['account'];
                        $rst['sharedaward'] = $value['sharedaward'];
                        $rst['month']       = date("Y-m", $value['ctime']);
                        $lastrecord[]       = $rst;
                    }
                }
                $time    = strtotime("-1 month", time());
                $sql     = "select shared as account,sum(cost) as sharedaward,ctime from " . TGameJewelFollow::getTableName($time) . " where account=:account and shared<>'' group by extint";
                $command = TGuessJewel::getDb()->createCommand($sql);
                $command->bindParam(":account", $account);
                $result  = $command->queryAll();
                if ($result) {
                    foreach($result as $i => $value) {
                        $rst['account']     = $value['account'];
                        $rst['sharedaward'] = $value['sharedaward'];
                        $rst['month']       = date("Y-m", $value['ctime']);
                        $lastrecord[]       = $rst;
                    }
                }
                $filecache->set(__METHOD__ . $account, $lastrecord, 30);
            }
            $ret = ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * 获取邀请人奖励对应某一个被邀请人记录详细
     * @return type
     */
    public function actionSharedDetailHistory()
    {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $shared = strval($this->getRequestParam('default', 'account', 0));
            if ($shareid) {
                $account    = $this->get_account();
                $filecache  = Yii::$app->redisCache;
                $key        = __METHOD__ . "_" . $account . "_" . $shared;
                $lastrecord = $filecache->get($key);
                if (!$lastrecord) {
                    $time       = time();
                    $sql        = "select roundid,turnid,cost,shared as account,ctime from " . TGameJewelFollow::getTableName($time) . " where account=:account and shared=:shared order by ctime desc limit 30";
                    $command    = TGuessJewel::getDb()->createCommand($sql);
                    $command->bindParam(":account", $account);
                    $command->bindParam(":shared", $shared);
                    $lastrecord = $command->queryAll();

                    $time    = strtotime("-1 month", time());
                    $sql     = "select roundid,turnid,cost,shared as account,ctime from " . TGameJewelFollow::getTableName($time) . " where account=:account and shared=:shared order by ctime desc limit 30";
                    $command = TGuessJewel::getDb()->createCommand($sql);
                    $command->bindParam(":account", $account);
                    $command->bindParam(":shared", $shared);
                    $lrecord = $command->queryAll();
                    if ($lrecord) {
                        foreach($lrecord as $id => $value) {
                            $lastrecord[] = $value;
                        }
                    }
                    $filecache->set($key, $lastrecord, 60);
                }
                $ret = ['r' => 0, 'rd' => "OK", 'history' => $lastrecord];
            }
            $ret = ['r' => 0, 'rd' => "OK", 'history' => []];
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * CRC16算法
     * @return type
     */
    public function actionCrc16()
    {
        $ret = $this->authCheck(self::GAME_NAME);
        if (($ret['r'] == 0)) {
            $ip        = Yii::$app->request->userIP;
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_EXTINFO_CALL, $ip);
            if (!$frequency) {
                return $this->returnJson(4403, "访问过于频繁，请稍后再试");
            }

            $hash = strval($this->getRequestParam('default', 'hash', ""));
            $r    = CUtil::genCRC($hash);
            $ret  = ['r' => 0, 'rd' => "OK", 'data' => ['crc16' => $r]];
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

    /**
     * CRC16算法
     * @return type
     */
    public function actionList()
    {
        $cache = Yii::$app->cache;
        /**
          'roundid' => "int(11) NOT NULL",
          'turnid'  => "int(11) NOT NULL",
          'account'  => "int(11) NOT NULL",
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

    /*移动端判断*/
    function isMobile()
    {
        // 如果有HTTP_X_WAP_PROFILE则一定是移动设备
        if (isset($_SERVER['HTTP_X_WAP_PROFILE'])) {
            return true;
        }
        // 如果via信息含有wap则一定是移动设备,部分服务商会屏蔽该信息
        if (isset($_SERVER['HTTP_VIA'])) {
            // 找不到为flase,否则为true
            return stristr($_SERVER['HTTP_VIA'], "wap") ? true : false;
        }
        // 脑残法，判断手机发送的客户端标志,兼容性有待提高
        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $clientkeywords = array(
                'nokia', 'sony', 'ericsson', 'mot', 'samsung', 'htc', 'sgh', 'lg', 'sharp', 'sie-', 'philips',
                'panasonic', 'alcatel', 'lenovo', 'iphone', 'ipod', 'blackberry', 'meizu', 'android', 'netfront',
                'symbian', 'ucweb', 'windowsce', 'palm', 'operamini', 'operamobi', 'openwave', 'nexusone', 'cldc', 'midp', 'wap', 'mobile'
            );
            // 从HTTP_USER_AGENT中查找手机浏览器的关键字
            if (preg_match("/(" . implode('|', $clientkeywords) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT']))) {
                return true;
            }
        }
        // 协议法，因为有可能不准确，放到最后判断
        if (isset($_SERVER['HTTP_ACCEPT'])) {
            // 如果只支持wml并且不支持html那一定是移动设备
            // 如果支持wml和html但是wml在html之前则是移动设备
            if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html')))) {
                return true;
            }
        }
        return false;
    }
}
