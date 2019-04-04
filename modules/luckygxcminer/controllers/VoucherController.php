<?php

/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/26
 * Time: 11:57
 */

namespace app\modules\luckygxcminer\controllers;

use Yii;
use app\models\CUtil;
use app\modules\luckygxcminer\models\TGuessJewel;
use app\modules\luckygxcminer\models\voucher\VoucherList;
use app\modules\luckygxcminer\components\CFrequency;
use app\modules\luckygxcminer\models\TGuessJewelRound;
use app\modules\luckygxcminer\models\CrystalAsset;
use app\modules\luckygxcminer\models\TGameConfig;

class VoucherController extends SiteController {

    public function actionIndex() {
        $this->layout = false;
        return $this->render('index');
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

    /**
     * 获取最新一局状态信息
     * @throws CHttpException
     */
    public function actionInfo() {
        $start   = microtime(true);
        $ret     = $this->authCheck();
        $account = $this->get_account();
        if ($ret['r'] == 0) {
            $ret       = array();
            $server    = new CFrequency();
            $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_GUESS_INFO_CALL, Yii::$app->request->userIP);
            if (!$frequency) {
                return $this->returnJson(4403, "访问过于频繁，请稍后再试");
            }
            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
            try {
                $filecache = Yii::$app->redisCache;
                $comresult = TGuessJewelRound::getLastRound();

            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                if ($comresult && isset($comresult['roundid'])) {
                    $status = intval($comresult['status']);
                    $tid    = $comresult['turnid'];
                    $rid    = $comresult['roundid'];

            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                    $guessjewelconfig = TGameConfig::getConfig();

            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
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
                        $lastsult = TGuessJewelRound::getLastResultRound();
                        $status   = intval($lastsult['status']);
                        $tid      = $lastsult['turnid'];
                        $rid      = $lastsult['roundid'];
                        $ret      = array(
                            'lastround' => $this->getRoundResultStatic(intval($rid) - 1),
                            'thisround' => $this->getRoundResultStatic(intval($rid)),
                            'roundid'   => $rid,
                            'turnid'    => $tid,
                            'top'       => $this->getToplist($account, $rid, $tid, 2),
                            'round'     => $this->getRoundList($rid, $status),
                            'status'    => $status,
                            'chess'     => intval($lastsult['resultboxid'])
                        );
                        if ($account) {
                            $key    = __METHOD__ . "_mydata_" . $account;
                            $mydata = $filecache->get($key);
                            if (!$mydata) {
                                $sql      = 'select box1,box2,box3,box4,status from ' . TGuessJewel::getTableName() . " where roundid=:roundid and turnid=:turnid and account=:account";
                                $command  = TGuessJewel::getDb()->createCommand($sql);
                                $command->bindParam(":roundid", $rid);
                                $command->bindParam(":turnid", $tid);
                                $command->bindParam(":account", $account);
                                $myresult = $command->queryOne();
                                //我的得奖
                                if ($status >= TGuessJewelRound::STATUS_GAME_SETTLEMENTED || $status < TGuessJewelRound::STATUS_GUESSING) {
                                    $myget        = ($myresult && $lastsult['resultboxid']) ?
                                            floatval($myresult["box{$lastsult['resultboxid']}"]) * $lastsult["resultmul"] : 0;
                                    $mydata['my'] = floor($myget * 10000) / 10000;
                                }
                                $myturn           = $myresult ?
                                        [
                                    '1' => floatval($myresult['box1']),
                                    '2' => floatval($myresult['box2']),
                                    '3' => floatval($myresult['box3']),
                                    '4' => floatval($myresult['box4'])
                                        ] : ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
                                $mydata['myturn'] = $myturn;
                                $filecache->set($key, $mydata, 1);
                            }
                            $ret['my']     = isset($mydata['my']) ? $mydata['my'] : 0;
                            $ret['myturn'] = $mydata['myturn'];
                        }

            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                        $ret['block_info'] = [
                            'start_blockid'         => $lastsult['start_block'] ? intval($lastsult['start_block']) : 0,
                            'end_block'             => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no']) : 0,
                            'settlement_block'      => $lastsult['start_block'] ? intval($lastsult['start_block'] + $lastsult['expire_block_no'] + TGuessJewelRound::DEALTA_SELETEMENT_BLOCK_NUM) : 0,
                            'settlement_block_info' => ($lastsult['settlement_block']),
                        ];

            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                        $ret['turn'] = $this->getTurn($rid, $tid, true); //本轮所有人投入情况
            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                        $key         = __METHOD__ . "_pool";
                        $pool        = $filecache->get($key);
                        if (!$pool) {
                            $pool = CrystalAsset::getInstance()->getPool();
            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                            $filecache->set($key, $pool, 30);
                        }
            echo __LINE__ . " cost " . (microtime(true) - YII_BEGIN_TIME) . "\n";
                        $ret['pool'] = $pool;
                        $ret['r']    = 0;
                        $ret['rd']   = "OK";
                    }
                } else {
                    $ret['r']  = 99;
                    $ret['rd'] = "网络异常，请稍候再试";
                    CUtil::writeLog(__FUNCTION__, 0, "DB Error:" . json_encode($ret) . " \t No roundid or turnid data!", microtime(true) - $start, 'error', __METHOD__);
                }
            } catch (Exception $ex) {
                CUtil::writeLog(__FUNCTION__, 0, "ExceptionError:" . json_encode($ex->getMessage()), microtime(true) - $start, 'error', __METHOD__);
                $ret = array('r' => 99, 'rd' => '网络异常，请稍候再试');
            }
        }
        if ($ret['r'] != 0 || (microtime(true) - $start) > 2000) {
            CUtil::writeLog(__FUNCTION__, 0, "back data:" . json_encode($ret), microtime(true) - $start, 'warning', __METHOD__);
        }
        $code    = isset($ret['r']) ? $ret['r'] : 0;
        $message = isset($ret['rd']) ? $ret['rd'] : "OK";
        unset($ret['r']);
        unset($ret['rd']);
        return $this->returnJson($code, $message, $ret);
    }

}
