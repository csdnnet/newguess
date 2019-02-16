<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\mineraward\models;

use Yii;
use app\models\CUtil;
use app\modules\mineraward\models\CollectRecord;
use yii\base\Exception;
use app\modules\mineraward\models\TSendmail;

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
    public $oss_domain;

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
    public $pay_type         = null;
    private static $instance = [];

    /**
     * @param Int game type 1： jewel guess
     * 默认水晶支付、查询
     */
    public static function getInstance($typeid = 0) {
        if (!isset(self::$OSS_CRYSTAL_ACTION[$typeid]) || !isset(self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid])) {
            throw new Exception("OSS CRYSTAL Action id or private key type={$typeid} is undefined!");
        }
        if (!isset(self::$instance[$typeid])) {
            $instance              = new CrystalAsset();
            $instance->appid       = self::$OSS_CRYSTAL_ACTION[$typeid];
            $instance->private_key = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
            $instance->public_key  = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
            $instance->typeid      = intval($typeid);
            $domain                = Yii::$app->params['gxc_pay_domain'];
            $domains               = [];
            if (!is_array($domain)) {
                $domains[] = $domain;
            } else {
                $domains = $domain;
            }
            $instance->oss_domain    = $domains;
            self::$instance[$typeid] = $instance;
        }
        return self::$instance[$typeid];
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
            $result             = null;
            $params             = [];
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/blockcity/assetList";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
                    $params["userId"]    = TGameUser::getUIDByUserId($userid);
                    $params["timestamp"] = time();
                    $result              = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $datalist = $result['data'];
                        foreach ($datalist as $value) {
                            if ($value['assetCode'] == $crypto) {
                                return array('r' => 0, 'rd' => 'OK', 'crypto' => floor(floatval($value['avalibleAmount']) * 1000) / 1000);
                            }
                        }
                    }
                }
            }
            throw new Exception(" OSS 获取账户信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getAssertByUserid  异常");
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

    const HAVEST_TYPE_PAY          = 1;
    const HAVEST_TYPE_WITHDRAW     = 2;
    const HAVEST_TYPE_PUT          = 3;
    const HAVEST_TYPE_GET          = 4;
    const HAVEST_TYPE_SHARED_AWARD = 5;
    const HAVEST_TYPE_RETURN_AWARD = 6;

    /**
     * 
     * @param type $userid
     * @param type $type
     * @param type $assetCode
     * @param type $amount
     * @param string $orderId
     * @param type $ext
     * @return type
     * @throws Exception
     */
    public function harvest($userid, $type, $amount = 0, $assetCode = "GXC", $orderId = null, $ext = '') {
        try {
            if (abs($amount) < 0.01) {
                return array('r' => 0, 'rd' => 'OK');
            }
            $amount             = floor($amount * 1000) / 1000;
            $amount             = strval(sprintf("%01.3f", $amount));
            $aop                = new \app\modules\mineraward\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $result             = null;
            $params             = [];
            if (!$orderId) {
                $orderId = date("YmdHis") . (100000000 + \app\components\CRedis::getUniqueNumber());
            }
            $oldamount = $this->getAmountByUserid($userid, $assetCode);
            foreach ($this->oss_domain as $item) {
                $aop->gatewayUrl     = "{$item}/blockcity/assetUpdate";
                //组装系统参数appId+userId+type+assetCode+amount+timestamp+bizId
                $params["appId"]     = $this->appid;
                $params["userId"]    = TGameUser::getUIDByUserId($userid);
                $params["type"]      = $type;
                $params["assetCode"] = $assetCode;
                $params["amount"]    = $amount;
                $params["timestamp"] = time();
                $params["bizId"]     = $orderId;
                $result              = $aop->execute([], $params);
                if (!$result && ($this->getAmountByUserid($userid, $assetCode) != $oldamount)) {// time out and crystal is changed
                    break;
                } elseif ($result && $result['code'] == 100) {
                    $this->saveAccount($userid, $type, $amount, $orderId, 1, time());
                    return array('r' => 0, 'rd' => 'OK', 'orderid' => $orderId, 'trade_no' => $result['data']['trade_no']);
                } elseif ($result && isset($result['code'])) {
                    CUtil::writeLog(__FUNCTION__, 0, 'param:' . json_encode($params) . ' result:' . json_encode($result), 1, 'error', __METHOD__);
                    /**
                      SUCCESS("100","成功"),
                      PARAM_ERROR("101","参数不合法"),
                      SIGN_ERROR("102","签名异常"),
                      APP_ERROR("103","appid不正确"),
                      ASSET_INSUFFICIENT("104","用户可用资产不足"),
                      WITHDRAW_ERROR("105","提现异常，请联系客服"),
                      UPDATE_ERROR("106","资产更新异常，请联系客服"),
                      BALANCE_ERROR("107","商户无此资产信息或商户账户余额不足，请联系客服"),
                      ASSETFLOW_ERROR("109","资产流水入库异常，请联系客服"),
                      UNKNOW_ERROR("110","未知异常，请联系客服"),
                      NODEPOSIT_ERROR("111","资金后台维护中，请稍后进行充值"),
                      NOWITHDRAW_ERROR("112","资金后台维护中，请稍后进行提现"),
                      NOBET_ERROR("113","后台维护中，请稍后下注娱乐"),
                      NOSETTLE_ERROR("114","后台维护中，暂不支持结算"),
                     */
                    switch ($result['code']) {
                        case 104:
                            return array('r' => 104, 'rd' => "余额不足");
                        case 105:
                            return array('r' => 105, 'rd' => "提现异常，请联系客服");
                        case 106:
                            return array('r' => 106, 'rd' => "资产更新异常，请联系客服");
                    }
                    return array('r' => -1, 'rd' => $result['message']);
                }
            }
            throw new Exception(" OSS 结算超时异常Userid：{$userid},{$assetCode}:{$amount},Type:{$type},Param:" . json_encode($params) . " result:" . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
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
    protected function saveAccount($userid, $type = CollectRecord::ERROR, $amount, $orderid = '', $status = '', $ctime = 0) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            CollectRecord::KeepAccount($userid, $type, $amount, $orderid, $status, $ctime);
        } catch (Exception $exc) {
            CUtil::writeLog($func, 99, 'insert data to ' . CollectRecord::getTableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " " . $exc->getMessage(), "出入账异常");
        }
    }

    protected function sendWarning($msg, $title) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            TSendmail::sendWarningMailNow(['546427000@qq.com'], $msg, $title);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
        }
    }

    public function getBlock($blockNum = false) {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . strval($blockNum);
        $info  = $cache->get($key);
        if (!$info) {
            $curl = new \linslin\yii2\curl\Curl();
            $curl->setOption(CURLOPT_TIMEOUT, 3);
            $curl->setOption(CURLOPT_CONNECTTIMEOUT, 3);
            for ($i = 0; $i < 5; $i++) {
                foreach ($this->oss_domain as $item) {
                    $url = "{$item}/blockcity/blockInfo?blockNum={$blockNum}";
                    $ret = $curl->get($url);
                    if ($ret) {
                        $ret = json_decode($ret, true);
                        if ($ret && isset($ret['headBlockNum']) && $ret['headBlockNum'] && $ret['headBlockId'] && $ret['timestamp'] && strlen($ret['headBlockId']) > 10) {
                            $time = strtotime($ret['timestamp']) + 8 * 60 * 60;
                            $info = ['blockId' => $ret['headBlockNum'], 'blockHash' => $ret['headBlockId'], 'blockTime' => $time];
                            $cache->set($key, $info, 1);
                            break;
                        }
                    }
                }
            }
        }
        if (!$blockNum && (time() - strtotime($info['timestamp'])) > 3) {
            $gxc     = new GXCBlockService();
            $blockid = $gxc->getFreshBlockId();
            $gxcinfo = $gxc->getBlockInfo($blockid);
            $info    = ['blockId' => $gxcinfo['blockId'], 'blockHash' => $gxcinfo['blockHash'], 'blockTime' => $gxcinfo['blockTime']];
            $cache->set($key, $info, 1);
        }
        return $info;
    }

    /**
     * 获取Block number Hash info
     * @param type $blockNum
     * @return boolean
     */
    public function getHash($blockNum = false) {
        for ($i = 0; $i < 20; $i++) {
            $ret = $this->getBlock($blockNum);
            if ($ret && isset($ret['headBlockNum']) && $ret['headBlockNum'] && $ret['headBlockId'] && $ret['timestamp'] && strlen($ret['headBlockId']) > 10) {
                $time = strtotime($ret['timestamp']) + 8 * 60 * 60;
                return ['blockId' => $ret['headBlockNum'], 'blockHash' => $ret['headBlockId'], 'blockTime' => $time];
            }
            sleep(1);
        }
        return false;
    }

    /**
     * 获取最新区块
     * @return type
     * @throws \Exception
     */
    public function getNowBlock() {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . "blockinfo";
        $binfo = $cache->get($key);
        if (!$binfo) {
            for ($i = 0; $i < 10; $i++) {
                $binfo = $this->getBlock();
                if ($binfo && isset($binfo['headBlockNum']) && $binfo['headBlockNum'] && $binfo['headBlockId'] && $binfo['timestamp'] && strlen($binfo['headBlockId']) > 10) {
                    $cache->set($key, $binfo, 1);
                    return $binfo;
                }
            }
            throw new \Exception("Get Block Num error!");
        }
        return $binfo;
    }

}

?>