<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\mineraward\models\CrystalAsset;

/**
 * Site controller
 */
class TestController extends Controller {

    public function getCa() {
        return $ca = CrystalAsset::getInstance(CrystalAsset::OSS_CRYSTAL_GAME_JEWEL_GUESS);
    }

    public function actionTest() {
        $r = $this->harvest(100000, 1, "GXC", floatval(100));
        var_dump($r);
    }

    public function getAssertByUserid($userid, $crypto = "GXC") {
        try {
            $ca                 = $this->getCa();
            $aop                = new \app\modules\mineraward\components\AopClient();
            $aop->rsaPrivateKey = $ca->private_key;
            $aop->appId         = $ca->appid;
            $result             = null;
            $params             = [];
            foreach ($ca->oss_crystal_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/blockcity/assetList";
                    //组装系统参数
                    $params["appId"]     = $ca->appid;
                    $params["userId"]    = $userid;
                    $params["timestamp"] = time();
                    $result              = $aop->execute([], $params);
                    if ($result && $result['code'] == "success") {
                        $datalist = $result['data'];
                        foreach ($datalist as $value) {
                            if ($value['assetCode'] == $crypto) {
                                return array('r' => 0, 'rd' => 'OK', 'crypto' => $value['avalibleAmount']);
                            }
                        }
                    }
                }
            }
            throw new Exception(" OSS 获取账户信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            //  CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', 'asset');
            //  $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getAssertByUserid  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    public function getAmountByUserid($userid, $crypto = "GXC") {
        $r = $this->getAssertByUserid($userid, $crypto);
        if ($r['r'] == 0) {
            return $r['crypto'];
        }
        return 0;
    }

    /**
     * 
     * @param int $userid
     * @param int $number
     * @param int $type the id from CollectRecord class, example:CollectRecord::ERROR ,if the type of pay is OSS_CRYSTAL_PAY_CRYSTAL this param is needed!
     * @param int $origin the type of origin device GIOS_ID,GANDROID_ID ,you can get it from YII framework YiiBase.php
     * @param string $device_id the id of device 
     * @param string $ext the extend information
     * @return array array('r'=>0,'rd'=>'OK');
     * @throws Exception
     */
    public function harvest($userid, $type, $assetCode = "GXC", $amount = 0, $orderId = null, $ext = '') {
        try {
            $ca = $this->getCa();
            if (!is_float($amount)) {
                throw new Exception('Param $number must be a numeric!');
            } elseif ($amount == 0) {
                return array('r' => 0, 'rd' => 'OK');
            }
            $aop                = new \app\modules\mineraward\components\AopClient();
            $aop->rsaPrivateKey = $ca->private_key;
            $aop->appId         = $ca->appid;
            $result             = null;
            $params             = [];
            if (!$orderId) {
                $orderId = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
            }
            $oldamount = $this->getAmountByUserid($userid, $assetCode);
            foreach ($ca->oss_crystal_domain as $item) {
                $aop->gatewayUrl     = "{$item}/blockcity/assetUpdate";
                //组装系统参数appId+userId+type+assetCode+amount+timestamp+bizId
                $params["appId"]     = $this->appid;
                $params["userId"]    = $userid;
                $params["type"]      = $type;
                $params["assetCode"] = $assetCode;
                $params["amount"]    = $amount;
                $params["timestamp"] = time();
                $params["bizId"]     = $orderId;
                $result              = $aop->execute([], $params);
                if (!$result && ($this->getAmountByUserid($userid, $assetCode) != $oldamount)) {// time out and crystal is changed
                    break;
                } elseif ($result && $result['code'] == "success") { //0:OK，-2001:crystal is not enough
                    $this->saveAccount($userid, ($amount > 0 ? 0 : 1), abs($amount), $type, $ext . " \torder id:" . $orderId);
                    return array('r' => 0, 'rd' => 'OK', 'orderid' => $orderId);
                } elseif ($result && isset($r['code'])) {
                    CUtil::writeLog(__FUNCTION__, 0, 'param:' . json_encode($params) . ' result:' . json_encode($result), 1, 'error', 'asset');
                    return array('r' => -1, 'rd' => json_encode($result));
                }
            }
            throw new Exception(" OSS 结算超时异常Userid：{$userid},{$assetCode}:{$amount},Type:{$type},Param:" . json_encode($params));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', 'asset');
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), " harvest 异常");
            return array('r' => 99, 'rd' => '系统错误:' . json_encode($ex->getMessage()));
        }
    }

}
