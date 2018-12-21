<?php

/**
 * Created by PhpStorm.
 * User: Steven
 * Date: 2016/1/9
 * Time: 18:21
 */

namespace app\modules\mineraward\models;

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
    const OSS_CRYSTAL_GAME_JEWEL_GUESS    = 1;
    const OSS_SILVER_GAME_JEWEL_GUESS     = 2;
    const OSS_SILVER_GAME_JEWEL_GUESS_PER = 3;
    const OSS_SILVER_GAME_JEWEL_GUESS_PC  = 4;
    const OSS_SILVER_GAME_GUESS           = 10;

    /**
     *
     * the action id
     */
    protected static $OSS_CRYSTAL_ACTION = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS    => '1',
        self::OSS_SILVER_GAME_JEWEL_GUESS     => '2',
        self::OSS_SILVER_GAME_JEWEL_GUESS_PER => '9',
        self::OSS_SILVER_GAME_JEWEL_GUESS_PC  => '1',
        self::OSS_SILVER_GAME_GUESS           => '3',
    );

    /**
     *
     * the private key
     */
    protected static $OSS_CRYSTAL_PRIVATE_KEY = array(
        self::OSS_CRYSTAL_GAME_JEWEL_GUESS    => '59a1f9d544b740335f860b716e9f3d36',
        self::OSS_SILVER_GAME_JEWEL_GUESS     => '83b8a302454ffdb191f7c146b6c13993',
        self::OSS_SILVER_GAME_JEWEL_GUESS_PER => 'e0048964d9e21c8723c4e26797c303b4',
        self::OSS_SILVER_GAME_JEWEL_GUESS_PC  => '20d5655f74a0f7712319b1da24841762',
        self::OSS_SILVER_GAME_GUESS           => '1d6b3603a00628d0c7e35a5cebdb03b5'
    );

    /**
     * pay type
     */
    const OSS_CRYSTAL_PAY_CRYSTAL        = 1; //pay crystal
    const OSS_CRYSTAL_PAY_DIAMOND        = 2; // pay diamond
    const OSS_CRYSTAL_PAY_SILVER         = 3; // pay silver
    const OSS_CRYSTAL_PAY_VIRTUAL_SILVER = 4; // pay virtual silver

    /**
     *
     * settlement action by pay type
     */

    protected static $OSS_CRYSTAL_SETTLEMENT_ACTION = array(
        self::OSS_CRYSTAL_PAY_CRYSTAL => 'crystal/add',
        self::OSS_CRYSTAL_PAY_DIAMOND => 'crystal/addDiamond',
        self::OSS_CRYSTAL_PAY_SILVER  => 'crystal/addSilver',
    );

    /**
     *
     * query typy by pay type
     */
    protected static $OSS_CRYSTAL_QUERY_ACTION = array(
        self::OSS_CRYSTAL_PAY_CRYSTAL => 'crystal/query',
        self::OSS_CRYSTAL_PAY_DIAMOND => 'crystal/queryDiamond',
        self::OSS_CRYSTAL_PAY_SILVER  => 'crystal/querySilver',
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
    protected $action_id = null;

    /**
     *
     * private key ,every game or other action ,you can get a private key from OSS SERVER (lujing)
     */
    protected $private_key = null;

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
        $instance->action_id          = self::$OSS_CRYSTAL_ACTION[$typeid];
        $instance->private_key        = self::$OSS_CRYSTAL_PRIVATE_KEY[$typeid];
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
        if ($this->action_id && $this->private_key) {
            $args = array('uid' => $uid, 'act_id' => $this->action_id, 'add' => $add);
            if ($this->pay_type == self::OSS_CRYSTAL_PAY_SILVER) {
                $type         = $origin ? $origin : Controller::device_typeid();
                $args['type'] = $type;
            }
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
        try {
            $param = "r=" . self::$OSS_CRYSTAL_QUERY_ACTION[$this->pay_type] . "&uid={$userid}";
            if ($this->pay_type == self::OSS_CRYSTAL_PAY_SILVER) {
                $param .= "&type=" . ($devtype) . "&act_id={$this->action_id}"; // android or ios
            }
            foreach ($this->oss_crystal_domain as $item) {
                for ($t = 0; $t < 2; $t++) {//every domain try 2 times
                    $r = json_decode(CUtil::curl_get($item . "?{$param}", self::OSS_TIMEOUT), true);
                    if ($r && $r['iRet'] == 0) {
                        if (intval($this->pay_type) == self::OSS_CRYSTAL_PAY_SILVER) {
                            $asset = (isset($r['result']['sm']) ? $r['result']['sm'] : 0) + ( $devtype == GIOS_ID ? (isset($r['result']['sf_ios']) ? $r['result']['sf_ios'] : 0) : (isset($r['result']['sf_android']) ? $r['result']['sf_android'] : 0));
                            return array('r' => 0, 'rd' => 'OK', 'crystal' => $asset);
                        } elseif (intval($this->pay_type) == self::OSS_CRYSTAL_PAY_CRYSTAL) {
                            return array('r' => 0, 'rd' => 'OK', 'unget_crystal' => $r['result']['unget_crystal'], 'crystal' => $r['result']['crystal']);
                        } elseif (intval($this->pay_type) == self::OSS_CRYSTAL_PAY_VIRTUAL_SILVER) {
                            return array('r' => 0, 'rd' => 'OK', 'crystal' => $r['result']['silver']);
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
        try {
            if (!is_numeric($number)) {
                throw new Exception('Param $number must be a numeric!');
            } elseif ($number == 0) {
                return array('r' => 0, 'rd' => 'OK');
            }
            $args = array('uid' => $userid, 'act_id' => $this->action_id, 'add' => $number, 'sign' => $this->getSign($number, $userid, $origin));
            if ($this->pay_type == self::OSS_CRYSTAL_PAY_SILVER) {
                $args['type'] = $origin; // android and ios or other
            }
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
            case self::OSS_CRYSTAL_PAY_SILVER:
                if (!$withdraw) {
                    CSilverUser::getInstance()->updateDailySilverIncome2($userid, abs($amount), $origin);
                }
                break;
            case self::OSS_CRYSTAL_PAY_DIAMOND:
            case self::OSS_CRYSTAL_PAY_VIRTUAL_SILVER:
                break;
        }
    }

    protected function sendWarning($msg, $title) {
        list($func, $start) = array(__FUNCTION__, microtime(TRUE));
        try {
            $addr_array[] = array('mail' => 'yanjun@xunlei.com', 'name' => 'Steven');
            $addr_array[] = array('mail' => 'gaoyi@xunlei.com', 'name' => '高义');
            $addr_array[] = array('mail' => 'lujing@xunlei.com', 'name' => '鲁静');
            $addr_array[] = array('mail' => '546427000@qq.com', 'name' => 'Steven');
            TSendmail::sendWarning($addr_array, $msg, $title);
        } catch (Exception $exc) {
            CUtil::writeLog(__FUNCTION__, 0, 'Email Exception:' . json_encode($exc->getMessage()), microtime(TRUE) - $start, 'error', 'email');
        }
    }

}

?>