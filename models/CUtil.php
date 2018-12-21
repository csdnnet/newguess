<?php

namespace app\models;

use Yii;
//use app\models\CUtil;
use app\models\CError;
use app\components\CRedis;

/**
 * 小功能接口类
 * @author luoyinquan
 */
class CUtil {

    // 正则表达式类型
    const REG_PHONE = 0;        // 手机号码
    const REG_VERIFYCODE = 1;        // 手机验证码
    const REG_EMAIL = 2;        // 电子邮箱
    const REG_PASSWORD = 3;        // 交易密码（32位md5值）
    const REG_LANIP = 4;        // 内网IP地址串
    const REG_CDKEY = 5;        // CDKEY（32个字节16进制串）
    const REG_ORDERID = 6;        // 订单ID
    const REG_USERID = 7;        // 用户ID
    const REG_ADDRESS = 8;        // 收货地址

    /**
     * 检查字符串格式是否正确
     * @param $str 字符串
     * @param $type 字符串类型
     * @return true格式正确，fasle不正确
     */

    static public function reg_valid($str, $type) {
        switch ($type) {
            case self::REG_PHONE:
                $pattern = '/^(11|12|13|14|15|16|17|18|19)[\d]{9}$/';
                break;
            case self::REG_VERIFYCODE:
                $pattern = '/^[a-zA-Z0-9]{1,32}$/';
                break;
            case self::REG_EMAIL:
                $pattern = '/^[a-zA-Z0-9_\-\.]+@[a-zA-Z0-9_-]+(\.[a-zA-Z0-9_-]+)+$/';
                break;
            case self::REG_PASSWORD:
                $pattern = '/^[a-zA-Z0-9]{32}$/';
                break;
            case self::REG_LANIP:
                $pattern = '/^((192\.168|172\.([1][6-9]|[2]\d|3[01]))(\.([2][0-4]\d|[2][5][0-5]|[01]?\d?\d)){2}|10(\.([2][0-4]\d|[2][5][0-5]|[01]?\d?\d)){3})$/';
                break;
            case self::REG_CDKEY:
                $pattern = '/^BM[a-zA-Z0-9]{32}$/i';
                break;
            case self::REG_ORDERID:
                $pattern = '/^[a-zA-Z0-9]{1,30}$/';
                break;
            case self::REG_USERID:
                $pattern = '/^\d{1,30}$/';
                break;
            case self::REG_ADDRESS:
                $pattern = '/select|update|delete|exec|count|"|=|;|>|<|%/i';
                break;
            default:
                return false;
        }

        if (!preg_match($pattern, $str)) {
            Yii::error($type . ' format error', __METHOD__);
            return false;
        } else {
            return true;
        }
    }

    /**
     * 发起get请求
     * @param $url
     * @param $timeout 超时时间(s)
     */
    static public function curl_get($url, $timeout = 10, $headers = null, $cookie = "") {
        $func = __FUNCTION__;
        $start = microtime(TRUE);

        $cl = curl_init($url);
        curl_setopt($cl, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($cl, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($cl, CURLOPT_RETURNTRANSFER, true); // 获取数据返回
        if (!empty($headers)) {
            curl_setopt($cl, CURLOPT_HTTPHEADER, $headers);
        }
        if (!empty($cookie)) {
            curl_setopt($cl, CURLOPT_COOKIE, $cookie);
        }

        $result = curl_exec($cl);
        if (curl_errno($cl)) { // 发生错误
            CUtil::writeLog($func, 99, 'curl error: ' . curl_error($cl) . ',url:' . $url, microtime(TRUE) - $start, 'error', __METHOD__);
        }
        //curl_close($cl);
        $httpCode = @curl_getinfo($cl, CURLINFO_HTTP_CODE);
        $curlErrNo = @curl_errno($cl);
        $curlErr = @curl_error($cl);
        curl_close($cl);
        //print($result . "\r\n");
        if ($httpCode == "0") {
            // Time out
            //throw new Exception("Curl error number:" . $curlErrNo . " , Curl error details:" . $curlErr );
            return FALSE;
        } else if ($httpCode != "200") {
            // We did send the notifition out and got a non-200 response
            //throw new Exception("Http code:" . $httpCode .  " details:" . $result);
            return FALSE;
        } else {
            return $result;
        }
        //return $result;
    }

    /**
     * 发起post请求
     * @param $url
     * @param $body post数据
     * @param $headers 头部信息数组,如：array("User-Agent: NuSOAP/0.6.6',
      "Content-Type: text/xml; charset=UTF-8");
     * @param $timeout 超时时间(s)
     */
    static public function curl_post($url, $body, $headers = null, $timeout = 10, $bhttps = FALSE) {
        $func = __FUNCTION__;
        $start = microtime(TRUE);

        $cl = curl_init($url);
        curl_setopt_array($cl, array(
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_TIMEOUT => $timeout,
            //CURLOPT_TIMEOUT_MS => 100,
            CURLOPT_RETURNTRANSFER => 1
        ));
        if ($bhttps) {
            curl_setopt($cl, CURLOPT_SSL_VERIFYPEER, FALSE);    // https请求 不验证证书和hosts
            curl_setopt($cl, CURLOPT_SSL_VERIFYHOST, FALSE);
        }
        if (!empty($headers)) {
            curl_setopt($cl, CURLOPT_HTTPHEADER, $headers);
        }
        $result = curl_exec($cl);
        if (curl_errno($cl)) { // 发生错误
            CUtil::writeLog($func, 99, 'curl errno:' . curl_errno($cl) . ', error: ' . curl_error($cl) . ',url:' . $url, microtime(TRUE) - $start, 'error', __METHOD__);
        }
        //var_dump($result);
        //curl_close($cl);
        $httpCode = @curl_getinfo($cl, CURLINFO_HTTP_CODE);
        $curlErrNo = @curl_errno($cl);
        $curlErr = @curl_error($cl);
        curl_close($cl);
        //print($result . "\r\n");
        if ($httpCode == "0") {
            // Time out
            //throw new Exception("Curl error number:" . $curlErrNo . " , Curl error details:" . $curlErr );
            return FALSE;
        } else if ($httpCode != "200") {
            // We did send the notifition out and got a non-200 response
            //throw new Exception("Http code:" . $httpCode .  " details:" . $result);
            return FALSE;
        } else {
            return $result;
        }
        //return $result;
    }

    /**
     * 发起post请求,并将curl errno透传给调用方
     * @param $url
     * @param $body post数据
     * @param $headers 头部信息数组,如：array("User-Agent: NuSOAP/0.6.6',
      "Content-Type: text/xml; charset=UTF-8");
     * @param $timeout 超时时间(s)
     */
    static public function curl_post_notify_err($url, $body, $headers = null, $timeout = 10) {
        $func = __FUNCTION__;
        $start = microtime(TRUE);

        $cl = curl_init($url);
        curl_setopt_array($cl, array(
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_TIMEOUT => $timeout,
            //CURLOPT_TIMEOUT_MS => 100,
            CURLOPT_RETURNTRANSFER => 1
        ));
        if (!empty($headers)) {
            curl_setopt($cl, CURLOPT_HTTPHEADER, $headers);
        }
        $result = curl_exec($cl);
        $err = curl_errno($cl); //http://php.net/manual/zh/function.curl-errno.php
        if ($err) { // 发生错误
            CUtil::writeLog($func, 99, 'curl error: ' . $err . ',url:' . $url, microtime(TRUE) - $start, 'error', __METHOD__);
        }
        curl_close($cl);
        return array('r' => $err, 'data' => $result);
    }

    /**
     * 获取IP所在地
     * @param $queryIP 待查询IP
     * @return IP所在地 (如：广东省深圳市)
     */
    static public function getIPLocation($queryIP) {
        if (self::reg_valid($queryIP, self::REG_LANIP)) {
            //return Yii::t('string', 'lanip');
            return 'lanip';
        }
        if ($queryIP == '127.0.0.1') {
            //return Yii::t('string', 'localhost');
            return 'localhost';
        }
        $url = 'http://ip.taobao.com/service/getIpInfo.php?ip=' . $queryIP;
        $result = self::curl_get($url);
        if (empty($result)) {
            return '';
        }
        /**
         * $result:
         *  {"code":0,"data":{"country":"中国","country_id":"CN","area":"华南",
         *  "area_id":"800000","region":"广东省","region_id":"440000","city":"深圳市",
         *  "city_id":"440300","county":"","county_id":"-1","isp":"电信","isp_id":"100017","ip":"1.2.3.4"}}
         */
        $array = json_decode($result, true);

        //var_dump($array);
        if (@$array['code'] == 0 && @$array['data']['city']) {
            return $array['data']['region'] . $array['data']['city'];
        } else {
            //return Yii::t('string', 'unknown');
            return 'unknown';
        }
    }

    /**
     * [废弃]该接口经常超时。。。，换下面的接口。
     * 获取IP所在地城市
     * @param $queryIP 待查询IP
     * @return 城市名 (如：深圳市)
     */
    static public function getIPCity_taobao($queryIP) {
        $func = __FUNCTION__;
        $start = microtime(TRUE);
        $url = "http://ip.taobao.com/service/getIpInfo.php?ip={$queryIP}";
        $result = self::curl_get($url);
        if (empty($result)) {
            CUtil::writeLog($func, 99, "getIpInfo failed", microtime(TRUE) - $start, 'error', __METHOD__);
            //return Yii::t('string', 'unknown');
            return '';
        }
        /**
         * $result:
         *  {"code":0,"data":{"country":"中国","country_id":"CN","area":"华南",
         *  "area_id":"800000","region":"广东省","region_id":"440000","city":"深圳市",
         *  "city_id":"440300","county":"","county_id":"-1","isp":"电信","isp_id":"100017","ip":"1.2.3.4"}}
         */
        $array = json_decode($result, true);
        //var_dump($array);
        if ($array['code'] == 0 && isset($array['data']['city'])) {
            return $array['data']['city'];
        } else {
            CUtil::writeLog($func, 99, @json_encode($array), microtime(TRUE) - $start, 'error', __METHOD__);
            //return Yii::t('string', 'unknown');
            return '';
        }
    }

    /**
     * [该接口平均耗时0.09s]
     * 获取IP所在地城市
     * @param $queryIP 待查询IP
     * @return 城市名 (如：深圳市)
     */
    static public function getIPCity_sina($queryIP) {
        $func = __FUNCTION__;
        $start = microtime(TRUE);
        $url = "http://int.dpool.sina.com.cn/iplookup/iplookup.php?ip={$queryIP}";
        $result = self::curl_get($url, 3);
        $result = self::str2utf8($result);
        /*
         * $result:
         * 1	-1	-1	中国	广东	深圳
         */
        //echo $result;
        if (!empty($result)) {
            $arr = preg_split("/[\s]+/", $result);
            //var_dump($arr);
            $city = isset($arr[5]) ? $arr[5] : '';
            if (!empty($city)) {
                $last_char = mb_substr($city, -1, 1, 'utf-8');
                if ($last_char != "市") {
                    $city .= "市";
                }
            }
            return $city;
        } else {
            CUtil::writeLog($func, 99, "iplookup failed", microtime(TRUE) - $start, 'error', __METHOD__);
            return '';
        }
    }

    /**
     * [该接口平均耗时0.06s] TODO:该接口获取的城市名不准确。
     * 获取IP所在地城市
     * @param $queryIP 待查询IP
     * @return 城市名 (如：深圳市)
     */
    static public function getIPCity_126($queryIP) {
        $func = __FUNCTION__;
        $start = microtime(TRUE);
        $url = "http://ip.ws.126.net/ipquery?ip={$queryIP}";
        $result = self::curl_get($url);
        if (empty($result)) {
            CUtil::writeLog($func, 99, "getIpInfo failed", microtime(TRUE) - $start, 'error', __METHOD__);
            //return Yii::t('string', 'unknown');
            return '';
        }
        $result = self::str2utf8($result);
        /**
         * $result:
         * var lo="北京市", lc="朝阳区"; var localAddress={city:"朝阳区", province:"北京市"};
         */
        $match = array();
        //TODO:该接口获取的城市名不准确，如果获取到省份则返回省份。
        if (preg_match("/province:\"([^\"]+)\"/i", $result, $match)) {
            $province = isset($match[1]) ? $match[1] : '';
            return $province;
        } elseif (preg_match("/city:\"([^\"]+)\"/i", $result, $match)) {
            $city = isset($match[1]) ? $match[1] : '';
            return $city;
        } else {
            return '';
        }
    }

    /**
     * 字符串转换成utf8编码
     */
    static public function str2utf8($str) {
        $encode_set = array('ASCII', 'UTF-8', 'GB2312', 'GBK', 'BIG5'); // EUC-CN<=>GB2312
        $encode = mb_detect_encoding($str, $encode_set);
        if (!in_array($encode, $encode_set)) {
            $encode = 'GB2312';
        }
        if ($encode != 'UTF-8') {
            $str = iconv($encode, 'UTF-8', $str);
        }
        return $str;
    }

    /**
     * 获取IP所在地城市
     * @param $queryIP 待查询IP
     * @return 城市名 (如：深圳市)
     */
    static public function getIPCity($queryIP) {
        $city = self::getIPCity_sina($queryIP);
        if (!empty($city)) {
            return $city;
        }
        return self::getIPCity_126($queryIP);
    }

    const ISP_DX = 0; // 电信
    const ISP_YD = 1; // 移动
    const ISP_LT = 2; // 联通
    const ISP_OTHER = 3; // 其他

    /**
     * 获取运营商ID
     * @param $queryIP 待查询IP
     * @return 0电信，1移动，2联通，3其他
     */

    static public function getISPID($queryIP) {
        $url = 'http://ip.taobao.com/service/getIpInfo.php?ip=' . $queryIP;
        $result = self::curl_get($url);
        if (empty($result)) {
            return '';
        }
        /*
         * $result:
         *  {"code":0,"data":{"country":"中国","country_id":"CN","area":"华南",
         *  "area_id":"800000","region":"广东省","region_id":"440000","city":"深圳市",
         *  "city_id":"440300","county":"","county_id":"-1","isp":"电信","isp_id":"100017","ip":"1.2.3.4"}}
         */
        $array = json_decode($result, true);
        if ($array['code'] == 0) {
            if ($array['data']['isp'] == '电信' || $array['data']['isp_id'] == 100017) {
                return self::ISP_DX;
            } elseif ($array['data']['isp'] == '移动' || $array['data']['isp_id'] == 100025) {
                return self::ISP_YD;
            } elseif ($array['data']['isp'] == '联通' || $array['data']['isp_id'] == 100026) {
                return self::ISP_LT;
            } else {
                return self::ISP_OTHER;
            }
        } else {
            return self::ISP_OTHER;
        }
    }

    /**
     * 生成验证码
     * @param $len 验证码长度
     * @return 生成的验证串
     */
    static public function createVerifyCode($len) {
        $str = "0,1,2,3,4,5,6,7,8,9,A,B,C,D,E,F,G,H,I,J,K,L,M,N,O,P,Q,R,S,T,U,V,W,X,Y,Z";
        $list = explode(",", $str);
        $cmax = count($list) - 1;
        $verifyCode = '';
        for ($i = 0; $i < $len; $i++) {
            $randnum = mt_rand(0, $cmax);
            $verifyCode .= $list[$randnum];
        }
        return $verifyCode;
    }

    /**
     * 格式化邮箱地址
     * @param $mail 邮箱地址(luoyinquan@xunlei.com)
     * @return luo*******@xunlei.com
     */
    static public function formatMail($mail) {
        $str = '';
        list($name, $domain) = explode('@', $mail);
        $name_len = strlen($name);
        if ($name_len <= 3) {
            for ($i = 0; $i < $name_len; $i++)
                $str .= '*';
            $str .= '@' . $domain;
        } else {
            $str .= substr($name, 0, 3);
            for ($i = 0; $i < $name_len - 3; $i++)
                $str .= '*';
            $str .= '@' . $domain;
        }
        return $str;
    }

    /**
     * sha512加密
     * @param $str 待加密的字符串
     * @return 加密后的字符串(128个字节)
     */
    static public function sha512($str) {
        return openssl_digest($str, "sha512");
    }

    /**
     * sha256加密
     * @param $str 待加密的字符串
     * @return 加密后的字符串(64个字节)
     */
    static public function sha256($str) {
        return openssl_digest($str, "sha256");
    }

    /**
     * 记录日志
     * @param $func     : 接口名称
     * @param $ret      : 返回码
     * @param $msg      : 详细信息
     * @param $time     : 调用接口所花时间
     * @param $level    : 日志等级
     * @param $category : 日志分类
     */
    static public function writeLog($func, $ret, $msg, $time, $level, $category) {
        /* $logMsg['func'] = $func;
          $logMsg['ret'] = $ret;
          $logMsg['msg'] = $msg;
          $logMsg['time'] = $time;
         *
         */
        $logMsg = "{\"f\":\"$func\",\"r\":\"$ret\",\"rd\":\"$msg\",\"t\":$time}";
        try {
            //Yii::log(json_encode($logMsg), $level, $category);
            if ($level == 'trace') {
                Yii::trace($logMsg, $category);
            } elseif ($level == 'info') {
                Yii::info($logMsg, $category);
            } elseif ($level == 'warning') {
                Yii::warning($logMsg, $category);
            } elseif ($level == 'error') {
                Yii::error($logMsg, $category);
            }
        } catch (Exception $ec) {
            //Yii::log(json_encode($logMsg), $level);
            Yii::error($logMsg, $category);
        }
    }

    static public function writePayLog($func, $ret, $msg, $time, $orderId, $userId, $level, $category) {
        $logMsg['func'] = $func;
        $logMsg['ret'] = $ret;
        $logMsg['msg'] = $msg;
        $logMsg['time'] = $time;

        $data['orderId'] = $orderId;
        $data['userId'] = $userId;
        $data['message'] = json_encode($logMsg);
        Yii::log(json_encode($data), $level, $category);
    }

    /**
     * 发送告警短信
     * @param $phone 手机号码
     * @param $message 短信内容
     */
    static public function sendAlertSms($phone, $message) {
        $smsService = new CSmsService($phone);
        $smsService->sendSms($message, 'alert');
    }

    /**
     * 发送邮件(支持群发)
     * @param $sendto 发送到邮箱地址 单个 or 多个array(array('mail','name')...)发送到邮箱地址，称呼
     * @param $subject 邮件主题
     * @param $subject 邮件正文
     * @param $type 邮件类型，common(普通)、alert(告警)
     * @return true成功，false失败
     */
    static public function sendMail($sendto, $subject, $message, $type = 'common') {
        Yii::$app->mailer->Host = 'smtp.xunlei.com';
        Yii::$app->mailer->IsSMTP();
        Yii::$app->mailer->SMTPAuth = true;
        Yii::$app->mailer->CharSet = 'UTF-8';
        Yii::$app->mailer->Encoding = 'base64';
        Yii::$app->mailer->From = Yii::$app->params['mailSenderAddr'];
        //Yii::$app->mailer->FromName = Yii::$app->params['mailSenderName'];
        Yii::$app->mailer->FromName = Yii::t('string', 'mail_nickname');
        Yii::$app->mailer->Username = Yii::$app->params['mailSenderName'];  // 这里输入发件地址的用户名
        Yii::$app->mailer->Password = Yii::$app->params['mailSenderPwd'];    // 这里输入发件地址的密码
        Yii::$app->mailer->AddReplyTo(Yii::$app->params['mailSenderAddr']);

        if (!is_array($sendto)) {
            if (!self::reg_valid($sendto, self::REG_EMAIL)) {
                return FALSE;
            }
            // 发送邮件次数限制(告警邮件不做频率限制)
            if ($type !== 'alert' && !self::checkFrequency(CUtil::CMD_CHECK_SENDMAIL, array('email' => $sendto))) {
                Yii::log('sendmail over limit', 'error', 'CUtil');
                return FALSE;
            }
            // 单独发送
            Yii::$app->mailer->AddAddress($sendto);
        } else {
            foreach ($sendto as $value) {
                if (!self::reg_valid($value['mail'], self::REG_EMAIL)) {
                    return FALSE;
                }
                // 构造群邮件接收人,第一个参数是邮箱地址，第二个参数是称呼
                Yii::$app->mailer->AddAddress($value['mail'], $value['name']);
            }
        }

        Yii::$app->mailer->Subject = $subject;
        Yii::$app->mailer->Body = $message;
        $ret = Yii::$app->mailer->Send();
        //var_dump($ret);
        return $ret;
    }

    /**
     * 发送HTML邮件(支持群发)
     * @param $sendto 发送到邮箱地址 单个 or 多个array(array('mail','name')...)发送到邮箱地址，称呼
     * @param $subject 邮件主题
     * @param $subject 邮件正文
     * @return true成功，false失败
     */
    static public function sendHtmlMail($sendto, $subject, $message) {
        Yii::$app->mailer->Host = 'smtp.xunlei.com';
        Yii::$app->mailer->IsSMTP();
        Yii::$app->mailer->SMTPAuth = true;
        Yii::$app->mailer->CharSet = 'UTF-8';
        Yii::$app->mailer->Encoding = 'base64';
        Yii::$app->mailer->ContentType = 'text/html';
        Yii::$app->mailer->From = Yii::$app->params['mailSenderAddr'];
        //Yii::$app->mailer->FromName = Yii::$app->params['mailSenderName'];
        Yii::$app->mailer->FromName = Yii::t('string', 'mail_nickname');
        Yii::$app->mailer->Username = Yii::$app->params['mailSenderName'];  // 这里输入发件地址的用户名
        Yii::$app->mailer->Password = Yii::$app->params['mailSenderPwd'];    // 这里输入发件地址的密码
        Yii::$app->mailer->AddReplyTo(Yii::$app->params['mailSenderAddr']);

        if (!is_array($sendto)) {
            if (!self::reg_valid($sendto, self::REG_EMAIL)) {
                return FALSE;
            }
            // 单独发送
            Yii::$app->mailer->AddAddress($sendto);
        } else {
            foreach ($sendto as $value) {
                if (!self::reg_valid($value['mail'], self::REG_EMAIL)) {
                    return FALSE;
                }
                // 构造群邮件接收人,第一个参数是邮箱地址，第二个参数是称呼
                Yii::$app->mailer->AddAddress($value['mail'], $value['name']);
            }
        }

        Yii::$app->mailer->Subject = $subject;
        Yii::$app->mailer->Body = $message;
        $ret = Yii::$app->mailer->Send();
        //var_dump($ret);
        return $ret;
    }

    /**
     * 发送告警邮件
     * @param $msg
     * @param $category
     * @param $level
     */
    public static function sendAlertMail($msg, $category, $level = 'error') {
        $msg = date('Y-m-d H:i:s') . " [$level] " . $msg;
        $addrs = array();
        switch ($category) {
            case 'wxhb':
                $addrs[] = array('mail' => '252381921@qq.com', 'name' => '罗印泉');
                $addrs[] = array('mail' => 'gaoyi@xunlei.com', 'name' => '高义');
                self::sendMail($addrs, "提现后台告警", $msg);
                break;
            default:
                break;
        }
    }

    const CMD_CHECKPWD = 0; // 检查密码输入错误次数限制
    const CMD_CHECKSMS = 1; // 检查短信发送次数限制
    const CMD_CHECK_SENDMAIL = 2; // 检查发送邮件次数限制
    const CMD_CHECK_IP_QUA = 3; // 检查IP抽资格频率限制
    const CMD_CHECK_DRAWCASH = 4; // 检查提现频率限制
    const CMD_CHECK_BIND_ZQB = 5; // 检查绑定赚钱宝频率限制
    const CMD_CHECK_SENDVOICECODE = 6; // 检查发送语音验证码频率限制
    const CMD_CHECK_FUNC_CALL = 7; //接口调用频率限制  r=mine/devices_stat

    /**
     * 检查频率限制
     * @param $type 命令类型
     * @param $args 参数数组
     * @return FALSE已超限，TRUE未超限
     */

    static public function checkFrequency($type, $args = array()) {
        switch ($type) {
            case self::CMD_CHECKPWD: // 输入密码错误次数(每30分钟最多5次)
                $cmdInfo['cmd'] = 'checkpassword';
                $cmdInfo['account'] = $args['userid'];
                break;
            case self::CMD_CHECKSMS: // 发送短信次数限制(每天最多100条)
                $cmdInfo['cmd'] = 'checkmessagecount';
                $cmdInfo['phone'] = $args['phone'];
                break;
            case self::CMD_CHECK_SENDMAIL: // 发送邮件次数限制(每天最多100条)
                $cmdInfo['cmd'] = 'checkcommon';
                $cmdInfo['type'] = 'sendmail';
                $cmdInfo['commondata'] = $args['email'];
                break;
            case self::CMD_CHECK_IP_QUA: // 同一个IP抽资格频率限制(每天可以抽中5次资格)
                $cmdInfo['cmd'] = 'checkcommon';
                $cmdInfo['type'] = 'ip_qua';
                $cmdInfo['commondata'] = $args['ip'];
                break;
            case self::CMD_CHECK_DRAWCASH: // 提现频率限制(每个用户每10分钟只能提1次)
                $cmdInfo['cmd'] = 'checkcommon';
                $cmdInfo['type'] = 'drawcash';
                $cmdInfo['commondata'] = $args['userid'];
                break;
            case self::CMD_CHECK_BIND_ZQB: // 绑定赚钱宝频率限制(1小时最多10次)
                $cmdInfo['cmd'] = 'checkcommon';
                $cmdInfo['type'] = 'bind_zqb';
                $cmdInfo['commondata'] = $args['userid'];
                break;
            case self::CMD_CHECK_SENDVOICECODE: // 发送语音验证码频率限制(1天最多20次)
                $cmdInfo['cmd'] = 'checkcommon';
                $cmdInfo['type'] = 'send_voice_code';
                $cmdInfo['commondata'] = $args['phone'];
                break;
            case self::CMD_CHECK_FUNC_CALL: // 发送语音验证码频率限制(1天最多20次)
                $cmdInfo['cmd'] = 'checkcommon';
                $cmdInfo['type'] = 'func_call';
                $cmdInfo['commondata'] = $args['ip'];
                break;
            default:
                return FALSE;
        }

        $frequencyCheck = CCmdSend::sendCmd($cmdInfo);
        if ($frequencyCheck == '-1') {
            return FALSE;
        } else {
            return TRUE;
        }
    }

    //10.10.3.186   verify2.xunlei.com
    const VERIFYKEY_HOST = "verify2.xunlei.com";
    const VERIFYKEY_PORT = 80;

    /**
     * 查询验证码的正确性
     * @param   $verifycode 用户输入的字符串
     * @param   $varifykey  值为$_COOKIE['VERIFY_KEY']
     * @param   $type  如 'MMA'、'MDA'等，要与前端的对应
     * @return  true验证通过，否则false
     */
    static public function checkVerifyKey($verifycode, $varifykey, $type) {
        $cmd = "GET /verify/$verifycode/$varifykey?t=$type HTTP/1.1";
        $sock = @fsockopen(self::VERIFYKEY_HOST, self::VERIFYKEY_PORT, $errno, $errstr, 20);
        if (!$sock) {
            return FALSE;
        }
        fputs($sock, $cmd . '\r\n');
        fputs($sock, "Host:\r\n");
        fputs($sock, "\r\n");
        $retStr = fread($sock, 4096);
        fclose($sock);

        $ret = trim($retStr);
        return ($ret == '200') ? TRUE : FALSE;
    }

    //直接用ip访问
    const VERIFYKEY_HOST_1 = '123.150.173.32'; //60%权重
    const VERIFYKEY_HOST_2 = '123.150.173.60'; //40

    /**
     * 查询验证码的正确性
     * @param   $verifycode 用户输入的字符串
     * @param   $varifykey  值为$_COOKIE['VERIFY_KEY']
     * @param   $type  如 'MMA'、'MDA'等，要与前端的对应
     * @return  true验证通过，否则false
     */

    static public function checkVerifyKey2($verifycode, $varifykey, $type) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $cmd = "GET /verify/$verifycode/$varifykey?t=$type HTTP/1.1";
        $randindex = ord(substr($varifykey, -1)) % 2;
        if ($randindex == 0) {
            $host = self::VERIFYKEY_HOST_1;
        } else {
            $host = self::VERIFYKEY_HOST_2;
        }

        $sock = @fsockopen($host, self::VERIFYKEY_PORT, $errno, $errstr, 20);
        if (!$sock) {
            return FALSE;
        }
        fputs($sock, $cmd . '\r\n');
        fputs($sock, "Host:" . $host . "\r\n");
        fputs($sock, "\r\n");
        $retStr = fread($sock, 4096);
        fclose($sock);

        $ret = trim($retStr);
        if ($ret != '200') {
            CUtil::writeLog($func, intval($ret), "checkVerifyKey2,ret=$ret,verifycode=$verifycode,varifykey=$varifykey", microtime(TRUE) - $start, 'error', 'verify');
        }
        return ($ret == '200') ? TRUE : FALSE;
    }

    const PAY_SJB_KEY = 10000;
    const ACTIVE_7DAY_KEY = 10001; //赚钱宝7个活跃日数据的共享内存key
    const REPAY_INFO_KEY = 10002; //赚钱宝还款状态信息
    const CLIENT_USED_KEY = 10003; //PC客户端启用信息
    const VIR_321_KEY = 10004; //赚钱宝虚拟流量信息
    const VIR_321_PAUSE_KEY = 10005; //赚钱宝暂停矿机信息
    const SAME_IP_ZQB_KEY = 10006; //同ip赚钱宝数量信息
    const PAY_SJB_MEMSIZE = 1;
    const ACTIVE_7DAY_MEMSIZE = 52428800; //50MB，10w用户
    const REPAY_INFO_MEMSIZE = 5242880; //5MB，10w用户
    const CLIENT_USED_MEMSIZE = 5242880; //5MB，10w用户
    const VIR_321_MEMSIZE = 5242880; //5MB，10w用户
    const VIR_321_PAUSE_MEMSIZE = 5242880; //5MB，10w用户
    const SAME_IP_ZQB_MEMSIZE = 5242880; //
    const PAY_SJB_MODE = 0644;

    /**
     * 设置共享内存
     */
    static public function setShmop($key, $size, &$value) {
        //打开共享内存
        $shmid = shmop_open($key, "c", 0644, $size);
        if ($shmid === FALSE) {
            //创建失败
            return FALSE;
        }
        //删除之前的数据
        shmop_delete($shmid);
        //创建共享内存
        $shmid = shmop_open($key, "c", 0644, $size);
        if ($shmid === FALSE) {
            //创建失败
            return FALSE;
        }
        //写入共享内存,成功返回写入的字节数，失败false
        $shm_bytes_written = shmop_write($shmid, $value, 0);
        if ($shm_bytes_written === FALSE) {
            return FALSE;
        }
        //关闭共享内存
        shmop_close($shmid);
        return TRUE;
    }

    /**
     * 读取共享内存
     */
    static public function getShmop($key, $size) {
        $shmid = shmop_open($key, "w", 0, 0);
        if ($shmid === FALSE) {
            return FALSE;
        }
        $shmData = shmop_read($shmid, 0, $size);
        if ($shmData === FALSE) {
            return FALSE;
        }
        //关闭共享内存
        shmop_close($shmid);
        return $shmData;
    }

    static public function sendMail2($sendto, $subject, $message, $addFile = '') {
        Yii::$app->mailer->Host = 'smtp.163.com';
        Yii::$app->mailer->IsSMTP();
        Yii::$app->mailer->SMTPAuth = true;
        Yii::$app->mailer->CharSet = 'UTF-8';
        Yii::$app->mailer->Encoding = 'base64';
        Yii::$app->mailer->ContentType = 'text/html';
        Yii::$app->mailer->From = 'red_20150302@163.com';
        //Yii::$app->mailer->FromName = Yii::$app->params['mailSenderName'];
        Yii::$app->mailer->FromName = Yii::t('string', 'mail_nickname');
        Yii::$app->mailer->Username = 'red_20150302@163.com';  // 这里输入发件地址的用户名
        Yii::$app->mailer->Password = "red20150302";    // 这里输入发件地址的密码
        Yii::$app->mailer->AddReplyTo('red_20150302@163.com');

        if ($addFile && is_file($addFile)) {
            Yii::$app->mailer->AddAttachment($addFile);
        }

        if (!is_array($sendto)) {
            if (!self::reg_valid($sendto, self::REG_EMAIL)) {
                return FALSE;
            }
            // 单独发送
            Yii::$app->mailer->AddAddress($sendto);
        } else {
            foreach ($sendto as $value) {
                if (!self::reg_valid($value['mail'], self::REG_EMAIL)) {
                    return FALSE;
                }
                // 构造群邮件接收人,第一个参数是邮箱地址，第二个参数是称呼
                Yii::$app->mailer->AddAddress($value['mail'], $value['name']);
            }
        }

        Yii::$app->mailer->Subject = $subject;
        Yii::$app->mailer->Body = $message;
        $ret = Yii::$app->mailer->Send();
        return $ret;
    }

    // 对多维数组按照某个键值升序或者降序排列
    static public function sortArray($array, $sort_key, $type = 'asc') {
        //$array为要排序的数组,$sort_key为要用来排序的键名,$type默认为升序排序
        $sort_values = $new_array = array();
        //提取排序的列
        foreach ($array as $k => $v) {
            $sort_values[$k] = $v[$sort_key];
        }
        if ($type == 'asc') {
            asort($sort_values); //升序排列
        } else {
            arsort($sort_values); //降序排列
        }
        foreach ($sort_values as $k => $v) {
            $new_array[$k] = $array[$k];
        }
        return $new_array;
    }

    // 对多维数组按照某个键值升序或者降序排列,数组的key为空的情况，用这个函数
    static public function sortArray2($array, $sort_key, $type = 'asc') {
        //$array为要排序的数组,$sort_key为要用来排序的键名,$type默认为升序排序
        $sort_values = $new_array = array();
        //提取排序的列
        foreach ($array as $k => $v) {
            $sort_values[$k] = $v[$sort_key];
        }
        if ($type == 'asc') {
            asort($sort_values); //升序排列
        } else {
            arsort($sort_values); //降序排列
        }
        foreach ($sort_values as $k => $v) {
            //$new_array[$k] = $array[$k];
            array_push($new_array, $array[$k]);
        }
        return $new_array;
    }

    // 可逆加密
    static public function encrypt($key, $plain_text) {
        $plain_text = trim($plain_text);
        $key = md5(self::sha512($key));
        $iv = substr($key, 0, mcrypt_get_iv_size(MCRYPT_CAST_256, MCRYPT_MODE_CFB));
        $c_t = mcrypt_cfb(MCRYPT_CAST_256, $key, $plain_text, MCRYPT_ENCRYPT, $iv); // [TODO: mcrypt_cfb() is deprecated，5.5.7以上版本已经废弃]
        return base64_encode($c_t);
    }

    // 可逆解密
    static public function decrypt($key, $c_t) {
        $c_t = base64_decode($c_t);
        $key = md5(self::sha512($key));
        $iv = substr($key, 0, mcrypt_get_iv_size(MCRYPT_CAST_256, MCRYPT_MODE_CFB));
        $p_t = mcrypt_cfb(MCRYPT_CAST_256, $key, $c_t, MCRYPT_DECRYPT, $iv); // [TODO: mcrypt_cfb() is deprecated，5.7以上版本已经废弃]
        return trim($p_t);
    }

    /**
     * DES对明文信息进行加密 [TODO:该接口效率很低，慎用]
     * @param $key 密钥
     * @param $data 待加密的数据
     * @param $mode 模式 "ecb"，"cbc"，"cfb"，"ofb"
     */
    static public function des_encrypt($key, $data, $mode = 'ecb') {
        $td = mcrypt_module_open(MCRYPT_DES, '', $mode, ''); //使用MCRYPT_DES算法
        $size = mcrypt_enc_get_iv_size($td); //设置初始向量的大小
        $iv = mcrypt_create_iv($size, MCRYPT_DEV_RANDOM); //创建初始向量
        $ks = mcrypt_enc_get_key_size($td); //返回所支持的最大的密钥长度（以字节计算）
        $key = md5(self::sha512($key));
        $key_1 = substr($key, 0, $ks);
        mcrypt_generic_init($td, $key_1, $iv); //初始处理
        //加密
        $encrypted = mcrypt_generic($td, $data);
        //echo "encrypt=$encrypt\n";
        //结束处理
        mcrypt_generic_deinit($td);
        mcrypt_module_close($td);
        return base64_encode($encrypted);
    }

    /**
     * DES对密文进行解密 [TODO:该接口效率很低，慎用]
     * @param $key 密钥
     * @param $data 待解密的数据
     * @param $mode 模式 "ecb"，"cbc"，"cfb"，"ofb"
     */
    static public function des_decrypt($key, $data, $mode = 'ecb') {
        $data = base64_decode($data);
        $td = mcrypt_module_open(MCRYPT_DES, '', $mode, ''); //使用MCRYPT_DES算法
        $size = mcrypt_enc_get_iv_size($td); //设置初始向量的大小
        $iv = mcrypt_create_iv($size, MCRYPT_DEV_RANDOM); //创建初始向量
        $ks = mcrypt_enc_get_key_size($td); //返回所支持的最大的密钥长度（以字节计算）
        $key = md5(self::sha512($key));
        $key_1 = substr($key, 0, $ks);
        mcrypt_generic_init($td, $key_1, $iv); //初始处理
        //解密
        $decrypted = mdecrypt_generic($td, $data);
        //echo "decrypt=$decrypted\n";
        //结束处理
        mcrypt_generic_deinit($td);
        mcrypt_module_close($td);
        return trim($decrypted);
    }

    // 查询微信昵称
    static public function getWxNickname($weixin_id) {
        $get_token_url = "https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=wxa8e6302ccca108c6&secret=d969f34e5822caa2d080425feb64d10c";
        $json = self::curl_get($get_token_url);
        if (empty($json)) {
            //echo "get token failed";
            return '';
        }
        $arr = json_decode($json, true);
        $url = sprintf("https://api.weixin.qq.com/cgi-bin/user/info?access_token=%s&openid=%s&lang=zh_CN", $arr['access_token'], $weixin_id);
        //echo CUtil::curl_get($url);
        $json2 = self::curl_get($url);
        if (empty($json2)) {
            //echo "get token failed";
            return '';
        }
        $arr2 = json_decode($json2, true);
        return @$arr2['nickname'];
    }

    /**
     * 多维数组的某列排序
     * @param $array 带排序的数组
     * @param $field 列名
     * @param $desc  true-降序，false-升序
     *
     * 如 [['name','age'],...] ,按 age排序
     */
    static public function sortArrayByField(&$array, $field, $desc = FALSE) {
        $fieldArr = array();
        foreach ($array as $k => $v) {
            $fieldArr[$k] = $v[$field];
        }
        $sort = $desc == FALSE ? SORT_ASC : SORT_DESC;
        array_multisort($fieldArr, $sort, $array);
    }

    /**
     * 获取参数
     *
     */
    static public function getRequestParam($type, $name, $default = 0) {
        $data = NULL;
        $request = Yii::$app->request;
        switch ($type) {
            case "cookie":
                if (isset($request->cookies[$name])) {
                    $data = $request->cookies[$name]->value;
                } else {
                    $data = $default;
                }
                break;
            case "get":
                $data = $request->get($name, $default);
                break;
            case "post":
                $data = $request->post($name, $default);
                break;
            default: //先获取post参数，如果为空，再获取get参数。
                $data = $request->post($name, $default);
                if (empty($data)) {
                    $data = $request->get($name, $default);
                }
        }
        return $data;
    }

    /**
     * 将YmdHis格式日志转换成时间戳
     * @param type $date YmdHis 格式
     *
     * @return ['ts'=>unix时间戳,'n'=>一个星期周几]
     */
    static public function formatDate2Timestamps($date) {
        $dt = DateTime::createFromFormat('YmdHis', $date);
        $ts = $dt->getTimestamp();
        $n = $dt->format('N'); //周几，1-7
        return ['ts' => $ts, 'n' => $n];
    }

    /**
     * 格式化参数格式化成url参数
     * @param args 参数数组
     * @param $exclude_keys 排除key数组
     */
    static public function formatUrlParams($args, $exclude_keys = []) {
        $buff = "";
        foreach ($args as $k => $v) {
            // if (in_array($k, $exclude_keys) || $v == "")
            if (in_array($k, $exclude_keys) || $v === "")
                continue;
            else
                $buff .= $k . "=" . $v . "&";
        }
        $buff = trim($buff, "&");
        return $buff;
    }

    /**
     * 获取URL签名
     * @param args 参数数组
     * @param $key 签名key
     * @return 签名串
     */
    static public function getUrlSign($args, $key) {
        //签名步骤一：按字典序排序参数
        ksort($args);
        $string = self::formatUrlParams($args, ['sign', 'r']); //r、sign不参与签名
        //签名步骤二：在string后加入KEY
        $string = $string . "&key=" . $key;
        //echo "string=$string\n";
        //签名步骤三：MD5加密
        $result = md5($string);
        return $result;
    }

    static public function getUrlSign2($args, $key) {
        //签名步骤一：按字典序排序参数
        ksort($args);
        $string = self::formatUrlParams($args, ['sign', 'r']); //r、sign不参与签名
        //签名步骤二：在string后加入KEY
        $string = $string . "&key=" . md5($key);
        //echo "string=$string\n";
        //签名步骤三：MD5加密
        $result = md5($string);
        return $result;
    }

    /**
     * 校验URL签名
     * @param args 参数数组
     * @param $key 签名key
     * @param $sign 待校验签名串
     */
    static public function checkUrlSign($args, $key, $sign) {
        $sign2 = self::getUrlSign($args, $key);
        if ($sign === $sign2) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    const VERIFY_RED_HOST = "http://verify.red.xunlei.com/cgi/verify/checkimage";
    const VERIFY_RED_SIGN_KEY = '1233@!#!$';

    /**
     * 从verify.red.xunlei.com校验图片验证码
     * @param type $verifycode          = CUtil::getRequestParam('post', 'imgCode', '');
     * @param type $imgVerifyCodeKey    = CUtil::getRequestParam('cookie', 'img_verify_code_key', '');
     * @param type $imgVerifyCodeKey2   = CUtil::getRequestParam('cookie', 'img_verify_code_key2', '');
     * @return boolean TRUE 校验通过，否则不通过
     */
    static public function checkRedVerifyKey($verifycode, $imgVerifyCodeKey, $imgVerifyCodeKey2, $timeout = 2) {
        //$cmd = "GET /verify/$verifycode/$varifykey?t=$type HTTP/1.1";
        $args = ['code' => $verifycode, 'code_key' => $imgVerifyCodeKey, 'code_key2' => $imgVerifyCodeKey2];
        $sign = CUtil::getUrlSign2($args, self::VERIFY_RED_SIGN_KEY);
        $url = self::VERIFY_RED_HOST . "/?code=" . $verifycode . '&code_key=' . $imgVerifyCodeKey . '&code_key2=' . $imgVerifyCodeKey2 . "&sign=" . $sign;

        $cl = curl_init($url);
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $userip = Yii::$app->request->getUserIP();
        if ($userip) {
            curl_setopt($cl, CURLOPT_HTTPHEADER, array("Client_Ip: " . $userip . "", "X-Real-IP: " . $userip . "", "X_FORWARD_FOR: " . $userip . "", "X-forwarded-for: " . $userip . "", "PROXY_USER: " . $userip . ""));
        }
        curl_setopt($cl, CURLOPT_USERAGENT, $userAgent);
        curl_setopt($cl, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($cl, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($cl, CURLOPT_RETURNTRANSFER, true); // 获取数据返回
        $result = curl_exec($cl);
        if (curl_errno($cl)) { // 发生错误
            //CUtil::writeLog($func, 99, 'curl error: ' . curl_error($cl) . ',url:' . $url, microtime(TRUE) - $start, 'error', __METHOD__);
        }
        //curl_close($cl);
        $httpCode = @curl_getinfo($cl, CURLINFO_HTTP_CODE);
        $curlErrNo = @curl_errno($cl);
        $curlErr = @curl_error($cl);
        curl_close($cl);
        //print($result . "\r\n");
        if ($httpCode == "0") {
            // Time out
            //throw new Exception("Curl error number:" . $curlErrNo . " , Curl error details:" . $curlErr );
            return FALSE;
        } else if ($httpCode != "200") {
            // We did send the notifition out and got a non-200 response
            //throw new Exception("Http code:" . $httpCode .  " details:" . $result);
            return FALSE;
        } else {
            $res = json_decode($result, TRUE);
            if (is_array($res) && isset($res['r']) && $res['r'] == 0) {
                return TRUE;
            } else {
                return FALSE;
            }
        }
    }

    //获取当前毫秒数
    static public function getMillisecond() {
        list($s1, $s2) = explode(' ', microtime());
        return (float) sprintf('%.0f', (floatval($s1) + floatval($s2)) * 1000);
    }

    //获取当前微秒数
    static public function getMicrosecond() {
        list($s1, $s2) = explode(' ', microtime());
        return (float) sprintf('%.0f', (floatval($s1) + floatval($s2)) * 1000000);
    }

    //获取当前纳秒数
    static public function getNanosecond() {
        list($s1, $s2) = explode(' ', microtime());
        return sprintf('%.0f', (doubleval($s1) + doubleval($s2)) * 1000000000);
    }

    //对象转数组
    static public function object2array($obj) {
        $ret = array();
        foreach ($obj as $key => $value) {
            if (gettype($value) == "array" || gettype($value) == "object") {
                $ret[$key] = self::object2array($value);
            } else {
                $ret[$key] = $value;
            }
        }
        return $ret;
    }

    /**
     * 公司白名单校验
     * @return boolean
     */
    static public function checkIPWhiteList() {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        try {
            $userip = Yii::$app->request->getUserIP();
            $iplist = array(
            );
            if (!isset($iplist[$userip])) {
                return FALSE;
            }
            return TRUE;
        } catch (Exception $ex) {
            //error
            return FALSE;
        }
    }

    /**
     * 校验账号白名单，如果属于公司ip，自动加入白名单
     * @param type $user_id
     * @return boolean
     */
    static public function checkLoginWhiteList($user_id) {
        return TRUE;
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        try {
            if (!$user_id) {
                return TRUE;
            }
            $connection = Yii::$app->db;
            //$connection->setActive(true);
            $tableName = "t_login_whitelist";
            $sql = "select status from {$tableName} where user_id=:user_id";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $res = $command->queryOne();
            if ($res) {
                if ($res['status'] == 1) {
                    return TRUE;
                }
                return FALSE;
            }
            if (CUtil::checkIPWhiteList()) {
                //属于ip白名单的账号，自动加入白名单
                $sql = "insert into {$tableName}(user_id,status) values(:user_id,:status)";
                $command = $connection->createCommand($sql);
                $command->bindParam(":user_id", $user_id);
                $status = 1; //启用白名单
                $command->bindParam(":status", $status);
                $command->execute();
                return TRUE;
            }
            return FALSE;
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', 'login');
            return FALSE;
        }
    }

    /**
     * 获得请求客户端信息
     * @return number 0 未知 1ios 2android
     */
    static public function getOrigin() {
        if (strpos($_SERVER['HTTP_USER_AGENT'], 'iPhone') || strpos($_SERVER['HTTP_USER_AGENT'], 'iPad')) {
            return 1;
        } else if (strpos($_SERVER['HTTP_USER_AGENT'], 'Android')) {
            return 2;
        } else {
            return 0;
        }
    }

    /**
     * 获取客户端 ip 地址
     * @return string
     */
    public static function get_client_ip() {
        $realip = '';

        if (isset($_SERVER)) {
            if (isset($_SERVER["HTTP_X_FORWARDED_FOR"])) {
                $realip = $_SERVER["HTTP_X_FORWARDED_FOR"];
                //Get the first IP from X-Forwarded-For: IP1, IP2, IP3
                $iparr = explode(',', $realip);
                $realip = trim($iparr[0]);
            } elseif (isset($_SERVER["HTTP_CLIENT_IP"])) {
                $realip = $_SERVER["HTTP_CLIENT_IP"];
            } elseif (isset($_SERVER['HTTP_X_REAL_IP'])) {
                $realip = $_SERVER['HTTP_X_REAL_IP'];
            } elseif (isset($_SERVER["REMOTE_ADDR"])) {
                $realip = $_SERVER["REMOTE_ADDR"];
            }
        } else {
            if (getenv('HTTP_X_FORWARDED_FOR')) {
                $realip = getenv('HTTP_X_FORWARDED_FOR');
                //Get the first IP from X-Forwarded-For: IP1, IP2, IP3
                $iparr = explode(',', $realip);
                $realip = trim($iparr[0]);
            } elseif (getenv('HTTP_CLIENT_IP')) {
                $realip = getenv('HTTP_CLIENT_IP');
            } elseif (getenv('HTTP_X_REAL_IP')) {
                $realip = getenv('HTTP_X_REAL_IP');
            } elseif (getenv('REMOTE_ADDR')) {
                $realip = getenv('REMOTE_ADDR');
            }
        }
        return $realip;
    }

    static function get_used_status_read() {
        $redis = new CRedis();

        $cpu_info_key = $_SERVER["SERVER_ADDR"] . "-cpuinfo";
        $cpu_info_str = $redis->get($cpu_info_key);
        if ($cpu_info_str) {
            //echo "redis $cpu_info_key----$cpu_info_str".PHP_EOL;
            return $cpu_info_str;
        }

        return 0;
    }

    static function get_used_status() {
        $redis = new CRedis();

        $cpu_info_key = $_SERVER["SERVER_ADDR"] . "-cpuinfo";
        $cpu_info_str = $redis->get($cpu_info_key);
        if ($cpu_info_str) {
            //echo "redis $cpu_info_key----$cpu_info_str".PHP_EOL;
            return $cpu_info_str;
        }

        $fp = popen('top -b -n 2 | grep -E "^(Cpu|Mem|Tasks)"', "r"); //获取某一时刻系统cpu和内存使用情况
        $rs = "";
        while (!feof($fp)) {
            $rs .= fread($fp, 1024);
        }
        pclose($fp);
        $sys_info = explode("\n", $rs);
        $tast_info = explode(",", $sys_info[3]); //进程 数组
        $cpu_info = explode(",", $sys_info[4]);  //CPU占有量  数组
        $mem_info = explode(",", $sys_info[5]); //内存占有量 数组
        //正在运行的进程数
        //        $tast_running = trim(trim($tast_info[1], 'running'));
        //CPU占有量
        $cpu_usage = trim(trim($cpu_info[0], 'Cpu(s): '), '%us');  //百分比

        $redis->set($cpu_info_key, $cpu_usage, "EX", 30);
        //echo "top -b -n 2 ----- $cpu_usage".PHP_EOL;
        return $cpu_usage;
    }

    static public function get_used_status_old() {
        $fp = popen('top -b -n 2 | grep -E "^(Cpu|Mem|Tasks)"', "r"); //获取某一时刻系统cpu和内存使用情况
        $rs = "";
        while (!feof($fp)) {
            $rs .= fread($fp, 1024);
        }
        pclose($fp);
        $sys_info = explode("\n", $rs);
        $tast_info = explode(",", $sys_info[3]); //进程 数组
        $cpu_info = explode(",", $sys_info[4]);  //CPU占有量  数组
        $mem_info = explode(",", $sys_info[5]); //内存占有量 数组
        //正在运行的进程数
//        $tast_running = trim(trim($tast_info[1], 'running'));
        //CPU占有量
        $cpu_usage = trim(trim($cpu_info[0], 'Cpu(s): '), '%us');  //百分比
        //内存占有量
//        $mem_total = trim(trim($mem_info[0], 'Mem: '), 'k total');
//        $mem_used = trim($mem_info[1], 'k used');
//        $mem_usage = round(100 * intval($mem_used) / intval($mem_total), 2);  //百分比
        /* 硬盘使用率 begin */
//        $fp = popen('df -lh | grep -E "^(/)"', "r");
//        $rs = fread($fp, 1024);
//        pclose($fp);
//        $rs = preg_replace("/\s{2,}/", ' ', $rs);  //把多个空格换成 “_”
//        $hd = explode(" ", $rs);
//        $hd_avail = trim($hd[3], 'G'); //磁盘可用空间大小 单位G
//        $hd_usage = trim($hd[4], '%'); //挂载点 百分比
        /* 硬盘使用率 end */

        //检测时间
//        $fp = popen("date +\"%Y-%m-%d %H:%M\"", "r");
//        $rs = fread($fp, 1024);
//        pclose($fp);
//        $detection_time = trim($rs);

        return $cpu_usage;
    }

    /**
     * @param int $iRet
     * @param string $msg
     * @param null $data
     * @param bool $exit
     * 统一json格式返回
     * http://www.bejson.com/
     */
    public static function json_response($iRet=0,$msg='',$data=null,$exit=true) {
        $json_arr = [ 'iRet'=>$iRet, 'sMsg'=>$msg ];

        if(!empty($data)) {
            $json_arr['data'] = $data;
        }

        echo json_encode($json_arr);
        $exit && exit(0);
    }

    /**
     * @param $string
     * @param string $operation
     * @param string $key
     * @param int $expiry
     * @return bool|string
     * 可逆加密
     */
    public static function authCode($string, $operation = 'DECODE', $key = '', $expiry = 0) {
        // 动态密匙长度，相同的明文会生成不同密文就是依靠动态密匙
        $ckey_length = 4;

        // 密匙
        $key = md5($key);

        // 密匙a会参与加解密
        $keya = md5(substr($key, 0, 16));
        // 密匙b会用来做数据完整性验证
        $keyb = md5(substr($key, 16, 16));
        // 密匙c用于变化生成的密文
        $keyc = $ckey_length ? ($operation == 'DECODE' ? substr($string, 0, $ckey_length):
            substr(md5(microtime()), -$ckey_length)) : '';
        // 参与运算的密匙
        $cryptkey = $keya.md5($keya.$keyc);
        $key_length = strlen($cryptkey);
        // 明文，前10位用来保存时间戳，解密时验证数据有效性，10到26位用来保存$keyb(密匙b)，
        //解密时会通过这个密匙验证数据完整性
        // 如果是解码的话，会从第$ckey_length位开始，因为密文前$ckey_length位保存 动态密匙，以保证解密正确
        $string = $operation == 'DECODE' ? base64_decode(substr($string, $ckey_length)) :
            sprintf('%010d',  $expiry  ?  $expiry  +  time () :  0 ).substr(md5($string.$keyb), 0, 16).$string;
        $string_length = strlen($string);
        $result = '';
        $box = range(0, 255);
        $rndkey = array();
        // 产生密匙簿
        for($i = 0; $i <= 255; $i++) {
            $rndkey[$i] = ord($cryptkey[$i % $key_length]);
        }
        // 用固定的算法，打乱密匙簿，增加随机性，不会增加密文的强度
        for($j = $i = 0; $i < 256; $i++) {
            $j = ($j + $box[$i] + $rndkey[$i]) % 256;
            $tmp = $box[$i];
            $box[$i] = $box[$j];
            $box[$j] = $tmp;
        }
        // 核心加解密部分
        for($a = $j = $i = 0; $i < $string_length; $i++) {
            $a = ($a + 1) % 256;
            $j = ($j + $box[$a]) % 256;
            $tmp = $box[$a];
            $box[$a] = $box[$j];
            $box[$j] = $tmp;
            // 从密匙簿得出密匙进行异或，再转成字符
            $result .= chr(ord($string[$i]) ^ ($box[($box[$a] + $box[$j]) % 256]));
        }
        if($operation == 'DECODE') {
            // 验证数据有效性，请看未加密明文的格式
            if(((substr ( $result ,  0 ,  10 )== 0) || (substr($result, 0, 10) - time() > 0)) &&
                substr($result, 10, 16) == substr(md5(substr($result, 26).$keyb), 0, 16)) {
                return substr($result, 26);
            } else {
                return '';
            }
        } else {
            // 把动态密匙保存在密文里，这也是为什么同样的明文，生产不同密文后能解密的原因
            // 因为加密后的密文可能是一些特殊字符，复制过程可能会丢失，所以用base64编码
            return $keyc.str_replace('=', '', base64_encode($result));
        }
    }

    /**
     * @param string $file_name
     * @return array|mixed
     * 获取配置文件
     */
    public static function getConfig($file_name='') {
        clearstatcache();
        $module  = Yii::$app->controller->module->id;
        $path    = Yii::$app->basePath;
        $config = [];
        if($module) {
            $file    = "{$path}/modules/{$module}/config/{$file_name}.php";
            $config  = is_readable($file) ? include $file : [];
        }

        if(empty($config)) {
            $file    = "{$path}/config/{$file_name}.php";
            $config  = is_readable($file) ? include $file : [];
        }

        return $config;
    }

    public static function uint($num, $min = 0) {
        return max(intval($min), intval($num));
    }


    /**
     * @param $dir
     * @param $fileName
     * @return string
     * 获取指定目录指定文件
     */
    public static function getFilePath($dir, $fileName) {
        $dir      = strtolower($dir);
        $fileName = strtolower($fileName);
        $path     = Yii::$app->basePath;
        $module   = Yii::$app->controller->module->id;

        //加载子模块
        if ((strstr($fileName, 'my_') !== false) && (strtolower($module) != strtolower(Yii::$app->id))) {
            return  "{$path}/modules/{$module}/{$dir}/{$fileName}.php";
        }

        //加载主目录模块
        return  "{$path}/{$dir}/{$fileName}.php";
    }


    /**
     * @param string $key
     * @param string $name
     * @return array|mixed
     * 获取配置文件 高级方式
     */
    public static function getConfigNew($key='',$name='common') {
        clearstatcache();
        $module  = Yii::$app->controller->module->id;

        if($module && (strtolower($module) != strtolower(Yii::$app->id))) {
            $file =  self::getFilePath('config', "my_{$name}");
        } else {
            if ($_SERVER['SERVER_ADDR'] === YII_DEBUG_SERVER_ADDR) {
                $file =  self::getFilePath('config_dev', "{$name}");
            } else {
                $file =  self::getFilePath('config', "{$name}");
            }
        }

        if (is_file($file)) include $file;

        if(!isset($config) || !is_array($config)) {
            return '';
        }

        return isset($config[$key]) ? $config[$key] : '';
    }

}
