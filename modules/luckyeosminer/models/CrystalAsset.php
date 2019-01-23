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
use yii\base\Exception;
use app\modules\luckyeosminer\models\TSendmail;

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
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS => 'eosluckymniner',
    );

    /**
     *
     * the private key
     */
    public static $OSS_CRYSTAL_PRIVATE_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS =>
        "-----BEGIN PRIVATE KEY-----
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
-----END PRIVATE KEY-----"
    );

    /**
     *
     * the private key
     */
    public static $OSS_CRYSTAL_PUBLIC_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS =>
        "-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEApsjc0cjw8r1U/qEqEXzA
Kbbmz9nqyKXEkkb8gQxOnFBdfKSzRIn+ZQWrdFJrQI29qo4CP0OxAtExNcuFGKIW
qD2qCJ2ID+iqyTcR47YOq5hzjjNiCRdt4ilPhukO7OhKJqC33Aw1gsZNNSmL7mW6
wgz2x7HOUtWXzruznBa2bIRJdRERv2QfmZTua6MUuW1rxNCk8DAT6kd0V2zeNCxm
yOJNg4RKdU5bszxMtwf4HyndbJ8bEXg3qmBR0yLVNO6IuhfWgFcoG7F7gh1WeW29
UILxsTuy1mLcA88m3laYVuhAPqsB254Xm3D9KzWH24oKRCwFQFGhmmFNfDxNTxIY
7wIDAQAB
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
    public $appid = "eosluckymniner";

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
            $domain                = Yii::$app->params['eos_pay_domain'];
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

    protected function sendWarning($msg, $title) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            TSendmail::sendWarningMailNow(['546427000@qq.com'], $msg, $title);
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
        try {
            $aop                = new \app\modules\luckyeosminer\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $result             = null;
            $params             = [];
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/eos/blockInfo";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
                    $params["timestamp"] = time();
                    $params["blockNum"]  = $blockNum;
                    $result              = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $data = $result['data'];
                        /**
                          "blockNum": 38905737,
                          "blockHash": "0251a7890a60553c9472f51894ef070e362993f5d6e552b5559fb7bb8b8d890e",
                          "timestamp": "2019-01-23T07:49:05.500",
                          "lastIrreversibleBlockNum": 38905402
                         */
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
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
     * return data : ["blockNum": 38905737,
      "blockHash": "0251a7890a60553c9472f51894ef070e362993f5d6e552b5559fb7bb8b8d890e",
      "timestamp": "2019-01-23T07:49:05.500",
      "lastIrreversibleBlockNum": 38905402]
     * @param type $blockNum
     * @return array 
     * @throws Exception
     */
    public function getBetList($account = '', $page = 0, $size = 100) {
        try {
            $aop                = new \app\modules\luckyeosminer\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $result             = null;
            $params             = [];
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
                        /**
                          "assetCode": "EOS",
                          "betTxid": "7f9e9344574d5741f257a393ac687ec269d619d2ee5703047db6402505effff9",
                          "betAccount": "dahuanghuang",
                          "betBlockNum": 24266182,
                          "startBlockNum": null,
                          "endBlockNum": null,
                          "betAmount": 0.001,
                          "iron": 0,
                          "silver": 0,
                          "gold": 0,
                          "diamond": 0,
                          "memo": "",
                          "luckyNum": null,
                          "betTime": 1548143183529,
                          "chainTime": "2018-10-30T05:51:32.500",
                          "betStatus": 2,
                          "tranType": 1,
                          "betRemark": "下注",
                          "rewardStatus": 1,
                          "rewardTxid": null,
                          "rewardAmount": null,
                          "rewardFee": null,
                          "rewardTime": null,
                          "payStatus": 1,
                          "backTxid": null,
                          "backAmount": null,
                          "backTime": null,
                          "backStatus": 1,
                          "rewardBackFrom": null,
                          "version": 3
                         */
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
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
    public function getDoSettle($roundid, $turnid, $startBlockNum, $endBlockNum, $luckyNum, $upperLimit, $lowerLimit) {
        try {
            $aop                = new \app\modules\luckyeosminer\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $result             = null;
            $params             = [];
            $periodNum          = $roundid * 1000 + $turnid;

            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl         = "{$item}/eos/doSettle";
                    //组装系统参数
                    $params["appId"]         = $this->appid;
                    $params["timestamp"]     = time();
                    $params["periodNum"]     = $periodNum;
                    $params["startBlockNum"] = $startBlockNum;
                    $params["endBlockNum"]   = $endBlockNum;
                    $params["luckyNum"]      = $luckyNum;
                    $params["upperLimit"]    = $upperLimit;
                    $params["lowerLimit"]    = $lowerLimit;
                    $result                  = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        return array('r' => 0, 'rd' => 'OK');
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
    public function getSettleInfo($roundid, $turnid) {
        try {
            $aop                = new \app\modules\luckyeosminer\components\AopClient();
            $aop->rsaPrivateKey = $this->private_key;
            $aop->appId         = $this->appid;
            $result             = null;
            $params             = [];
            $periodNum          = $roundid * 1000 + $turnid;
            foreach ($this->oss_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $aop->gatewayUrl     = "{$item}/eos/settleInfo";
                    //组装系统参数
                    $params["appId"]     = $this->appid;
                    $params["timestamp"] = time();
                    $params["periodNum"] = $periodNum;
                    $result              = $aop->execute([], $params);
                    if ($result && $result['code'] == "100") {
                        $data = $result['data'];
                        /**
                          "betList": [],
                          "settleInfo": {
                          "periodNum": 11,
                          "startBlockNum": 1,
                          "endBlockNum": 10,
                          "luckyNum": 3,
                          "upperLimit": 100,
                          "lowerLimit": 0.5,
                          "settleStatus": 3,
                          "rewardPool": null,
                          "backReward": null,
                          "platformProfit": null,
                          "rate": null,
                          "remark": null,
                          "version": 1
                          }
                         */
                        return array('r' => 0, 'rd' => 'OK', 'data' => $data);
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

}

?>