<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\luckygxcminer\models;

use Yii;
use app\models\CUtil;
use app\modules\luckygxcminer\models\CollectRecord;
use \Exception;
use app\modules\luckygxcminer\models\TSendmail;
use app\modules\luckygxcminer\components\AopClient;

class CrystalAsset extends CollectRecord {

    const SUPPORT_CRYPTO = "GXC";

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
    const OSS_CRYSTAL_ACTION = 'gxcminer';

    /**
     *
     * the private key
     */
    const OSS_CRYSTAL_PRIVATE_KEY = "-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDJ/r1AIGX2MlIa
zy+SnFOqaMDnG4UOHlZU1jc35qrfN+y4uEq0RM3iXoEiaPKP6Y3JlSqJ18uMpUBV
me2/7NUGdv8vwR3cVYXGB4n62HgnxR9nKmjU1D3bdhsgacf3u9M6NjNp8RkzwgL6
B8xzMJdfwWJWCCviqiSR+xYZ7Moc9knbJvr+uRF01LLRPCVWYCgfQ7X8th5tMSYG
XIrREtpdKJU9pkRkAMhgoIC6b7+XY3+Zf0iHDUwyoRNOqo20M9SWdoSN7DJGc9+j
nqiVNgUEzLnE1DXmRRcY9b8f2H7bs3G1C+jUW/1Ejhn1uk+qg+ziJWjlDvt9HkDq
elH7r6sXAgMBAAECggEBALY1KKeo0fDEMZXnYKViiIIGXkPaaipzKTL7zPGLDIWw
X8O80f5Mtl9FGj1c57jzV6gH+0g+NWmYQzE0WecvjnV3b/e2vuXa64HXmRqCm9hc
E1ivQ8L/9RB7ODsD0JLihcZT0Ar3peEvWBoMYNtjcJi6y6aJVnTvP2/DS4t1Mlfu
I0hcDZGiNtIZZK8HNFBXj4M4GXqDAVitoytalTYyAm0zZjPxwCd4T3SjjrUiesHw
5Bbh9aE/xShEnATpSSLT5hpA2Gn/MxzlAYUKa5edKzFpdqQjV15skTkDysj6auz5
sP3cAeoJAFHn5hjDqk/9kN7dhRh1/ym0l6Yqy9wH5TkCgYEA8vJnkUsnThdxPRAg
sSoPbauOQotQsoD+ZKReNjRuV2NRhNBXHtB3B0Q0zi6aIM9wthLdJhT9ND74ZdBE
eLs/r5LjDaDkFRRD3/3kLfQ2EvMk+/1C6RHaGmVJqsnTauVaJTb0D2NnDzit0blj
aw/AMYQb/JZGwBbL/s8/9zE9d1MCgYEA1NkQ3jHcqxmpAutIDRKbOG2w8/ZNdky1
uXvzcQL27wXRl9dfrgfMbgUE6OBvw/XC27bs+piqpvwOebRMQVdaEcTfQ+bLE58C
g8JGUDvzd1oI8ydGExouTW9qms8Ml3UXrjJm9UFTvO5zOtSLkmkqLTqYXGb7/ZSL
hrNsDw6o2K0CgYAuuDT4eOZfGxz4rDBNQZRj97jMzTPAkBPb0MwZSm3pujzD+Li4
QUiSiihJeibDpoC7UtdaanDi6jUkhy+TtBakMfAd/9G8x//hhFasC6mWbVGwb9y9
K2Sw7MeE43kXtnFmdLHsf6YjBDhQ+4DF5uqD2y7ynQeQCxJBtyNK6xox5wKBgCwu
stWsvAW4WeEFPfuYtSfNfUHnCsVXvxE1rZ7z4pZTOuKuDmptq/3ahN5iWFDxHvXE
zwRl1Ga9Q7P3vSyDGWs+1qmdquHzy+3V0gqtpyhLRDhVGrK0aJAiZJqmCBMYd0Xt
qHmYie1aAglgPWiy89JXq3Di38QPpbbcX73waRQxAoGADGqTHaUJRkHVur+tP9eI
+glUWaIG/KZsGBJ1Z61LOZf4n5UVRkGctv6p85888QI/yFsLnGWaOjeUQOG4CF6N
LqfEg70+Lffm80eCpnIe6ke6OW8hUAb5/AWOzPCTI/uVO5A1/h1WBV/JRvlnx8TO
LnxdZ/DW5x8bqVwJSdDynBs=
-----END PRIVATE KEY-----";

    /**
     *
     * the private key
     */
    const OSS_CRYSTAL_PUBLIC_KEY = "-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAyf69QCBl9jJSGs8vkpxT
qmjA5xuFDh5WVNY3N+aq3zfsuLhKtETN4l6BImjyj+mNyZUqidfLjKVAVZntv+zV
Bnb/L8Ed3FWFxgeJ+th4J8UfZypo1NQ923YbIGnH97vTOjYzafEZM8IC+gfMczCX
X8FiVggr4qokkfsWGezKHPZJ2yb6/rkRdNSy0TwlVmAoH0O1/LYebTEmBlyK0RLa
XSiVPaZEZADIYKCAum+/l2N/mX9Ihw1MMqETTqqNtDPUlnaEjewyRnPfo56olTYF
BMy5xNQ15kUXGPW/H9h+27NxtQvo1Fv9RI4Z9bpPqoPs4iVo5Q77fR5A6npR+6+r
FwIDAQAB
-----END PUBLIC KEY-----";

    /**
     *
     * OSS domain
     */
    private $oss_domain;

    /**
     *
     * action id ,every game or other action ,you can get an action id from OSS SERVER (lujing)
     */
    private $appid = null;

    /**
     *
     * private key ,every game or other action ,you can get a private key from OSS SERVER (lujing)
     */
    private $private_key = null;
    private $public_key  = null;

    /**
     *
     * action pay type 
     */
    private static $instance = false;
    private $aop;

    /**
     * @param Int game type 1： jewel guess
     * 默认水晶支付、查询
     */
    public static function getInstance() {
        if (!self::$instance) {
            $instance              = new CrystalAsset();
            $instance->appid       = self::OSS_CRYSTAL_ACTION;
            $instance->private_key = self::OSS_CRYSTAL_PRIVATE_KEY;
            $instance->public_key  = self::OSS_CRYSTAL_PRIVATE_KEY;
            $domain                = Yii::$app->params['gxc_pay_domain'];
            $domains               = [];
            if (!is_array($domain)) {
                $domains[] = $domain;
            } else {
                $domains = $domain;
            }
            $instance->oss_domain         = $domains;
            $instance->aop                = new AopClient();
            $instance->aop->rsaPrivateKey = self::OSS_CRYSTAL_PRIVATE_KEY;
            $instance->aop->appId         = self::OSS_CRYSTAL_ACTION;
            self::$instance               = $instance;
        }
        return self::$instance;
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

    protected function sendWarning($msg, $title) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            TSendmail::sendWarningMailNow(['546427000@qq.com'], $title, $msg);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
        }
    }

    /**
     * 
     * return data : ["blockNum": 38905737,
      "blockHash": "0251a7890a60553c9472f51894ef070e362993f5d6e552b5559fb7bb8b8d890e",
      "timestamp": "2019-01-23T07:49:05.500",
      "lastIrreversibleBlockNum": 38905402]
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getBlock($blockNum = '') {
        $service = new GXCBlockService();
        if ($blockNum) {
            return $service->getBlockInfo($blockNum);
        }
        return $service->getNewBlockInfo();
    }

    /**
     * 
     * return data : ["blockNum": 38905737,
      "blockHash": "0251a7890a60553c9472f51894ef070e362993f5d6e552b5559fb7bb8b8d890e",
      "timestamp": "2019-01-23T07:49:05.500",
      "lastIrreversibleBlockNum": 38905402]
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getBetList($account = '') {
        try {
            $aop    = $this->aop;
            $result = null;
            $params = [];
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/gxc/betList";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
                    $params["timestamp"] = time();
                    $params["account"]   = $account;
                    $params["page"]      = $page;
                    $params["size"]      = $size;
                    $result              = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $data = $result['data'];
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
                    } elseif ($result && isset($result['code'])) {
                        return array('r' => $result['code'], 'rd' => $result['message']);
                    }
                }
            }
            throw new Exception(" 获取区块信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getBlock  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    /**
     * 
     * return data : ["blockNum": 38905737,
      "blockHash": "0251a7890a60553c9472f51894ef070e362993f5d6e552b5559fb7bb8b8d890e",
      "timestamp": "2019-01-23T07:49:05.500",
      "lastIrreversibleBlockNum": 38905402]
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getBetPage($account = '', $page = 0, $size = 100) {
        try {
            $aop    = $this->aop;
            $result = null;
            $params = [];
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/gxc/betPage";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
                    $params["timestamp"] = time();
                    $params["account"]   = $account;
                    $params["page"]      = $page;
                    $params["size"]      = $size;
                    $result              = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $data = $result['data'];
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
                    } elseif ($result && isset($result['code'])) {
                        return array('r' => $result['code'], 'rd' => $result['message']);
                    }
                }
            }
            throw new Exception(" 获取区块信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getBlock  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    /**
     * 
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getDoSettle($roundid, $turnid, $startBlockNum, $endBlockNum, $lotteryBlockNum, $luckyNum, $upperLimit = 200, $lowerLimit = 1) {
        try {
            $aop       = $this->aop;
            $result    = null;
            $params    = [];
            $periodNum = $roundid * 1000 + $turnid;
            if(YII_ENV_DEV){
                        return array('r' => 0, 'rd' => 'OK');
            }
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl           = "{$item}/gxc/doSettle";
                    //组装系统参数
                    $params["appId"]           = $this->appid;
                    $params["timestamp"]       = time();
                    $params["periodNum"]       = $periodNum;
                    $params["startBlockNum"]   = $startBlockNum;
                    $params["endBlockNum"]     = $endBlockNum;
                    $params["lotteryBlockNum"] = $lotteryBlockNum;
                    $params["luckyNum"]        = $luckyNum;
                    $upperLimit                = floor($upperLimit * 10000) / 10000;
                    $upperLimit                = strval(sprintf("%01.4f", $upperLimit));
                    $params["upperLimit"]      = $upperLimit;
                    $lowerLimit                = floor($lowerLimit * 10000) / 10000;
                    $lowerLimit                = strval(sprintf("%01.4f", $lowerLimit));
                    $params["lowerLimit"]      = $lowerLimit;
                    $result                    = $aop->execute([], $params);

                    if ($result && isset($result['code']) && ($result['code'] == "100" || $result['code'] == "105")) {
                        return array('r' => 0, 'rd' => 'OK');
                    } elseif ($result && isset($result['code'])) {
                        return array('r' => $result['code'], 'rd' => $result['message']);
                    }
                }
            }
            throw new Exception(" OSS 获取区块信息异常：Url" . $aop->gatewayUrl . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getBlock  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    /**
     * 
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getSettleInfo($roundid, $turnid) {
        try {
            $aop       = $this->aop;
            $result    = null;
            $params    = [];
            $periodNum = $roundid * 1000 + $turnid;
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/gxc/settleInfo";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
                    $params["timestamp"] = time();
                    $params["periodNum"] = $periodNum;
                    $result              = $aop->execute([], $params);
                    if ($result && isset($result['code']) && $result['code'] == "100") {
                        $data = $result['data'];
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
                    } elseif ($result && isset($result['code'])) {
                        return array('r' => $result['code'], 'rd' => $result['message']);
                    }
                }
            }
            throw new Exception(" OSS 获取区块信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getBlock  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    /**
     * 
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getRealBet($startBlockNum, $endBlockNum) {
        try {
            $aop    = $this->aop;
            $result = null;
            $params = [];
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl         = "{$item}/gxc/realBet";
                    //组装系统参数
                    $params["appId"]         = $this->appid;
                    $params["timestamp"]     = time();
                    $params["startBlockNum"] = $startBlockNum;
                    $params["endBlockNum"]   = $endBlockNum;
                    $result                  = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $data = $result['data'];
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
                    } elseif ($result && isset($result['code'])) {
                        return array('r' => $result['code'], 'rd' => $result['message']);
                    }
                }
            }
            throw new Exception(" OSS 获取区块信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getBlock  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    /**
     * 
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getRewardPool($startBlockNum, $endBlockNum) {
        try {
            $aop    = $this->aop;
            $result = null;
            $params = [];
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl         = "{$item}/gxc/realBet";
                    //组装系统参数
                    $params["appId"]         = $this->appid;
                    $params["timestamp"]     = time();
                    $params["startBlockNum"] = $startBlockNum;
                    $params["endBlockNum"]   = $endBlockNum;
                    $result                  = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $data = $result['data'];
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
                    } elseif ($result && isset($result['code'])) {
                        return array('r' => $result['code'], 'rd' => $result['message']);
                    }
                }
            }
            throw new Exception(" OSS 获取区块信息异常：" . 'param:' . json_encode($params) . ' result:' . json_encode($result));
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getBlock  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    private function getPoolKey($roundid, $turnid) {
        return __METHOD__ . "_pool" . "_" . $roundid . "_" . $turnid;
    }

    public function getPool() {
        $filecache = Yii::$app->redisCache;
        $round     = TGuessJewelRound::getLastResultRound();
        $rid       = $round['roundid'];
        $tid       = $round['turnid'];
        $key       = $this->getPoolKey($rid, $tid);
        $pool      = $filecache->get($key);
        if (!$pool) {
            $t    = $tid;
            $r    = $rid;
            $info = $this->getSettleInfo($r, $t);
            if ($info && $info['r'] == 0) {
                $data       = $info['data'];
                $settleInfo = $data['settleInfo'];
                $pool       = $settleInfo['rewardPool'];
                $filecache->set($key, $pool, 180);
            } else {
                $t    = $tid == 1 ? TGuessJewelRound::MAXROUNDID : ($tid - 1);
                $r    = $tid == 1 ? ($rid - 1) : $rid;
                $key  = $this->getPoolKey($r, $t);
                $pool = $filecache->get($key);
                if (!$pool) {
                    $info = $this->getSettleInfo($r, $t);
                    if ($info && $info['r'] == 0) {
                        $data       = $info['data'];
                        $settleInfo = $data['settleInfo'];
                        $pool       = $settleInfo['rewardPool'];
                        $filecache->set($key, $pool, 180);
                    }
                }
            }
        }
        return $pool ? $pool : 0;
    }

}

?>