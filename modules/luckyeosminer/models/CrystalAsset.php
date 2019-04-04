<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\luckyeosminer\models;

use Yii;
use app\models\CUtil;
use app\modules\luckyeosminer\models\CollectRecord;
use \Exception;
use app\modules\luckyeosminer\models\TSendmail;
use app\modules\luckyeosminer\components\AopClient;

class CrystalAsset extends CollectRecord {

    const SUPPORT_CRYPTO = "EOS";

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
    const OSS_CRYSTAL_ACTION = 'luckyminer_eos';

    /**
     *
     * the private key
     */
    const OSS_CRYSTAL_PRIVATE_KEY = "-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCmyNzRyPDyvVT+
oSoRfMAptubP2erIpcSSRvyBDE6cUF18pLNEif5lBat0UmtAjb2qjgI/Q7EC0TE1
y4UYohaoPaoInYgP6KrJNxHjtg6rmHOOM2IJF23iKU+G6Q7s6EomoLfcDDWCxk01
KYvuZbrCDPbHsc5S1ZfOu7OcFrZshEl1ERG/ZB+ZlO5roxS5bWvE0KTwMBPqR3RX
bN40LGbI4k2DhEp1TluzPEy3B/gfKd1snxsReDeqYFHTItU07oi6F9aAVygbsXuC
HVZ5bb1QgvGxO7LWYtwDzybeVphW6EA+qwHbnhebcP0rNYfbigpELAVAUaGaYU18
PE1PEhjvAgMBAAECggEAXPEoJPvOUebyO2dCUzZqu5RCMWflr2S5Ey7dvWhHUlJy
lmgNwk8H5fHv5sWbIQEbxbSXSfwF42UCAFFm3SBOcfjTDTQEQ6FLsw+uN3AX4sX0
9zRpGFnnERYmTC8J8zlLQRVlAAoJs9Of6NU7NmGYXlTtHMFYEc8XZswwvfXmOLfl
C5M5RSoQUHKcUO+q43K7z2xh7gViFDpyr+ruxhl8JMRaF9GAdodwvW8XUmi1UqpY
j1gE1Ek9hINqLtbsEVAwR4dq8NF0QgsXyXcvxjphRU6KbNPCwESalPZoZVX8KRr9
LAgfpK6CW8KqnaadbjHhissA9HfHPFgYQ7mq+tEhGQKBgQDQ7XGpdsZB/HyN480I
AoooZzgD+tIUNiQJUEIWy1VAYcgoM3UUk/pADXLCOv52oFd301qtOMuNrvgEtthA
qL2QLnbY1cEPgkFkEio+rvotlqysKQA39ILGHcp6iLX+f9M250Ni2WT6LinJHc5G
pAFqLzMR9ABFb4Onzt9qpgRkewKBgQDMXLGQQANyRy9u+w+mOatzS+41EBfEr1xv
bzw6aO4DirqR58BdIIkOn+EaJq/uY0+t1eIBUhMKohANOP7DrdCa15oMSzsm86D2
0UIIuy0f87XKazfRIQl1J+jATMAc6AChIOqkHPMsFtWzP13ark2kDTre/OEPbL2G
TZ5H12v1HQKBgAwlYbA6aXg4l30gOzE2BJYougbxM/lc1Gd+NPliRMiDZsF/jFTv
7WJ/5aYJC/YViEA9F05uuNa5z01m29eWd77EFMCyXJDsP6TzsWUHgx/XXJ59m7el
DV07KiRJglsTT1Iny7EZdlddC6zXgMB2lGZ56/wlNUbUHtFIo5Btql+1AoGAUR/6
3OiMdbEMg2HmtHXwObTKuwXIaauzZgkiP42n7oAD0CfPlSh1P/j3wwnYjSmfV8Kw
FRYfuPjcpmMZv1Qgm1c7L+YtdSkBnPk03YJwR17Xq6MkZUBYIMnW+398Q/1VQqFu
g/d6EOZ/rshY2ZaX+6fE1wBL13OzSL1HN/2sPYECgYEAweHy3kdFPBeGvF4S4b5a
zUS8iUdW8uTFYyUEH2k/9OGTvsfupptJkAZ7+LEL90BZauIazKBHEfW/zUlNpEQZ
pBXBw+WhQF+O3o11dw4o4aiOLfQgfD2vNil+V3Cj5zk3IXC4FlKjCDWmKIo2/nNi
+ooaDrOo6+Kms5avn9mdPN0=
-----END PRIVATE KEY-----";

    /**
     *
     * the private key
     */
    const OSS_CRYSTAL_PUBLIC_KEY = "-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEApsjc0cjw8r1U/qEqEXzA
Kbbmz9nqyKXEkkb8gQxOnFBdfKSzRIn+ZQWrdFJrQI29qo4CP0OxAtExNcuFGKIW
qD2qCJ2ID+iqyTcR47YOq5hzjjNiCRdt4ilPhukO7OhKJqC33Aw1gsZNNSmL7mW6
wgz2x7HOUtWXzruznBa2bIRJdRERv2QfmZTua6MUuW1rxNCk8DAT6kd0V2zeNCxm
yOJNg4RKdU5bszxMtwf4HyndbJ8bEXg3qmBR0yLVNO6IuhfWgFcoG7F7gh1WeW29
UILxsTuy1mLcA88m3laYVuhAPqsB254Xm3D9KzWH24oKRCwFQFGhmmFNfDxNTxIY
7wIDAQAB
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
            $domain                = Yii::$app->params['eos_pay_domain'];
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
        $service = new EOSBlockService();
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
                    $aop->gatewayUrl     = "{$item}/eos/betList";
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
                    $aop->gatewayUrl     = "{$item}/eos/betPage";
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
    public function getDoSettle($roundid, $turnid, $startBlockNum, $endBlockNum, $lotteryBlockNum, $luckyNum, $upperLimit = 100, $lowerLimit = 0.1) {
        try {
            $aop       = $this->aop;
            $result    = null;
            $params    = [];
            $periodNum = $roundid * 1000 + $turnid;
            if (YII_ENV_DEV) {
                return array('r' => 0, 'rd' => 'OK');
            }
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl           = "{$item}/eos/doSettle";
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
                    $aop->gatewayUrl     = "{$item}/eos/settleInfo";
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
                    $aop->gatewayUrl         = "{$item}/eos/realBet";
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