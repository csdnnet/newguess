<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\mineraward\models;

use app\models\CUtil;
use app\modules\mineraward\models\CollectRecord;
use yii\base\Exception;

class CrystalAsset extends CollectRecord {

    /**
     * time out of the OSS server
     */
    const OSS_TIMEOUT            = 2; //
    /**
     * issues rooted in history
     */
    const GAME_GUESS_GEWEL_AWARD = CollectRecord::GAME_GUESS_GEWEL_AWARD; //猜宝石奖励
    const GAME_GUESS_GEWEL_COST  = CollectRecord::GAME_GUESS_GEWEL_COST; //猜宝石消费
    const GAME_GUESS_GEWEL_BACK  = CollectRecord::GAME_GUESS_GEWEL_BACK; //猜宝石押注返还

    /**
     * type of the action (games)
     */
    const OSS_CRYSTAL_GAME_JEWEL_GUESS = 1;

    /**
     *
     * the action id
     */
    public static $OSS_CRYSTAL_ACTION = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS => 'gxcminer',
    );

    /**
     *
     * the private key
     */
    public static $OSS_CRYSTAL_PRIVATE_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS =>
        "-----BEGIN PRIVATE KEY-----
MIIEvAIBADANBgkqhkiG9w0BAQEFAASCBKYwggSiAgEAAoIBAQDb10GplEeqtUA/
1DokUeUE7mdDaAMxWppoDPv2R9ge1CxuyViLJK+VZgftuZAzblL6cFIHEvkf0NN2
xQlyjmVDgfNt0UkLNbsFiF2UcpKl7IZKfPsLcQhRrrqF1wDfx8u0xCwTV10ixFtQ
kzJzpdvMpdsoruQboPuA3H6FkjDklllO6rptRxYbbMBj8GG7toLI7DIa9fKdV1os
3jfajaLlBsL/WWvGwZeQ0cQudgZ5ymB7aAT4ZwHrwQUbBKb89dm/qIsl3rO7Ks10
8s4MShYJIKOTzIWB5RMA7oR1IiNrpGAjk8SSfyK2VF2O6ScAS5Glztg/UbaJwzih
fvxPbibfAgMBAAECggEAWCX5mCtyiQpgFrfcEFAeClolYavFC/cOToZWSSwJhmMA
5fMp47D0Dm145GMxZM3py61Z1qhO5+jtwYPEBAEArY7fsrrmFO6YbOF+1FUUZB9w
wVFXwAC0mzv6YkwRd6k/Dt5R5fdzysr86lP7OM/aUDZ4p9locYOdFNBUku5JWH4K
O5Bm2Jy5kMNbTgClp+9SDeI7sFb5mdZMnagXkLwXMbCBny+u/e1U3t58/0GlZn6G
L00JZj/6t0cFLHO6jfI647WlcWiQYIas3dblEC25cZq/mlGBJpDbZ880K8s2ASsE
dDHpLN+tTDWqSdXewjdPEDaQnEgnS3MqPFRbNlsSQQKBgQD1NoXlgzMF+78gLl4J
UK0wrZQG1U1PftGuQvRb5s1awYbTTvxWgsQW4KAIJmO7pTWtfOKPumGdiGLoxRzG
EO2nxsA5sSZsUCJDlMzZ+AAosk4bBjgZk73wpi7b2KJWCuk9mm+tB/tVJZT/UQ04
wKD7v9SscwBVI9DYa8muDED4LwKBgQDlgwEH3+R2PogoT6RGIu+pElIOI1JN422f
t5lW6FE+SCvomYj/i3RO55zqy6oz1oKwe4TE61FP0gAOn73DkBRYVjsENg8t+xts
qgEtqdcSnlihP5MaE9C5GHVO1sMpC9lMvuTLbdN9pKuWSE0MgahuCe3FcMZT0l7i
mfyLKZJgUQKBgA/n0HmZsAaUVMpml4ztIb7Fk5N55IDijgFKsIUBjJJ1eSRdvDp0
UvnU6ix9KPzz825kamG+SjSosxm8J2ilknTOjItxdTeTXxWZIkyFLKV3I1/XYG4w
SiLA9Msn2yfPn19ylAnaObBFNsv02vGydP6/a7Ef6IadQx+2pidW/iPbAoGAHg0C
JIrPOiBD6atL4hcO9D8+2TUMwMAHiYMbo8J1aMdAYItB4dvblb1D0YZrObBbmkoB
/1qkYeQoN8H4sdN6pnpb7dg6MpYPaDH2R4lWbMyo5CwT0bVIfgPS0EjUctpnUGIq
SOyPZYMbKGk9FWcgq4/HPzPd8/m2jMsGwx3lWZECgYBJiYCNSWbWfSkhwGQTCnJC
UGxGFCFmn1QB3z5kZO8uoCK8TvoEErCXcZZpDUjAoBQGCT/h3UdAw0RSTOgc02Ji
b9ZYZz0PLPFzE69aLeVl/wS6vTwPKkiltC39OgHXshFa/3hk1542buhN9g4Ej2F9
H8Od6FpR3G8+B3khagwl0w==
-----END PRIVATE KEY-----"
            //  'MIIEvAIBADANBgkqhkiG9w0BAQEFAASCBKYwggSiAgEAAoIBAQDb10GplEeqtUA/1DokUeUE7mdDaAMxWppoDPv2R9ge1CxuyViLJK+VZgftuZAzblL6cFIHEvkf0NN2xQlyjmVDgfNt0UkLNbsFiF2UcpKl7IZKfPsLcQhRrrqF1wDfx8u0xCwTV10ixFtQkzJzpdvMpdsoruQboPuA3H6FkjDklllO6rptRxYbbMBj8GG7toLI7DIa9fKdV1os3jfajaLlBsL/WWvGwZeQ0cQudgZ5ymB7aAT4ZwHrwQUbBKb89dm/qIsl3rO7Ks108s4MShYJIKOTzIWB5RMA7oR1IiNrpGAjk8SSfyK2VF2O6ScAS5Glztg/UbaJwzihfvxPbibfAgMBAAECggEAWCX5mCtyiQpgFrfcEFAeClolYavFC/cOToZWSSwJhmMA5fMp47D0Dm145GMxZM3py61Z1qhO5+jtwYPEBAEArY7fsrrmFO6YbOF+1FUUZB9wwVFXwAC0mzv6YkwRd6k/Dt5R5fdzysr86lP7OM/aUDZ4p9locYOdFNBUku5JWH4KO5Bm2Jy5kMNbTgClp+9SDeI7sFb5mdZMnagXkLwXMbCBny+u/e1U3t58/0GlZn6GL00JZj/6t0cFLHO6jfI647WlcWiQYIas3dblEC25cZq/mlGBJpDbZ880K8s2ASsEdDHpLN+tTDWqSdXewjdPEDaQnEgnS3MqPFRbNlsSQQKBgQD1NoXlgzMF+78gLl4JUK0wrZQG1U1PftGuQvRb5s1awYbTTvxWgsQW4KAIJmO7pTWtfOKPumGdiGLoxRzGEO2nxsA5sSZsUCJDlMzZ+AAosk4bBjgZk73wpi7b2KJWCuk9mm+tB/tVJZT/UQ04wKD7v9SscwBVI9DYa8muDED4LwKBgQDlgwEH3+R2PogoT6RGIu+pElIOI1JN422ft5lW6FE+SCvomYj/i3RO55zqy6oz1oKwe4TE61FP0gAOn73DkBRYVjsENg8t+xtsqgEtqdcSnlihP5MaE9C5GHVO1sMpC9lMvuTLbdN9pKuWSE0MgahuCe3FcMZT0l7imfyLKZJgUQKBgA/n0HmZsAaUVMpml4ztIb7Fk5N55IDijgFKsIUBjJJ1eSRdvDp0UvnU6ix9KPzz825kamG+SjSosxm8J2ilknTOjItxdTeTXxWZIkyFLKV3I1/XYG4wSiLA9Msn2yfPn19ylAnaObBFNsv02vGydP6/a7Ef6IadQx+2pidW/iPbAoGAHg0CJIrPOiBD6atL4hcO9D8+2TUMwMAHiYMbo8J1aMdAYItB4dvblb1D0YZrObBbmkoB/1qkYeQoN8H4sdN6pnpb7dg6MpYPaDH2R4lWbMyo5CwT0bVIfgPS0EjUctpnUGIqSOyPZYMbKGk9FWcgq4/HPzPd8/m2jMsGwx3lWZECgYBJiYCNSWbWfSkhwGQTCnJCUGxGFCFmn1QB3z5kZO8uoCK8TvoEErCXcZZpDUjAoBQGCT/h3UdAw0RSTOgc02Jib9ZYZz0PLPFzE69aLeVl/wS6vTwPKkiltC39OgHXshFa/3hk1542buhN9g4Ej2F9H8Od6FpR3G8+B3khagwl0w==',
    );

    /**
     *
     * the private key
     */
    public static $OSS_CRYSTAL_PUBLIC_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS =>
        "-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA29dBqZRHqrVAP9Q6JFHl
BO5nQ2gDMVqaaAz79kfYHtQsbslYiySvlWYH7bmQM25S+nBSBxL5H9DTdsUJco5l
Q4HzbdFJCzW7BYhdlHKSpeyGSnz7C3EIUa66hdcA38fLtMQsE1ddIsRbUJMyc6Xb
zKXbKK7kG6D7gNx+hZIw5JZZTuq6bUcWG2zAY/Bhu7aCyOwyGvXynVdaLN432o2i
5QbC/1lrxsGXkNHELnYGecpge2gE+GcB68EFGwSm/PXZv6iLJd6zuyrNdPLODEoW
CSCjk8yFgeUTAO6EdSIja6RgI5PEkn8itlRdjuknAEuRpc7YP1G2icM4oX78T24m
3wIDAQAB
-----END PUBLIC KEY-----"
            // 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA29dBqZRHqrVAP9Q6JFHlBO5nQ2gDMVqaaAz79kfYHtQsbslYiySvlWYH7bmQM25S+nBSBxL5H9DTdsUJco5lQ4HzbdFJCzW7BYhdlHKSpeyGSnz7C3EIUa66hdcA38fLtMQsE1ddIsRbUJMyc6XbzKXbKK7kG6D7gNx+hZIw5JZZTuq6bUcWG2zAY/Bhu7aCyOwyGvXynVdaLN432o2i5QbC/1lrxsGXkNHELnYGecpge2gE+GcB68EFGwSm/PXZv6iLJd6zuyrNdPLODEoWCSCjk8yFgeUTAO6EdSIja6RgI5PEkn8itlRdjuknAEuRpc7YP1G2icM4oX78T24m3wIDAQAB',
    );

    /**
     * pay type
     */
    const OSS_CRYSTAL_PAY_CRYSTAL = 1; //pay crystal

    /**
     *
     * settlement action by pay type
     */

    public static $OSS_CRYSTAL_SETTLEMENT_ACTION = array(
        self::OSS_CRYSTAL_PAY_CRYSTAL => 'crystal/add',
    );

    /**
     *
     * query typy by pay type
     */
    public static $OSS_CRYSTAL_QUERY_ACTION = array(
        self::OSS_CRYSTAL_PAY_CRYSTAL => 'crystal/query',
    );

    /**
     *
     * OSS domain
     */
    public $oss_crystal_domain;

    /**
     *
     * action id ,every game or other action ,you can get an action id from OSS SERVER (lujing)
     */
    public $appid = "gxcminer";

    /**
     *
     * private key ,every game or other action ,you can get a private key from OSS SERVER (lujing)
     */
    public $private_key = null;
    public $public_key  = null;

    /**
     * type id
     */
    public $typeid = -1;

    /**
     *
     * action pay type 
     */
    public $pay_type = null;

    /**
     * @param Int game type 1： jewel guess
     * 默认水晶支付、查询
     */
    public static function getInstance($typeid = 0) {
        if (!isset(self::$OSS_CRYSTAL_ACTION[$typeid]) || !isset(self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid])) {
            throw new Exception("OSS CRYSTAL Action id or private key type={$typeid} is undefined!");
        }
        $instance                     = new CrystalAsset();
        $instance->appid              = self::$OSS_CRYSTAL_ACTION[$typeid];
        $instance->private_key        = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
        $instance->public_key         = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
        $instance->typeid             = intval($typeid);
        $instance->oss_crystal_domain = YII_DEBUG ?
                array("http://127.0.0.1:19081") : array("http://127.0.0.1:19081");
        return $instance;
    }

    /**
     * 格式化参数格式化成url参数
     * @param args 参数数组
     * @param $exclude_keys 排除key数组
     */
    public function formatUrlParams($args, $exclude_keys = []) {
        $buff = "";
        foreach ($args as $k => $v) {
            if (!in_array($k, $exclude_keys) && $v != "") {
                $buff .= $k . "=" . rawurlencode($v) . "&";
            }
        }
        return trim($buff, "&");
    }

    /**
     * 获取签名
     * @param args 参数数组
     * @return 签名
     */
    public function getSign($add, $uid, $origin = '') {
        if ($this->appid && $this->private_key) {
            $args   = array('uid' => $uid, 'act_id' => $this->appid, 'add' => $add);
            ksort($args); //签名步骤一：按字典序排序参数
            //$string = $this->formatUrlParams($args, ['sign', 'r']); //r、sign不参与签名            
            $string = $this->formatUrlParams($args, ['sign', 'r']) . "&sign={$this->private_key}"; //签名步骤二：在string后加入KEY            
            return md5($string); //签名步骤三：MD5加密
        }
        throw new Exception("OSS CRYSTAL Action Id or Private Key is undefined!");
    }

    /**
     * //主键id
      private Integer id;
      //用户id
      private String userId;
      //资产类型id
      private String assetId;
      //资产类型code
      private String assetCode;
      //资产总额
      private BigDecimal totalAmount;
      //可用资产
      private BigDecimal avalibleAmount;
      //冻结资产
      private BigDecimal freezeAmount;
      //用户可充值状态 1-可充值、2-不可充值
      private Integer depositStatus;
      //用户可提现状态：1-可提现、2-不可提现
      private Integer withdrawStatus;
      //用户可转账状态：1-可转账、2-不可转账
      private Integer transferStatus;
      //是否展示该资产:1-展示，2-不展示
      private Integer showFlag;
     * get asset of userid
     * @param int $userid user id
     * @return int  the result
     */
    public function getAssertByUserid($userid, $crypto = "GXC") {
        try {
            $aop                = new \app\modules\mineraward\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $aop->signType      = "RSA2";
            $result             = null;
            $params             = [];
            foreach ($this->oss_crystal_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/blockcity/assetList";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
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
            if (!is_float($amount)) {
                throw new Exception('Param $number must be a numeric!');
            } elseif ($amount == 0) {
                return array('r' => 0, 'rd' => 'OK');
            }
            $aop                = new \app\modules\mineraward\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $aop->signType      = "RSA2";
            $result             = null;
            $params             = [];
            if (!$orderId) {
                $orderId = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
            }
            $oldamount = $this->getAmountByUserid($userid, $assetCode);
            foreach ($this->oss_crystal_domain as $item) {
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
                var_dump($result);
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

    /**
     * keep account function
     * @param type $userid
     * @param type $withdraw draw or not
     * @param type $amount draw or save amount
     * @param type $ctime 
     * @param type $type
     * @param type $origin
     * @param type $ext
     * @param type $device_id
     */
    protected function saveAccount($userid, $withdraw, $amount, $type = CollectRecord::ERROR, $origin = '', $ext = '', $device_id = null) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            CollectRecord::KeepAccount($userid, $withdraw, $amount, time(), $type, $origin, $ext, $device_id);
        } catch (Exception $exc) {
            CUtil::writeLog($func, 99, 'insert data to ' . CollectRecord::getTableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', 'asset');
            $this->sendWarning(date('Y-m-d H:i:s') . " " . $exc->getMessage(), "出入账异常");
        }
    }

    protected function sendWarning($msg, $title) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            $addr_array[] = array('mail' => '546427000@qq.com', 'name' => 'Steven');
            TSendmail::sendWarning($addr_array, $msg, $title);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', 'email');
        }
    }

}

?>