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
    protected static $OSS_CRYSTAL_ACTION = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS => 'gxcminer',
    );

    /**
     *
     * the private key
     */
    protected static $OSS_CRYSTAL_PRIVATE_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS =>
        'MIIEvAIBADANBgkqhkiG9w0BAQEFAASCBKYwggSiAgEAAoIBAQDb10GplEeqtUA/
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
H8Od6FpR3G8+B3khagwl0w==',
    );

    /**
     *
     * the private key
     */
    protected static $OSS_CRYSTAL_PUBLIC_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS =>
        'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA29dBqZRHqrVAP9Q6JFHl
BO5nQ2gDMVqaaAz79kfYHtQsbslYiySvlWYH7bmQM25S+nBSBxL5H9DTdsUJco5l
Q4HzbdFJCzW7BYhdlHKSpeyGSnz7C3EIUa66hdcA38fLtMQsE1ddIsRbUJMyc6Xb
zKXbKK7kG6D7gNx+hZIw5JZZTuq6bUcWG2zAY/Bhu7aCyOwyGvXynVdaLN432o2i
5QbC/1lrxsGXkNHELnYGecpge2gE+GcB68EFGwSm/PXZv6iLJd6zuyrNdPLODEoW
CSCjk8yFgeUTAO6EdSIja6RgI5PEkn8itlRdjuknAEuRpc7YP1G2icM4oX78T24m
3wIDAQAB',
    );

    /**
     * pay type
     */
    const OSS_CRYSTAL_PAY_CRYSTAL = 1; //pay crystal

    /**
     *
     * settlement action by pay type
     */

    protected static $OSS_CRYSTAL_SETTLEMENT_ACTION = array(
        self::OSS_CRYSTAL_PAY_CRYSTAL => 'crystal/add',
    );

    /**
     *
     * query typy by pay type
     */
    protected static $OSS_CRYSTAL_QUERY_ACTION = array(
        self::OSS_CRYSTAL_PAY_CRYSTAL => 'crystal/query',
    );

    /**
     *
     * OSS domain
     */
    protected $oss_crystal_domain;

    /**
     *
     * action id ,every game or other action ,you can get an action id from OSS SERVER (lujing)
     */
    protected $appid = null;

    /**
     *
     * private key ,every game or other action ,you can get a private key from OSS SERVER (lujing)
     */
    protected $private_key = null;
    protected $public_key  = null;

    /**
     * type id
     */
    protected $typeid = -1;

    /**
     *
     * action pay type 
     */
    protected $pay_type = null;

    /**
     * @param Int game type 1： jewel guess
     * 默认水晶支付、查询
     */
    public static function getInstance($typeid = 0, $paytype = self::OSS_CRYSTAL_PAY_CRYSTAL) {
        if (!isset(self::$OSS_CRYSTAL_ACTION[$typeid]) || !isset(self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid])) {
            throw new Exception("OSS CRYSTAL Action id or private key type={$typeid} is undefined!");
        }
        if (!isset(self::$OSS_CRYSTAL_QUERY_ACTION[$paytype])) {
            throw new Exception("OSS CRYSTAL Pay type={$typeid} is undefined!");
        }

        $instance                     = new CrystalAsset();
        $instance->appid              = self::$OSS_CRYSTAL_ACTION[$typeid];
        $instance->private_key        = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
        $instance->public_key         = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
        $instance->pay_type           = intval($paytype);
        $instance->typeid             = intval($typeid);
        $instance->oss_crystal_domain = YII_DEBUG ?
                array("http://oss.crystal.com/", "http://10.10.30.107/", "http://10.10.159.200/") : array("http://10.65.9.6/", "http://10.65.9.7/"); //10.10.30.107  oss.crystal.com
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
     * get asset of userid
     * @param int $userid user id
     * @return int  the result
     */
    public function getAssertByUserid($userid, $devtype = GANDROID_ID) {
        return array('r' => 0, 'rd' => 'OK', 'crypto' => 100000);
        try {
            $param = "r=" . self::$OSS_CRYSTAL_QUERY_ACTION[$this->pay_type] . "&uid={$userid}";
            foreach ($this->oss_crystal_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop                  = new \app\modules\mineraward\components\AopClient();
                    $aop->alipayPublicKey = $this->public_key; //
                    $aop->rsaPrivateKey   = $this->private_key; //
                    $aop->gatewayUrl      = "http://domain/blockcity/assetList";
                    $aop->appId           = $this->appid;

                    // $r                    = json_decode(CUtil::curl_get($item . "?{$param}", self::OSS_TIMEOUT), true);
                    if ($r && $r['iRet'] == 0) {
                        if (intval($this->pay_type) == self::OSS_CRYSTAL_PAY_CRYSTAL) {
                            return array('r' => 0, 'rd' => 'OK', 'crypto' => $r['result']['crypto']);
                        }
                    }
                }
            }
            if (isset($r) && $r) {
                CUtil::writeLog(__FUNCTION__, 0, 'param:' . $param . ' result:' . json_encode($r), 1, 'error', 'asset');
                return array('r' => $r['iRet'], 'rd' => $r['result']);
            }
            throw new Exception(" OSS 获取账户信息异常：" . 'param:' . $param . ' result:' . json_encode($r) . " param:{$param}");
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', 'asset');
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getAssertByUserid  异常");
            return array('r' => 99, 'rd' => '系统错误');
        }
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
    public function harvest($userid, $number, $type, $origin = GANDROID_ID, $device_id = null, $ext = '') {
        return array('r' => 0, 'rd' => 'OK', 'orderid' => "1111111111111111111");
        try {
            if (!is_numeric($number)) {
                throw new Exception('Param $number must be a numeric!');
            } elseif ($number == 0) {
                return array('r' => 0, 'rd' => 'OK');
            }
            $args     = array('uid' => $userid, 'act_id' => $this->appid, 'add' => $number, 'sign' => $this->getSign($number, $userid, $origin));
            $param    = "r=" . self::$OSS_CRYSTAL_SETTLEMENT_ACTION[$this->pay_type] . "&" . $this->formatUrlParams($args);
            $oldcryst = $this->getAssertByUserid($userid);
            foreach ($this->oss_crystal_domain as $item) {
                $r = json_decode(CUtil::curl_get($item . "?{$param}", self::OSS_TIMEOUT), true);
                if (!$r && ($this->getAssertByUserid($userid) != $oldcryst)) {// time out and crystal is changed
                    break;
                } elseif ($r && isset($r['iRet']) && ($r['iRet'] == 0)) { //0:OK，-2001:crystal is not enough
                    $this->saveAccount($userid, ($number > 0 ? 0 : 1), abs($number), $type, $origin, $ext . " \torder id:" . (isset($result['sOrder_id']) ? $result['sOrder_id'] : ''), $device_id);
                    return array('r' => 0, 'rd' => 'OK', 'orderid' => isset($r['sOrder_id']) ? $r['sOrder_id'] : '');
                } elseif ($r && isset($r['iRet'])) {
                    CUtil::writeLog(__FUNCTION__, 0, 'param:' . $param . ' result:' . json_encode($r), 1, 'error', 'asset');
                    return array('r' => $r['iRet'], 'rd' => json_encode($r));
                }
            }
            throw new Exception(" OSS 结算超时异常Userid：{$userid},Crystal:{$number},Type:{$type},Param:{$param}");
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
        switch (intval($this->pay_type)) {
            case self::OSS_CRYSTAL_PAY_CRYSTAL:
                try {
                    CollectRecord::KeepAccount($userid, $withdraw, $amount, time(), $type, $origin, $ext, $device_id);
                } catch (Exception $exc) {
                    CUtil::writeLog($func, 99, 'insert data to ' . CollectRecord::getTableName() . ' error:' . $exc->getMessage(), microtime(TRUE) - $start, 'error', 'asset');
                    $this->sendWarning(date('Y-m-d H:i:s') . " " . $exc->getMessage(), "出入账异常");
                }
                break;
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