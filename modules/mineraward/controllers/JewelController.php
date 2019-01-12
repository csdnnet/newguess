<?php

namespace app\modules\mineraward\controllers;

use Yii;
use app\modules\mineraward\models\TGameConfig;
use app\modules\mineraward\models\TGuessJewelRound;
use app\modules\mineraward\models\TGameGuessJewelTotal;
use app\modules\mineraward\models\TGuessJewel;
use app\modules\mineraward\models\TGuessJewelDot;
use app\modules\mineraward\models\TGuessJewelRoundTotal;
use app\components\CFrequency;
use app\modules\mineraward\models\CrystalAsset;
use app\models\CUtil;
use app\modules\mineraward\models\TGameJewelFollow;
use app\modules\mineraward\models\TUser;
use app\modules\mineraward\models\GXCApi;
use app\modules\mineraward\models\TGameUser;

class JewelController extends \app\components\CMyController {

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

    // 宝石猜猜秘银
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

        $server    = new \app\components\CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if ($shared)
            $_COOKIE["shared"] = $shared;
        $code              = TGameUser::getSharedCodeByUserid($user_id);

        if (YII_DEBUG) {
            return $this->render('gemquiz2', ['agent' => $agent, 'code' => $code, 'userid' => $user_id]);
        } else {
            return $this->render('gemquiz2min', ['agent' => $agent, 'code' => $code, 'userid' => $user_id]);
        }
    }

    public function actionGemquiz2() {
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
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if ($shared)
            $_COOKIE["shared"] = $shared;
        $code              = TGameUser::getSharedCodeByUserid($user_id);
        return $this->render('gemquiz2', ['agent' => $agent, 'code' => $code]);
    }

    //老版宝石猜猜
    public function actionGemquizOld() {
        $this->layout = false;
        $agent        = $this->getRequestParam('get', 'agent', null);
        return $this->render('gemquiz_old', ['agent' => $agent]);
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
        $server    = new \app\components\CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if (YII_ENV_DEV) {
            return $this->render('usercenter', ['agent' => $agent]);
        } else {
            return $this->render('usercentermin', ['agent' => $agent]);
        }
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
        $server    = new \app\components\CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_WEB1_CALL, $user_id);
        if (!$frequency) {
            $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
            return $ret;
        }

        if (YII_ENV_DEV) {
            return $this->render('coupon', ['agent' => $agent]);
        } else {
            return $this->render('couponmin', ['agent' => $agent]);
        }
    }

    private $devtype = 0;

    private function getDevType() {
        return $this->devtype ? $this->devtype : GANDROID_ID;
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

            $voucher = floatval($this->getRequestParam('default', 'voucher', 0));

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
                $userid     = $this->get_user_id();
                $sql        = "select status,expire,start,cost from " . TGuessJewelRound::getTableName() . " where roundid={$roundid} AND turnid={$turnid}";
                $command    = TGuessJewelRound::getDb()->createCommand($sql);
                $guessJewel = $command->queryOne();

                $crystalAsset = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS, CrystalAsset::OSS_CRYSTAL_PAY_CRYSTAL);
                if ($guessJewel && ($guessJewel['expire'] + $guessJewel['start']) > $time && $guessJewel['status'] == TGuessJewelRound::STATUS_GUESSING) {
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
                                    . "(roundid, turnid, userid, box1, box2, box3, box4, status, ctime, expire,type)
                                         value(:roundid, :turnid, :userid, :box1, :box2, :box3, :box4, :status, :ctime, :expire,:type)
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
                            $command->bindParam(':expire', $guessJewel['expire']);
                            $type      = $this->getDevType();
                            $command->bindParam(':type', $type);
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
                                            $ret = ['r' => 1, 'rd' => '游戏已经结束'];                // 'expire' => $jewel->expire, //超时时间校对
                                            break;
                                        }
                                    case TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING: {
                                            $ret = ['r' => 2, 'rd' => '正在切割，停止购买'];                // 'expire' => $jewel->expire, //超时时间校对
                                            break;
                                        }
                                    case TGuessJewelRound::STATUS_GAME_OVER: {
                                            $ret = ['r' => 3, 'rd' => '本局已经结束'];                // 'expire' => $jewel->expire, //超时时间校对
                                            break;
                                        }
                                    default:
                                        $ret = ['r' => 99, 'rd' => '网络异常3，请稍候再试'];                // 'expire' => $jewel->expire, //超时时间校对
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
                                    $ret = array('r' => 2, 'rd' => '正在切割，停止购买');                // 'expire' => $jewel->expire, //超时时间校对
                                    break;
                                }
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
     * 获取某局统计下注汇总
     * @param type $roundid
     * @param type $turnid
     * @param type $cache
     * @return type
     */
    private function getTurn($roundid, $turnid, $cache = true) {
        $filecache = Yii::$app->redisCache;
        $key       = self::GAME_NAME . 'turn_' . $roundid . $turnid;
        if ($cache) {
            $turn = $filecache->get($key);
        } else {
            $turn = FALSE;
        }

        if (!$turn || !$cache) {
            $sql     = "select SUM(box1) AS box1sum, SUM(box2)  AS box2sum , SUM(box3) AS box3sum, SUM(box4) AS box4sum "
                    . "from " . TGuessJewel::getTableName()
                    . " where roundid={$roundid} AND turnid={$turnid}";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $result  = $command->queryOne();

            $sql       = 'select SUM(box1) AS box1sum,SUM(box2)  AS box2sum ,SUM(box3) AS box3sum,SUM(box4) AS box4sum from ' . TGuessJewelDot::getTableName()
                    . " where roundid={$roundid} AND turnid={$turnid}";
            $command   = TGuessJewel::getDb()->createCommand($sql);
            $dotresult = $command->queryOne();

            $turn = $result ?
                    array('1' => floatval($result['box1sum']), '2' => floatval($result['box2sum']), '3' => floatval($result['box3sum']), '4' => floatval($result['box4sum']),) : array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
            $turn = $dotresult ?
                    array('1' => $turn['1'] + floatval($dotresult['box1sum']), '2' => $turn['2'] + floatval($dotresult['box2sum']), '3' => $turn['3'] + floatval($dotresult['box3sum']), '4' => $turn['4'] + floatval($dotresult['box4sum']),) : $turn;
            $filecache->set($key, $turn, 2); //两秒刷新一次本轮结果
        }
        return $turn;
    }

    /**
     * 获取某轮统计
     * @param type $roundid
     * @return int
     */
    private function getRoundResultStatic($roundid) {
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
            $sql             = "select box1,box2 ,box3,box4,resultboxid from " . TGuessJewelRound::getTableName() . "  where roundid={$lastroundid} AND status=" . TGuessJewelRound::STATUS_GAME_OVER;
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
        return $lastround;
    }

    /**
     * 获取最后一轮配置信息……每秒刷新一次
     * @return type
     */
    private function getLastResultRound() {
        $filecache = Yii::$app->redisCache;
        $comresult = $filecache->get(self::GAME_NAME . 'lastresultround');
        if ($comresult == false) {
            $sql       = "select * from " . TGuessJewelRound::getTableName() . " order by roundid desc,turnid desc limit 1";
            $command   = TGuessJewelRound::getDb()->createCommand($sql);
            $comresult = $command->queryOne();
            $filecache->set(self::GAME_NAME . 'lastresultround', $comresult, 1);
        }
        return $comresult;
    }

    /**
     * 获取最新一局状态信息
     * @throws CHttpException
     */
    public function actionInfo() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $ret       = array();
            $userid    = $this->get_user_id();
            $server    = new \app\components\CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL, $userid);
            if (!$frequency) {
                $ret = ['r' => 4403, 'rd' => '访问过于频繁，请稍后再试'];
                return $ret;
            }

            try {
                $filecache = Yii::$app->redisCache;
                $comresult = $this->getLastResultRound();

                if ($comresult && isset($comresult['roundid'])) {
                    $status = intval($comresult['status']);

                    $guessjewelconfig = $filecache->get(self::GAME_NAME . 'config');
                    if (!$guessjewelconfig) {
                        $gamename         = self::GAME_NAME;
                        $sql              = "select status,income from " . TGameConfig::tableName() . " WHERE trim(name)='{$gamename}'";
                        $command          = TGameConfig::getDb()->createCommand($sql);
                        $guessjewelconfig = $command->queryOne();
                        $filecache->set(self::GAME_NAME . 'config', $guessjewelconfig, 1);
                    }

                    if ($status == TGuessJewelRound::STATUS_GAME_OVER) {
                        if (!$guessjewelconfig || !$guessjewelconfig['status']) {
                            $ret['r']  = -2;
                            $ret['rd'] = "系统正在维护";
                        } else {
                            $ret['r']  = -2;
                            $ret['rd'] = "游戏出现异常";
                        }
                    } else {
                        if ($status == TGuessJewelRound::STATUS_GAME_WAITING) {
                            $tid = $comresult['turnid'] == 1 ? TGuessJewelRound::MAXROUNDID : ($comresult['turnid'] - 1);
                            $rid = ($tid == TGuessJewelRound::MAXROUNDID) ? ($comresult['roundid'] - 1) : $comresult['roundid'];

                            $sql      = "select * from " . TGuessJewelRound::getTableName() . "  where roundid={$rid} AND turnid={$tid}";
                            $command  = TGuessJewelRound::getDb()->createCommand($sql);
                            $lastsult = $command->queryOne();

                            if ($lastsult['status'] != TGuessJewelRound::STATUS_GAME_OVER) {
                                $status = TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING;
                                $left   = intval($lastsult['settleexpire']) + intval($lastsult['settletime']) - time();
                            } else {
                                $left   = $lastsult['overtime'] + $comresult['nextturn'] - time();
                                $status = TGuessJewelRound::STATUS_GAME_OVER;
                            }
                        } elseif ($status == TGuessJewelRound::STATUS_GUESSING || $status == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING) {
                            $tid = $comresult['turnid'];
                            $rid = $comresult['roundid'];

                            $lastsult = $comresult;
                            $now      = time();
                            if ($status == TGuessJewelRound::STATUS_GUESSING) {
                                $left = intval($lastsult['start']) + intval($lastsult['expire']) - $now;
                            } elseif ($status == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING) {
                                $left = intval($lastsult['settleexpire']) + intval($lastsult['settletime']) - $now;
                            }
                        }

                        $resultboxid = intval($lastsult['resultboxid']);

                        $roundiddata = $filecache->get(self::GAME_NAME . 'roundiddata');
                        if ($roundiddata == false || $roundiddata['roundid'] != $rid || $roundiddata['turnid'] != $tid || (!isset($roundiddata['status']) || $roundiddata['status'] != $status)) {
                            $lastround = $filecache->get(self::GAME_NAME . 'lastround');
                            if ($lastround == false || $roundiddata == false || $roundiddata['roundid'] != $rid || $roundiddata['turnid'] != $tid) {
//lastround
                                $lastround = array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
                                if (intval($rid) > 1) {
                                    $lastround = $this->getRoundResultStatic(intval($rid) - 1);
                                    $filecache->set(self::GAME_NAME . 'lastround', $lastround, 120);
                                }
                            }
                            $thisround = $filecache->get(self::GAME_NAME . 'thisround');
                            if ($thisround == false || $roundiddata == false || $roundiddata['roundid'] != $rid || $roundiddata['turnid'] != $tid) {
//lastround
                                $thisround = array('1' => 0, '2' => 0, '3' => 0, '4' => 0);
                                if (intval($rid) > 1) {
                                    $thisround = $this->getRoundResultStatic(intval($rid));
                                    $filecache->set(self::GAME_NAME . 'thisround', $thisround, 120);
                                }
                            }
//top
                            $top = $filecache->get(self::GAME_NAME . 'top');
                            if ((!$top && (isset($lastsult['resultboxid']) && $lastsult['resultboxid'])) || $roundiddata == false || $roundiddata['roundid'] != $rid || $roundiddata['turnid'] != $tid || (!isset($roundiddata['status']) || $roundiddata['status'] != $status)) {
                                $top = $this->getToplist($userid, $rid, $tid, $status, $lastsult, 2);
                                $filecache->set(self::GAME_NAME . 'top', $top, 120);
                            }
// round
                            $resultlist = $filecache->get(self::GAME_NAME . 'round');
                            if (!$resultlist || $roundiddata['roundid'] != $rid || $roundiddata == false || $roundiddata['turnid'] != $tid || (!isset($roundiddata['status']) || $roundiddata['status'] != $status)) {
                                $resultlist  = '';
                                $sql         = "select resultlist from " . TGuessJewelRoundTotal::getTableName() . " where roundid={$rid}";
                                $command     = TGuessJewelRoundTotal::getDb()->createCommand($sql);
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
                                    $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid={$rid} AND status=" . TGuessJewelRound::STATUS_GAME_OVER . " order by turnid desc limit 50";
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
                                        $sql         = "select resultboxid from " . TGuessJewelRound::getTableName() . " where roundid=" . ($rid - 1) . " AND status=" . TGuessJewelRound::STATUS_GAME_OVER . " order by turnid desc limit " . $limit;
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
                                $filecache->set(self::GAME_NAME . 'round', $resultlist, 120);
                            }

                            $roundiddata = array(
                                'lastround' => $lastround,
                                'thisround' => $thisround,
                                'roundid'   => $rid,
                                'turnid'    => $tid,
                                'top'       => $top ? $top : '',
                                'round'     => $resultlist,
                                'status'    => $status,
                                'chess'     => $resultboxid
                            );
                            $filecache->set(self::GAME_NAME . 'roundiddata', $roundiddata, 30);
                        }

                        $ret  = $roundiddata;
//本轮所有人投注情况（包含机器人）
                        $turn = $this->getTurn($rid, $tid, true);

                        $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where roundid={$rid} and turnid={$tid} and userid={$userid}";
                        $command  = TGuessJewel::getDb()->createCommand($sql);
                        $myresult = $command->queryOne();

//我的投注情况
                        $myturn = $myresult ?
                                array(
                            '1' => floatval($myresult['box1']),
                            '2' => floatval($myresult['box2']),
                            '3' => floatval($myresult['box3']),
                            '4' => floatval($myresult['box4'])
                                ) : array('1' => 0, '2' => 0, '3' => 0, '4' => 0);

//我的得奖
                        $myget     = ($myresult && $resultboxid) ?
                                floatval($myresult["box{$resultboxid}"]) * $lastsult["resultmul"] : 0; //; intval($last["resultmul"]) * 0.97;
                        $ret['my'] = floor($myget * 1000) / 1000;
                        if ($status != TGuessJewelRound::STATUS_GUESSING && $status != TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING && $myresult && $myresult['status'] == TGuessJewel::STATUS_UNREAD_BY_USER) {
                            $sql     = "update  " . TGuessJewel::getTableName() . " set status=" . TGuessJewel::STATUS_GAME_OVER . " where roundid={$rid} AND turnid={$tid} AND userid={$userid} AND status=" . TGuessJewel::STATUS_UNREAD_BY_USER;
                            $command = TGuessJewel::getDb()->createCommand($sql);
                            $command->execute();
                        }

                        if ($guessjewelconfig && !$guessjewelconfig['status'] && $status == TGuessJewelRound::STATUS_GAME_OVER) {
                            $ret['status'] = -2;
                        } else {
                            $ret['status'] = $status;
                        }

                        $ret['pool']   = $guessjewelconfig ? $guessjewelconfig['income'] : 0;
                        $ret['left']   = $left >= 0 ? $left : 0;
                        $ret['r']      = 0;
                        $ret['rd']     = "OK";
                        $ret['myturn'] = $myturn;
                        $ret['turn']   = $turn;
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

    private function getToplist($userid, $roundid, $turnid, $status, $lastround, $num = 2) {
        $top = array();
        if ($status == TGuessJewelRound::STATUS_GUESSING || $status == TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING || !$lastround) {
            $t       = $turnid == 1 ? TGuessJewelRound::MAXROUNDID : ($turnid - 1);
            $r       = ($t === TGuessJewelRound::MAXROUNDID) ? ($roundid - 1) : $roundid;
            $sql     = "select cost,resultboxid,resultmul  from " . TGuessJewelRound::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command = TGuessJewelRoundTotal::getDb()->createCommand($sql);
            $last    = $command->queryOne();
        } else {
            $r    = $roundid;
            $t    = $turnid;
            $last = $lastround;
        }

        $sql       = "select toplist,resultid from " . TGameGuessJewelTotal::getTableName() . " where roundid={$r} AND turnid={$t}";
        $command   = TGameGuessJewelTotal::getDb()->createCommand($sql);
        $topresult = $command->queryOne();
        if ($topresult && isset($topresult['toplist'])) {
            $toplist = json_decode($topresult['toplist'], true);
            if ($toplist && count($toplist)) {
                foreach ($toplist as $key => $item) {
                    if ($item["box"] > 0) {
                        if ($userid == $item['userid']) {
                            if (isset($top['minerid'][0])) {
                                $top['minerid'][] = $top['minerid'][0];
                            }
                            $info              = GXCApi::getUserInfo($item['userid']);
                            $nickname          = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][0] = $nickname;
                        } else {
                            $info             = GXCApi::getUserInfo($item['userid']);
                            $nickname         = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                        }
                        $top['god'] = floor(floatval($item["box"]) * intval($last["resultmul"]) * 1000) / 1000;
                        if (count($top['minerid']) > $num - 1) {
                            break;
                        }
                    } else {
                        break;
                    }
                }
            }
        } else {
            $sql     = "select MAX(box{$last['resultboxid']}) max from " . TGuessJewel::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command = TGuessJewel::getDb()->createCommand($sql);
            $max     = $command->queryOne();
            $maxid   = $max ? floatval($max['max']) : 0;

            $sql     = "select MAX(box{$last['resultboxid']}) max from " . TGuessJewelDot::getTableName() . " where roundid={$r} AND turnid={$t}";
            $command = TGuessJewelDot::getDb()->createCommand($sql);
            $dotmax  = $command->queryOne();

            $maxid = $dotmax ? (floatval($dotmax['max']) > $maxid ? floatval($dotmax['max']) : $maxid) : $maxid;

            $sql       = "select userid,box{$last['resultboxid']} from " . TGuessJewel::getTableName()
                    . " where roundid={$r} AND turnid={$t} AND box{$last['resultboxid']} ={$maxid} ";
            $command   = TGuessJewel::getDb()->createCommand($sql);
            $topresult = $command->queryAll();
            if ($topresult && count($topresult) > 0) {
                foreach ($topresult as $key => $item) {
                    if ($item["box{$last['resultboxid']}"] > 0) {
                        $info     = GXCApi::getUserInfo($item['userid']);
                        $nickname = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                        if ($userid == $item['userid']) {
                            if (isset($top['minerid'][0])) {
                                $top['minerid'][1] = $top['minerid'][0];
                            }
                            $top['minerid'][0] = $nickname;
                        } else {
                            $top['minerid'][] = $nickname;
                        }
                        $count      = $item["box{$last['resultboxid']}"];
                        $top['god'] = floor(floatval($count) * intval($last["resultmul"]) * 1000) / 1000;
                        if (count($top['minerid']) > $num - 1) {
                            break;
                        }
                    }
                }
            }
            if (!isset($top['minerid']) || count($top['minerid']) < $num) {
                $sql       = "select userid,box{$last['resultboxid']} from " . TGuessJewelDot::getTableName()
                        . " where roundid={$r} AND turnid={$t} AND box{$last['resultboxid']}={$maxid} ";
                $command   = TGuessJewel::getDb()->createCommand($sql);
                $topresult = $command->queryAll();
                if ($topresult && count($topresult) > 0) {
                    foreach ($topresult as $key => $item) {
                        if ($item["box{$last['resultboxid']}"] > 0) {
                            $info             = GXCApi::getUserInfo($item['userid']);
                            $nickname         = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                            $top['minerid'][] = $nickname;
                            $count            = $item["box{$last['resultboxid']}"];
                            $top['god']       = floor(floatval($count) * intval($last['data']["resultmul"]) * 1000) / 1000;
                            if (count($top['minerid']) > $num - 1) {
                                break;
                            }
                        }
                    }
                }
            }
            unset($topresult);
        }
        return $top;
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
                    $asset = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS)->getAssertByUserid($userid);
                    $cache->set(__FUNCTION__ . $userid, $asset, 1);
                }
                $ret = ($asset && $asset['r'] == 0) ? array('crypto' => floor(floatval($asset['crypto']) * 1000) / 1000, 'r' => 0, 'rd' => 'ok') : array('crypto' => 0, 'r' => -1, 'rd' => 'get failed！');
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

    /**
     * 热度指数计算方法
     * @param type $inparam
     * @return int
     */
    private function exchangeFunc($inparam) {
        $param = floatval($inparam);
        if ($param < 1)
            return 0;
        return intval(pow(3, log($param, 2) - log($param, 7) - log($param, 8)) - pow(2, log($param, 2) - log($param, 7) - log($param, 8)) + 3000);
    }

    public function actionAwardstatus() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 403, 'rd' => '访问过于频繁，请稍后再试');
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
                if (($awardmodel->awardWorking() || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT)) {
                    $ret['myid'] = TUser::getMinerIDByUserid($userid);
                    $ret['my']   = intval($this->exchangeFunc($awardmodel->getUserSilver($userid)));
                    $left        = $awardmodel->awardLefttime();
                    $lefttime    = ($left && isset($left['working']) && $left['working'] == 1 ) ? intval($left['left']) : 0;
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
                    $ret['left']   = ( $left && isset($left['left'])) ? intval($left['left']) : 0;
                    $ret['status'] = -1; //活动进行中
                }
                $ret['id'] = date('Ymd');
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    public function actionAwardlist() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0 || $ret['r'] == -100) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 403, 'rd' => '访问过于频繁，请稍后再试');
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
                if ($working || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT) {
                    $lastround = $this->getLastResultRound();
                    $award     = $filecache->get(self::GAME_NAME . 'awardlist');
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist(false);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
                            if ($list && is_array($list) && count($list)) {
                                foreach ($list as $rank => $user) {
                                    if (!isset($user['luck']) || $user['luck'] == 0) {
                                        $top[] = array('rank' => $rank + 1, 'minerid' => $user['minerid'], 'income' => floatval($this->exchangeFunc($user['income'])), 'will' => $user['will']);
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
                    $lefttime = ($left && isset($left['working']) && $left['working'] == 1 ) ? intval($left['left']) : 0;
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
                                    $top[] = array('rank' => isset($user['rank']) ? $user['rank'] : 0, 'minerid' => $user['minerid'], 'income' => intval($this->exchangeFunc($user['income'])), 'award' => isset($user['award']) ? $user['award'] : 0);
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
                    $mye = intval($this->exchangeFunc($awardmodel->getUserSilver($userid, $award['id'])));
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
                    'myid'   => TUser::getMinerIDByUserid($userid),
                    'left'   => $lefttime
                );
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        return $ret;
    }

    public function actionAward() {
        $start = microtime(true);
        $ret   = $this->authCheck(self::GAME_NAME);
        if ($ret['r'] == 0) {
            $userid = $this->get_user_id();
            $server = new CFrequency();
            if (!$server->check(CFrequency::CMD_CHECK_FUNC_GAME_JEWEL_AWARD_CALL, $userid)) {
                $ret = array('r' => 403, 'rd' => '访问过于频繁，请稍后再试');
                return $ret;
            }
            try {
                $last       = intval($this->getRequestParam('default', 'last', 0));
                $filecache  = Yii::$app->redisCache;
                $awardmodel = \app\modules\mineraward\models\TGuessJewelTopAward::model();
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
                                    $top[] = array('rank' => isset($user['rank']) ? $user['rank'] : 0, 'minerid' => $user['minerid'], 'income' => intval($this->exchangeFunc($user['income'])), 'award' => isset($user['award']) ? $user['award'] : 0);
                                }
                            }
                        }
                        $lastaward['id']     = $toplist['id'];
                        $lastaward['top']    = $top;
                        $lastaward['status'] = $lastrecord['status'];
                        $filecache->set(self::GAME_NAME . 'lastawardlist', $lastaward, 60);
                    }
                }

                if (!$last && ($awardmodel->awardWorking() || $lastrecord['status'] == TGuessJewelTopAward::STATUS_PROGRESS || $lastrecord['status'] == TGuessJewelTopAward::STATUS_SETTLEMENT )) {
                    $lastround = $this->getLastResultRound();
                    $award     = $filecache->get(self::GAME_NAME . 'awardlist');
                    if ($award || $lastround['roundid'] != $award['roundid'] || $lastround['turnid'] != $award['turnid']) {
                        $toplist = $awardmodel->getToplist($last);
                        $top     = array();
                        if ($toplist && isset($toplist['toplist'])) {
                            $list = is_array($toplist['toplist']) ? $toplist['toplist'] : json_decode($toplist['toplist'], true);
                            if ($list && is_array($list) && count($list)) {
                                foreach ($list as $rank => $user) {
                                    if (!isset($user['luck']) || $user['luck'] == 0) {
                                        $top[] = array('rank' => $rank + 1, 'minerid' => $user['minerid'], 'income' => intval($this->exchangeFunc($user['income'])), 'will' => $user['will']);
                                    }
                                }
                            }
                        }
                        $award['top']     = $top;
                        $award['roundid'] = $lastround['roundid'];
                        $award['turnid']  = $lastround['turnid'];
                        $filecache->set(self::GAME_NAME . 'awardlist', $award, 60);
                    }
                    $ret['myid'] = TUser::getMinerIDByUserid($userid);
                    $ret['top']  = $award['top'];
                    $ret['my']   = intval($this->exchangeFunc($awardmodel->getUserSilver($userid)));
                    $left        = $awardmodel->awardLefttime();
                    $lefttime    = ($left && isset($left['working']) && $left['working'] == 1 ) ? intval($left['left']) : 0;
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
                    $ret['myid'] = TUser::getMinerIDByUserid($userid);
                    $ret['top']  = $lastaward['top'];
                    $ret['id']   = $lastaward['id'];
                    $dbcache     = Yii::$app->redisCache;
                    $my          = $dbcache->get(self::GAME_NAME . "_{$userid}_my");
                    if (!$my) {
                        $my = intval($this->exchangeFunc($awardmodel->getUserSilver($userid, $lastaward['id'])));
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
            $crypto = floatval($this->getRequestParam('default', 'crypto', 0));
            $crypto = floor($crypto * 1000) / 1000;
            if ($crypto < 1) {
                return array('r' => -2, 'rd' => "充值额度至少1GXC");
            }
            $userid = $this->get_user_id();
            $ca     = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS);
            $ret    = $ca->harvest($userid, CrystalAsset::HAVEST_TYPE_PAY, $crypto, "GXC");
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
            $crypto = floatval($this->getRequestParam('default', 'crypto', 0));
            $crypto = floor($crypto * 1000) / 1000;
            if ($crypto < 1) {
                return array('r' => -2, 'rd' => "提现额小于1，无法提现");
            }
            $userid = $this->get_user_id();
            $ca     = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS);
            $ret    = $ca->harvest($userid, CrystalAsset::HAVEST_TYPE_WITHDRAW, $crypto, "GXC");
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
                return ['r' => 0, 'rd' => "OK", 'nickname' => $result['nickname'], 'headimg' => $result['headimg']];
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
            $filecache  = Yii::$app->redisCache;
            $lastrecord = $filecache->get(__METHOD__ . $userid);
            if (!$lastrecord) {
                $sql        = "select roundid,turnid,box1,box2,box3,box4,status,ctime,income from " . TGuessJewel::getTableName() . " where userid={$userid} order by ctime desc limit 50";
                $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();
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
                $sql        = "select roundid,turnid,start,settletime,overtime,status,locked_block,settlement_block,resultboxid,resultmul from "
                        . TGuessJewelRound::getTableName() . " where status>" . TGuessJewelRound::STATUS_LOCKED_SETTLEMENTING . " order by ctime desc limit 50";
                $lastrecord = TGuessJewelRound::getDb()->createCommand($sql)->queryAll();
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
                $sql        = "select extint as userid,sum(cost) as sharedaward from " . TGameJewelFollow::getTableName() . " where userid={$userid} and extint>0 group by extint";
                $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();

                if ($lastrecord) {
                    foreach ($lastrecord as $i => $value) {
                        $uid                        = $value['userid'];
                        $info                       = GXCApi::getUserInfo($uid);
                        $nickname                   = isset($info['data']['nickname']) ? $info['data']['nickname'] : 'unknown';
                        $lastrecord[$i]['nickname'] = $nickname;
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
                    $sql        = "select roundid,turnid,cost,extint as userid,ctime from " . TGameJewelFollow::getTableName() . " where userid={$userid} and extint={$shareid} order by ctime desc limit 30";
                    $lastrecord = TGuessJewel::getDb()->createCommand($sql)->queryAll();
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
        return $ret;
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
