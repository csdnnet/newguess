<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\luckyln\models;

use Yii;
use app\models\CUtil;
use app\modules\luckyln\models\CollectRecord;
use yii\base\Exception;
use app\modules\luckyln\models\TSendmail;
use app\modules\luckyln\components\AopClient;

class CrystalAsset extends CollectRecord {

    const SUPPORT_CRYPTO = "USDT";

    /**
     * time out of the OSS server
     */
    const OSS_TIMEOUT              = 2; //
    /**
     * issues rooted in history
     */
    const GAME_GUESS_GEWEL_AWARD   = CollectRecord::GAME_GUESS_GEWEL_AWARD; //猜宝石奖励
    const GAME_GUESS_GEWEL_COST    = CollectRecord::GAME_GUESS_GEWEL_COST; //猜宝石消费
    const GAME_GUESS_GEWEL_BACK    = CollectRecord::GAME_GUESS_GEWEL_BACK; //猜宝石押注返还
    const HAVEST_TYPE_PAY          = 1;
    const HAVEST_TYPE_WITHDRAW     = 2;
    const HAVEST_TYPE_PUT          = 3;
    const HAVEST_TYPE_GET          = 4;
    const HAVEST_TYPE_SHARED_AWARD = 5;
    const HAVEST_TYPE_RETURN_AWARD = 6;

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

    public function getAssetyCacheKey($userid, $crypto) {
        return "user_asset_" . $userid . "_" . $crypto;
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
    public function getAssertByUserid($userid, $crypto = false, $fresh = false) {
        try {
            if (YII_ENV_DEV) {
                return ['r' => 0, 'rd' => 'ok', 'crypto' => 0];
            }
            $crypto = $crypto ? $crypto : strtolower(self::SUPPORT_CRYPTO);
            $result = null;
            $params = [];
            $ret    = false;

            $cache = \Yii::$app->redisCache;
            $key   = $this->getAssetyCacheKey($userid, $crypto);
            $info  = false; //$cache->get($key);
            if (!$info || $fresh) {
                $curl = new \linslin\yii2\curl\Curl();
                foreach ($this->oss_domain as $item) {
                    for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                        $ret                 = FALSE;
                        $url                 = "{$item}/lbank/user/balance";
                        //组装系统参数
                        $params["token"]     = TGameUser::getToken($userid);
                        $params["assetCode"] = strtolower($crypto);
                        $params["timestamp"] = time();
                        $result              = $curl->setPostParams($params)->post($url);
                        if ($result) {
                            $ret = json_decode($result, TRUE);
                        }
                        if ($ret && isset($ret['code']) && $ret['code'] == "100") {
                            $info = $ret['data'];
                            $cache->set($key, $info, 30);
                        }
                    }
                }
            }

            if ($info) {
                $balance = $info['balance'];
                return ['r' => 0, 'rd' => 'ok', 'crypto' => isset($balance[$crypto]) ? $balance[$crypto] : 0];
            }
            if ($ret && isset($ret['code'])) {
                return ['r' => -1, 'rd' => "code:" . $ret['code'] . "msg:" . $ret['message']];
            }
            throw new Exception("获取账户信息异常：" . 'param:' . json_encode($params) . ' result:' . $result);
        } catch (Exception $ex) {
            CUtil::writeLog(__FUNCTION__, 0, 'Exception:' . json_encode($ex->getMessage()), 1, 'error', __METHOD__);
            $this->sendWarning(date('Y-m-d H:i:s') . " Msg:" . $ex->getMessage(), "getAssertByUserid  异常");
            return array('r' => 99, 'rd' => '系统错误:' . $ex->getMessage());
        }
    }

    public function getAmountByUserid($userid, $crypto, $fresh = false) {
        $ret   = $this->getAssertByUserid($userid, $crypto, $fresh = false);
        if ($ret && $ret['r'] == 0) {
            return $ret['crypto'];
        }
        return 0;
    }

    /**
     * 
     * @param type $userid
     * @param type $type
     * @param type $crypto
     * @param type $amount
     * @return type
     * @throws Exception
     */
    public function harvest($userid, $type, $amount = 0) {
        try {
            if (abs($amount) < 0.01) {
                return array('r' => 0, 'rd' => 'OK');
            }
            $crypto    = strtolower(self::SUPPORT_CRYPTO);
            $amount    = floor($amount * 1000) / 1000;
            $amount    = strval(sprintf("%01.3f", $amount));
            $result    = null;
            $params    = [];
            $ret       = false;
            $oldamount = $this->getAmountByUserid($userid, $crypto);
            $curl      = new \linslin\yii2\curl\Curl();
            foreach ($this->oss_domain as $item) {
                $url = "{$item}/lbank/deposit";
                if (in_array($type, [self::HAVEST_TYPE_GET, self::HAVEST_TYPE_WITHDRAW, self::HAVEST_TYPE_RETURN_AWARD, self::HAVEST_TYPE_SHARED_AWARD])) {
                    $url = "{$item}/lbank/withdraw";
                } elseif ($oldamount - $amount < 0) {
                    return array('r' => 104, 'rd' => "余额不足");
                }
                //组装系统参数appId+userId+type+assetCode+amount+timestamp+bizId
                $params["userId"]    = $userid;
                $params["token"]     = TGameUser::getToken($userid);
                $params["assetCode"] = strtolower($crypto);
                $params["amount"]    = $amount;
                $params["timestamp"] = time();
                $result              = $curl->setPostParams($params)->post($url);
                if ($result) {
                    $ret = json_decode($result, TRUE);
                }

                if (!$ret && ($this->getAmountByUserid($userid, $crypto, true) != $oldamount)) {// time out and crystal is changed
                    return array('r' => 106, 'rd' => "资产更新异常，请联系客服");
                } elseif ($ret && isset($ret['code']) && $ret['code'] == 100) {
                    $data    = $ret['data'];
                    $orderId = $data['orderNo'];
                    $this->saveAccount($userid, $type, $amount, $orderId, 1, time());
                    return array('r' => 0, 'rd' => 'OK', 'orderid' => $orderId);
                } elseif ($ret && isset($ret['code']) && isset($ret['code'])) {
                    CUtil::writeLog(__FUNCTION__, 0, 'param:' . json_encode($params) . ' result:' . json_encode($ret), 1, 'error', __METHOD__);
                    switch ($ret['code']) {
                        case 104:
                            return array('r' => 104, 'rd' => "余额不足");
                        case 105:
                            return array('r' => 105, 'rd' => "提现异常，请联系客服");
                        case 106:
                            return array('r' => 106, 'rd' => "资产更新异常，请联系客服");
                    }
                    return array('r' => -1, 'rd' => $ret['message']);
                }
            }
            throw new Exception(" 结算超时异常Userid：{$userid},{$crypto}:{$amount},Type:{$type},Param:" . json_encode($params) . " result:" . ($result));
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
            TSendmail::sendWarningMailNow(['546427000@qq.com'], $title, $msg);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', __METHOD__);
        }
    }

}

?>