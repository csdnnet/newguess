<?php

namespace app\models;

use app\components\CRedisKeys;
use Yii;
use app\models\CUtil;
use app\components\CRedis;
use app\components\CSession;
use app\models\Guessnewbie;
use app\models\CReportxly;
use app\models\CUserScore;
use app\models\CGameRank;

//use app\models\CComeDrawPrize;

$app = Yii::getAlias('@app');
require_once "$app/components/Alipay/AopSdk.php";

/**
 * 账户信息类
 * @desc 积分乐的支付宝配置信息
 */
class CAccount {

    //沙盒测试
//    const gatewayUrl = 'https://openapi.alipaydev.com/gateway.do';
//    const ALIPAY_APP_ID = '2016080500176404'; //ali APPID
//    const alipayrsaPublicKey = 'MIIEowIBAAKCAQEA0YCiHHNszDh5NKqlPTkdVNiV3hu0+/MAUoO8O9xbJ5hZNO/cl9cBea0n/5kyln+IYSFkFgwZ7WBVHQwuzoV3OqGNtC8VvZ99LdwBLql7xxy/1UOWKIKl+PBqqNIFzmo4+8LfPQbwVZ2wawlSBvbjConeQFeRQL9gqjJYDSvzpVhH4aA0vQZuQOU7WskUoRuMPQ4jaSJ4HeJBQ5gkWPnAyfCDj/peEEyBwKKBO68zyGTwAm97c2E0UrTW+nQu8n1gF9ne5D1/TAxpRjGsZ9yhSAlW5OSLTqw/osUFwXaqd2dnI6kKc6KOjoVgVIToZouGJrGJhgWDKOg1KIZ+rfHC6QIDAQABAoIBAHBHIxpiVdWhEnxCVCpamLinFrKhYL6CfhK63T+rmgK/aFexkSSjKvw966jVPsJfeQStM4mJVL/eF99obxFpf/uhJ2OAtIManajdNpj+ZgLRCpJOFYSCeFbQ6iit3kTAsudiieeX92e7ChhjN13aJNW6C62qAIOVzUWJk50DiCF9FNF+xEEz3Nvr5ITXDTFDFMQMd3RV4aGCxZE59GzGC/XyWMKIR7VY8+ILh8Cx/zl0PdRpAummI5ytEJnXZyXDGNEYaRdUWcuuNW39Z8sfeK/ELBoFORBxhbYw7YERKGcaF1zDDKq3ZX2YFGqK9t268ZrIO8zRUhf1DgU9cW8eV00CgYEA9wWxhVnwy8bSpyhm1mg33Kb9hSQQh3Xs6c3N9IKFe3gIbIqzsu0zI/8chulsjSJuJ9ULC6b4V1XLRDwt5+FrQrca79mSPoHipBsjUy3m5++i1CC3u9ikAQ3BRQ3SllwvzabYBcSePpaXjcb7CRI6xl00vxwbv/43yW2vf+iTB/sCgYEA2R3aqFxqHgG+5thSHsqLUV1V4tfTNOs+k+A8rgsEQqq7PNIO6muJT655nERElyCfJBFxAd+KwO9oqewCyriC+cG8Ce51ZWweDnYsnrZ2h+H15tw3zvItBZ+KyO5AaOpX0cOz/d7WXPMdQ60CHi6KJR+asvrzE/PN6xFtBTILt2sCgYARotdsxOIbOmO5yXmmHyS13TpGci+37CRxAN+OcG8lRImdbj2sLaE0Fbesriew399reptiRpZ+bcKoaX+BiaeFyNrkeu0lB1LuEn3wJ1vP/VzrtjZH9Aypgpjk3DrHv2cuUJYlu0btAwVo+ubbW/DUTr1AU7prd7P17p3UDP/KVwKBgDSMiz2wkGaO2ZuZw9Z8A1hAFOeAgTgPr+euoEEnnXJdTFAeL0oBmQxWGE0AIPHLDXl3Vziy2Cx2RYjK/KoAGoNEprRoqLVRg7zQUWBgnTOqNxAXQNKvvsHbqYWUVLaP8Y1tpoTNiGia1vxoRVj0vq7ZhWHIZ0ju+2nnn9FgGYHdAoGBANiG6EosY6gVMTNNFbOf4HQf2RiaHUu5XR0U+AkuFhiOtYlhcYYjoAMuaTR//bIG3hrnZWoHFmhcG3yDxMZ4fOcR0xh7KebM1SeMm7jPO80w9bRlLxcph+DGJG/elQwdJ+BQHrU8eKJ/2O+yp7yzlBUlN+7lYG7b8ue03DaLrLDJ';
//    const rsaPrivateKey = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA0YCiHHNszDh5NKqlPTkdVNiV3hu0+/MAUoO8O9xbJ5hZNO/cl9cBea0n/5kyln+IYSFkFgwZ7WBVHQwuzoV3OqGNtC8VvZ99LdwBLql7xxy/1UOWKIKl+PBqqNIFzmo4+8LfPQbwVZ2wawlSBvbjConeQFeRQL9gqjJYDSvzpVhH4aA0vQZuQOU7WskUoRuMPQ4jaSJ4HeJBQ5gkWPnAyfCDj/peEEyBwKKBO68zyGTwAm97c2E0UrTW+nQu8n1gF9ne5D1/TAxpRjGsZ9yhSAlW5OSLTqw/osUFwXaqd2dnI6kKc6KOjoVgVIToZouGJrGJhgWDKOg1KIZ+rfHC6QIDAQAB';
    //正式
    const gatewayUrl = 'https://openapi.alipay.com/gateway.do';
    //const ALIPAY_APP_ID = '2017072607906818'; //ali APPID
    //const alipayrsaPublicKey = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAyvPEorbjY9vebFU5GOuXdNiVwxqywWxA06ZrQ3kEfcoKYOTVmuiFRNsFFAEWxDqXE3fhmMO03ClQ9zhB0HfZOcH9pqBstPSkVJ51+zSSBcXPA682EDFQmIZE1rkiCaydjVuAB8jixWEXVTE22atVqJbQT+b5G0U6ulFbLZXEDxbjMQEvRL1ApeclPHE5SH+3ayoK3bG3RV3e+ffDPvbLcRhpHpg5anRlqqDCG/mulb3ioMc76QfA+vyCu6Uz3aOZQ1wzID3kMqOJO4e6+vn3hQ27vku+BgsNUWAREVQKFQshuafRYdBumwWzCgyPYTeuKLatLKd8ULYTJsepibX0NwIDAQAB'; //微信secret
    //const rsaPrivateKey = 'MIIEowIBAAKCAQEA0YCiHHNszDh5NKqlPTkdVNiV3hu0+/MAUoO8O9xbJ5hZNO/cl9cBea0n/5kyln+IYSFkFgwZ7WBVHQwuzoV3OqGNtC8VvZ99LdwBLql7xxy/1UOWKIKl+PBqqNIFzmo4+8LfPQbwVZ2wawlSBvbjConeQFeRQL9gqjJYDSvzpVhH4aA0vQZuQOU7WskUoRuMPQ4jaSJ4HeJBQ5gkWPnAyfCDj/peEEyBwKKBO68zyGTwAm97c2E0UrTW+nQu8n1gF9ne5D1/TAxpRjGsZ9yhSAlW5OSLTqw/osUFwXaqd2dnI6kKc6KOjoVgVIToZouGJrGJhgWDKOg1KIZ+rfHC6QIDAQABAoIBAHBHIxpiVdWhEnxCVCpamLinFrKhYL6CfhK63T+rmgK/aFexkSSjKvw966jVPsJfeQStM4mJVL/eF99obxFpf/uhJ2OAtIManajdNpj+ZgLRCpJOFYSCeFbQ6iit3kTAsudiieeX92e7ChhjN13aJNW6C62qAIOVzUWJk50DiCF9FNF+xEEz3Nvr5ITXDTFDFMQMd3RV4aGCxZE59GzGC/XyWMKIR7VY8+ILh8Cx/zl0PdRpAummI5ytEJnXZyXDGNEYaRdUWcuuNW39Z8sfeK/ELBoFORBxhbYw7YERKGcaF1zDDKq3ZX2YFGqK9t268ZrIO8zRUhf1DgU9cW8eV00CgYEA9wWxhVnwy8bSpyhm1mg33Kb9hSQQh3Xs6c3N9IKFe3gIbIqzsu0zI/8chulsjSJuJ9ULC6b4V1XLRDwt5+FrQrca79mSPoHipBsjUy3m5++i1CC3u9ikAQ3BRQ3SllwvzabYBcSePpaXjcb7CRI6xl00vxwbv/43yW2vf+iTB/sCgYEA2R3aqFxqHgG+5thSHsqLUV1V4tfTNOs+k+A8rgsEQqq7PNIO6muJT655nERElyCfJBFxAd+KwO9oqewCyriC+cG8Ce51ZWweDnYsnrZ2h+H15tw3zvItBZ+KyO5AaOpX0cOz/d7WXPMdQ60CHi6KJR+asvrzE/PN6xFtBTILt2sCgYARotdsxOIbOmO5yXmmHyS13TpGci+37CRxAN+OcG8lRImdbj2sLaE0Fbesriew399reptiRpZ+bcKoaX+BiaeFyNrkeu0lB1LuEn3wJ1vP/VzrtjZH9Aypgpjk3DrHv2cuUJYlu0btAwVo+ubbW/DUTr1AU7prd7P17p3UDP/KVwKBgDSMiz2wkGaO2ZuZw9Z8A1hAFOeAgTgPr+euoEEnnXJdTFAeL0oBmQxWGE0AIPHLDXl3Vziy2Cx2RYjK/KoAGoNEprRoqLVRg7zQUWBgnTOqNxAXQNKvvsHbqYWUVLaP8Y1tpoTNiGia1vxoRVj0vq7ZhWHIZ0ju+2nnn9FgGYHdAoGBANiG6EosY6gVMTNNFbOf4HQf2RiaHUu5XR0U+AkuFhiOtYlhcYYjoAMuaTR//bIG3hrnZWoHFmhcG3yDxMZ4fOcR0xh7KebM1SeMm7jPO80w9bRlLxcph+DGJG/elQwdJ+BQHrU8eKJ/2O+yp7yzlBUlN+7lYG7b8ue03DaLrLDJ';

    const ALIPAY_APP_ID               = '2017102409497949'; //ali APPID
    const alipayrsaPublicKey          = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAiEuA0iEcZhfVGguUSmJvsKXcWrxTbydP/z5fmf1i6wJZVSJIUTHkLpP2SiyL5r1+yJVLvrgTy9jbrwo9b9r6kSyK2wlDLmKnsJhudcdV05XXEnKZTGhDKMh0VpC+j3nJo4TOyw1HPmKmd0aw9GEzdQ7UVOnv80arWqdi3DMyLzxDThpukz0QvrxWHGYe5nNvO5H9x+aacFra3yA6BothCiN40lW0NKoB1y74RlYor9sf96nuTh1KQxS6/zupJ0EeM2p5xALNrZzTx+LCYEIHNfE32SmWrbwsUUluWWaCwfzClmv2EAkSXCPnZXWadNQjVNIizCzpzeTfOTVVTXQCqQIDAQAB'; //阿里公钥
    const rsaPrivateKey               = 'MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQCgkRwgdCswqj0b52K2Ojj/TQ7dGRT7SV+9Elum+sCYk/grcjGjTY8TpZ+XVYu9Ewey1Ikx0BIaXK991bnhMntCHyv2fxWPcPq0GzMsNVuXsa02un7M0F27m9Brc3R+Zgj6QPFkcIHRk1lf81ftius6y4k91BDFC75Y5w4xKp4cVNVMc1TOwK4AuW6zupoHg4cZeqO652esJn68JydvtJclCDaj6lBzuLqY48N1QtQEQKsmGqkeJfT+pX5hVEALaMPodhoI6abjg4Wb5QfniDhfMzdX+Swxk+R+9Q5UpcCruBCtN0WIZUec0eAbx4s4of6C6vPfVw7v5D4G6YcyM0GpAgMBAAECggEACTbqp04jYGKUqTJJLu3+cWBJtxSGaLlYPjB8hAOl49uyBURDZvy/dkAt/XBSWaJq8a9SxEINl+ezxoPqa+sKucuyKS433Yh9SrK46BOT0wvGRfrD5hsbFfYmKtRwXgSbBUmO0NXIDW/oVCJR7HbpcvFVSfAOmlBHNzDjVpz8f+GivSe0CzT2tUYfr1T9mi5NS6xL8DSJY8Lc1rLWJSZ66PkXrusmDlsLcX2xd3pmSlTgNft0It2EXs6Iuxgbbcz3+aHvFQCY/5SmjsOaqzZqetrPz+DBajuDCyvhQpP/ouSagQMX3c6Nz8e+kHKOpeUEeWiUtzwy+RGNI9f7aY5NgQKBgQD1j2aniIOUbRmZcVt2wIja5jaygfDdPtOPLAwqie3G+e4m05Ce00yJaRPnK9et7CCy6+GMhmaysmJedfgCF9T83Q89NF+1Dm/4s5XfmRHIKWNbNr9P2n23JnpQQUDAhpyztVlo1NE9Ducp+UFDzysDaH34F3LR6XymoxjWyQegkQKBgQCnZKsfkKKpYtTtmKJ15iBZbrc0x2Ub7xxOI0nUIFb5lx+8Fzg05MFKIYIy7Kb+1n85/WTe5wAtyaXr35iDhbCnN2EYqlvuarYnL+eZGyJlgViyfnBuNWYAPR8pugFEj0ZsLF+slbx/vjThjG2zRHWGv2qXvB8rlOa58OjnTeUbmQKBgQCO6fy2uG7L7YsekKjIvlln/OAMmC+UtEHwa5RRFaE7Uq5WDn920EcVGgCpZAzMfkaxmzLT1Ezk54j0rPfAUBp3aDi8SEUDXPmx5uLtFWsR8XSP25cQZHsSIuTA3JlQ84cz1/HHX0S/onLLLPPdAS9pdmEKCKucm6UeXoHQT4OO4QKBgQCOwCHS5FRjYV42VPFO2/aAbhOc1eJa5RndZOikFwQ1C3TLwX10VhSkNFlFNl3fe2q6OGbaVGLpqUpvEZqNpugUYfzSvQ1zD9vRJWA7SFGYAKt0ZLFauv0GfRljSzWjkw+6Vkks8/Dxe3K7Wjd/JoWXaQvs5EgssWnl7hWgk+QrGQKBgGC1w3sawYrmPom2n16TizJRqWqfVD1XxTIfPoYMDl1HDhIHXwB4ECA3kKj8cTTdhT1ZthxeonRzAUqM9Fg40v1yTm4e4TVTurd+8rEgUB74UTprST9M0Gyyus8oBzsE5nhO4n0RyejsRItermekEhx+ltq1gCJZydlZUNG6KJHZ'; //商户私钥
    //性别
    const SEX_FEMALE                  = 1; //女
    const SEX_MALE                    = 2; //男
    //用户默认昵称
    const DEFAULT_NICKNAME            = '蚂蚁会员';
    //用户信息缓存
    const CACHE_USER_NICKNAME         = "nickname";
    const CACHE_USER_AVATAR           = 'avatar';
    const CACHE_USER_USERTYPE         = 'user_type';
    const CACHE_USER_USERSTATUS       = 'user_status';
    const CACHE_USER_CERITIFIED       = 'is_certified';
    const CACHE_USER_PROVINCE         = 'province';
    const CACHE_USER_CITY             = 'city';
    const CACHE_USER_STUDENTCERTIFIED = 'is_student_certified';
    const CACHE_USER_GENDER           = 'gender';
    const CACHE_USER_CHECKUSER        = 'is_check_user';
    const CACHE_USER_CHECKANT         = 'is_check_ant';

    //用户账户表
    static function getTableNameUseraccount($user_id) {
        return sprintf("t_user_account_new");
        //  return sprintf("t_user_account_new%02d", $user_id % 100);
    }

    //用户表
    static function getTableNameUser($user_id) {
        return "t_user"; //. sprintf("%02d", $user_id % 100);
        // return "t_user" . sprintf("%02d", $user_id % 100);
    }

    static public function getDB() {
        return Yii::$app->db_user;
    }

    /*
     * 调用alipay sdk
     * @return object
     */

    static public function getAop() {
        $aop                     = new \AopClient();
        $aop->gatewayUrl         = self::gatewayUrl;
        $aop->appId              = self::ALIPAY_APP_ID;
        $aop->rsaPrivateKey      = self::rsaPrivateKey;
        $aop->alipayrsaPublicKey = self::alipayrsaPublicKey;
        $aop->apiVersion         = '1.0';
        $aop->signType           = 'RSA2';
        $aop->postCharset        = 'UTF-8';
        $aop->format             = 'json';
        return $aop;
    }

    /*
     * 获取alipaytoken
     * @param type $auth_code 阿里认证码
     * @param type $cache default true 从缓存中获取accesstoken false重置accesstoken
     * @return boolean true or false
     */

    static public function getAlipayToken($auth_code, $userid = '', $cache = true, $type) {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $fields = array();

        try {
            /*
             * {
             *      "alipay_system_oauth_token_response": {
             *          "user_id": "2088102150477652",
             *          "access_token": "20120823ac6ffaa4d2d84e7384bf983531473993",
             *          "expires_in": "3600",
             *          "refresh_token": "20120823ac6ffdsdf2d84e7384bf983531473993",
             *          "re_expires_in": "3600"
             *      }
             *  }
             */
            $redis       = new CRedis();
            $alitokenkey = CRedis::PREFIX_ALIPAYTOKEN;
            $accessToken = false;
            if ($cache && $userid) {
                $accessToken = $redis->get($alitokenkey . $type . $userid);
                if ($accessToken) {
                    return $accessToken;
                }
            }

            if (empty($auth_code)) {
                return false;
            }

            $aop     = self::getAop();
            $request = new \AlipaySystemOauthTokenRequest();
            $request->setGrantType("authorization_code");
            $request->setCode($auth_code);
            $result1 = $aop->execute($request);
            if (isset($result1->alipay_system_oauth_token_response->access_token)) {
                $accessToken = $result1->alipay_system_oauth_token_response->access_token;
                $expire      = $result1->alipay_system_oauth_token_response->expires_in;
                $userid      = $result1->alipay_system_oauth_token_response->user_id;
                $redis->set($alitokenkey . $type . $userid, $accessToken, "EX", $expire);
            } else {
                CUtil::writeLog($func, CError::ERR_SYSTEM, json_encode($result1), microtime(TRUE) - $start, 'error', __METHOD__);
            }

            return $accessToken;
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /*
     * 更新用户信息
     * @param type $user_id 用户id
     * @param type $args 字段数组
     * @return array ['iRet' => 0, 'sMsg' => 'ok']
     */

    static public function update($user_id, $args) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;

        try {
            $connection = self::getDB();
            $tablename  = self::getTableNameUser($user_id);
            $sql        = "select nickname from $tablename where user_id=:user_id";
            $command    = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $row        = $command->queryOne();
            if (!$row) {
                $sql     = "insert into $tablename (user_id,is_check_user,is_check_ant) values (:user_id,0,0)";
                $command = $connection->createCommand($sql);
                $command->bindParam(':user_id', $user_id);
                $res     = $command->execute();
                if (!$res) {
                    return CError::getError(CError::ERR_SYSTEM, '插入用户数据失败');
                }
            }

            $sql_update_fmt = "update $tablename set %s where user_id=:user_id";
            $update_keys    = array();
            foreach ($args as $k => $v) {
                $update_keys[] = "$k=:$k";
            }
            $sql_update     = sprintf($sql_update_fmt, implode(',', $update_keys));
            $command_update = $connection->createCommand($sql_update);
            $command_update->bindParam(':user_id', $user_id);
            foreach ($args as $k => $v) {
                $command_update->bindParam(":$k", $args[$k]);
            }
            $ret = $command_update->execute();

            return ['iRet' => 0, 'sMsg' => 'ok'];
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return CError::getError(CError::ERR_SYSTEM, '系统繁忙，请稍后再试');
        }
    }

    /*
     * 获取阿里用户详细信息汇总
     * @param type $auth_code 阿里认证码
     * @param type $userid 用户id
     * @param boolean true|false
     */

    static public function getAlipayuserinfoall($auth_code, $userid) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        $date  = date("Y-m-d H:i:s");
        try {
            $alipaytoken = self::getAlipayToken($auth_code, $userid, true, CRedis::ALI_SCOPE_AUTH_MERGE);
            if ($alipaytoken) {
                $aop     = self::getAop();
                $request = new \AlipayUserInfoShareRequest();
                $result  = $aop->execute($request, $alipaytoken);
//                {
//                    "alipay_user_info_share_response": {
//                        "code": "10000",
//                        "msg": "Success",
//                        "user_id": "2088102104794936",
//                        "avatar": "http://tfsimg.alipay.com/images/partner/T1uIxXXbpXXXXXXXX",
//                        "user_type": "1",
//                        "user_status": "T",
//                        "is_certified": "T",
//                        "province": "安徽省",
//                        "city": "安庆",
//                        "nick_name": "支付宝小二",
//                        "is_student_certified": "T",
//                        "gender": "F",
//                    },
//                    "sign": "ERITJKEIJKJHKKKKKKKHJEREEEEEEEEEEE",
//                }
                //token过期
                if ($result->alipay_user_info_share_response->code == 20001) {
                    $alipaytoken = self::getAlipayToken($auth_code, $userid, false, CRedis::ALI_SCOPE_AUTH_MERGE);
                    $result      = $aop->execute($request, $alipaytoken);
                }

                if ($result->alipay_user_info_share_response->code == 10000) {
                    $user_id              = $result->alipay_user_info_share_response->user_id;
                    $avatar               = isset($result->alipay_user_info_share_response->avatar) ? $result->alipay_user_info_share_response->avatar : '';
                    $user_type            = isset($result->alipay_user_info_share_response->user_type) ? $result->alipay_user_info_share_response->user_type : 0;
                    $user_status          = isset($result->alipay_user_info_share_response->user_status) ? $result->alipay_user_info_share_response->user_status : '';
                    $is_certified         = isset($result->alipay_user_info_share_response->is_certified) ? $result->alipay_user_info_share_response->is_certified : '';
                    $province             = isset($result->alipay_user_info_share_response->province) ? $result->alipay_user_info_share_response->province : '';
                    $city                 = isset($result->alipay_user_info_share_response->city) ? $result->alipay_user_info_share_response->city : '';
                    $nickname             = isset($result->alipay_user_info_share_response->nick_name) ? $result->alipay_user_info_share_response->nick_name : self::DEFAULT_NICKNAME;
                    $is_student_certified = isset($result->alipay_user_info_share_response->is_student_certified) ? $result->alipay_user_info_share_response->is_student_certified : '';
                    $gender               = isset($result->alipay_user_info_share_response->gender) ? $result->alipay_user_info_share_response->gender : '';

                    $userinfo = [
                        'avatar'               => $avatar,
                        'user_type'            => $user_type,
                        'user_status'          => $user_status,
                        'is_certified'         => $is_certified,
                        'province'             => $province,
                        'city'                 => $city,
                        'nickname'             => $nickname,
                        'is_student_certified' => $is_student_certified,
                        'gender'               => $gender,
                        'is_check_user'        => 1,
                        'is_check_ant'         => 1,
                        'utime'                => $date,
                    ];
                    //更新用户信息
                    $res      = self::update($user_id, $userinfo);
                    if ($res && $res['iRet'] == 0) {
                        return true;
                    }
                } else {
                    throw new \Exception($result->alipay_user_info_share_response->msg, CError::ERR_ALIPAY_GETUSERINFO);
                }
            }

            return false;
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /*
     * 获取阿里用户详细信息
     * @param type $auth_code 阿里认证码
     * @param type $userid 用户id
     * @param boolean true|false
     */

    static public function getAlipayuserinfo($auth_code, $userid) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        $date  = date("Y-m-d H:i:s");
        try {
            $alipaytoken = '';
            if ($auth_code !== '') {
                $alipaytoken = self::getAlipayToken($auth_code, $userid, true, CRedis::ALI_SCOPE_AUTH_USER);
            } else {
                $alipaytoken_authuser = self::getAlipayToken('', $userid, true, CRedis::ALI_SCOPE_AUTH_MERGE);
                if ($alipaytoken_authuser) {
                    $alipaytoken = $alipaytoken_authuser;
                } else {
                    $alipaytoken = self::getAlipayToken('', $userid, true, CRedis::ALI_SCOPE_AUTH_USER);
                }
            }

            if ($alipaytoken) {
                $aop     = self::getAop();
                $request = new \AlipayUserInfoShareRequest();
                $result  = $aop->execute($request, $alipaytoken);
//                {
//                    "alipay_user_info_share_response": {
//                        "code": "10000",
//                        "msg": "Success",
//                        "user_id": "2088102104794936",
//                        "avatar": "http://tfsimg.alipay.com/images/partner/T1uIxXXbpXXXXXXXX",
//                        "user_type": "1",
//                        "user_status": "T",
//                        "is_certified": "T",
//                        "province": "安徽省",
//                        "city": "安庆",
//                        "nick_name": "支付宝小二",
//                        "is_student_certified": "T",
//                        "gender": "F",  //M为男性，F为女性
//                    },
//                    "sign": "ERITJKEIJKJHKKKKKKKHJEREEEEEEEEEEE",
//                }
                //token过期
                if ($result->alipay_user_info_share_response->code == 20001) {
                    if ($auth_code) {
                        $alipaytoken = self::getAlipayToken($auth_code, $userid, false, CRedis::ALI_SCOPE_AUTH_USER);
                    } else {
                        $alipaytoken_authuser = self::getAlipayToken('', $userid, false, CRedis::ALI_SCOPE_AUTH_MERGE);
                        if ($alipaytoken_authuser) {
                            $alipaytoken = $alipaytoken_authuser;
                        } else {
                            $alipaytoken = self::getAlipayToken('', $userid, false, CRedis::ALI_SCOPE_AUTH_USER);
                        }
                    }
                    $result = $aop->execute($request, $alipaytoken);
                }

                if ($result->alipay_user_info_share_response->code == 10000) {
                    $user_id              = $result->alipay_user_info_share_response->user_id;
                    $avatar               = isset($result->alipay_user_info_share_response->avatar) ? $result->alipay_user_info_share_response->avatar : '';
                    $user_type            = isset($result->alipay_user_info_share_response->user_type) ? $result->alipay_user_info_share_response->user_type : 0;
                    $user_status          = isset($result->alipay_user_info_share_response->user_status) ? $result->alipay_user_info_share_response->user_status : '';
                    $is_certified         = isset($result->alipay_user_info_share_response->is_certified) ? $result->alipay_user_info_share_response->is_certified : '';
                    $province             = isset($result->alipay_user_info_share_response->province) ? $result->alipay_user_info_share_response->province : '';
                    $city                 = isset($result->alipay_user_info_share_response->city) ? $result->alipay_user_info_share_response->city : '';
                    $nickname             = isset($result->alipay_user_info_share_response->nick_name) ? $result->alipay_user_info_share_response->nick_name : self::DEFAULT_NICKNAME;
                    $is_student_certified = isset($result->alipay_user_info_share_response->is_student_certified) ? $result->alipay_user_info_share_response->is_student_certified : '';
                    $gender               = isset($result->alipay_user_info_share_response->gender) ? $result->alipay_user_info_share_response->gender : '';

                    $userinfo = [
                        'avatar'               => $avatar,
                        'user_type'            => $user_type,
                        'user_status'          => $user_status,
                        'is_certified'         => $is_certified,
                        'province'             => $province,
                        'city'                 => $city,
                        'nickname'             => $nickname,
                        'is_student_certified' => $is_student_certified,
                        'gender'               => $gender,
                        'is_check_user'        => 1,
                        'utime'                => $date,
                    ];
                    //更新用户信息
                    $res      = self::update($user_id, $userinfo);
                    if ($res && $res['iRet'] == 0) {
                        return true;
                    }
                } else {
                    throw new \Exception($result->alipay_user_info_share_response->msg, CError::ERR_ALIPAY_GETUSERINFO);
                }
            }

            return false;
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /*
     * 登录获取阿里用户userid
     * @param type $auth_code 阿里认证码
     * @return boolean true || false
     */

    static public function alipayLogin($auth_code) {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $fields = array();
        try {
//            $aop     = self::getAop();
//            $request = new \AlipaySystemOauthTokenRequest();
//            $request->setGrantType("authorization_code");
//            $request->setCode($auth_code);
//            $result  = $aop->execute($request);

            /*
             * {
             *      "alipay_system_oauth_token_response": {
             *          "user_id": "2088102150477652",
             *          "access_token": "20120823ac6ffaa4d2d84e7384bf983531473993",
             *          "expires_in": "3600",
             *          "refresh_token": "20120823ac6ffdsdf2d84e7384bf983531473993",
             *          "re_expires_in": "3600"
             *      }
             *  }
             */
            $user_id = 1000001;
            if ($user_id) {
               // $user_id = $result->alipay_system_oauth_token_response->user_id;
                $session = new CSession();
                $res     = $session->setSessionid($user_id);
                if ($res) {
                    $connection = self::getDB();
                    $tablename  = self::getTableNameUseraccount($user_id);
                    $sql        = "select user_id from $tablename where user_id=:user_id";
                    $command    = $connection->createCommand($sql);
                    $command->bindParam(":user_id", $user_id);
                    $row        = $command->queryOne();
                    if (!$row) {
                        //插入用户信息
                        $sql_insert     = "insert into $tablename (user_id,gold) "
                                . "values(:user_id,0)";
                        $command_insert = $connection->createCommand($sql_insert);
                        $command_insert->bindParam(":user_id", $user_id);
                        $res            = $command_insert->execute();
                        if ($res) {
                            //插入用户渠道数据
                            CUserChannel::insertUserChannel($user_id, 2);
                            //享乐源新用户数据上报                            CReportxly::insertReport(CReportxly::TYPEID_NEWUSER, CUtil::getOrigin(), $user_id, '');
                            //如果是第一次进入的话。需要告知赠送金币
//                            $Guessnewbie = new Guessnewbie();
//                            $Guessnewbie->createNewbie($user_id);
                            return ['iRet' => 1, 'sMsg' => 'ok!', 'userid' => $user_id];
                        } else {
                            return ['iRet' => -99, 'sMsg' => 'error'];
                        }
                    }
                    return ['iRet' => 0, 'sMsg' => 'ok!', 'userid' => $user_id];
                }
            }
//            CUtil::writeLog($func, CError::ERR_SYSTEM, json_encode($result), microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => -99, 'sMsg' => 'error'];
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => -99, 'sMsg' => 'error'];
        }
    }

    static public function aliRawExchange($userid, $camp_id, $json_ua = '') {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $fields = array();
        try {
            $aop     = self::getAop();
            $request = new \AlipayMarketingCampaignDrawcampTriggerRequest();
            $req     = [
                'user_id' => $userid,
                'camp_id' => $camp_id,
                'json_ua' => $json_ua,
            ];
            $request->setBizContent(json_encode($req));
            $result  = $aop->execute($request);
            return ["iRet" => 0, "sMsg" => "", "ali_result" => $result];
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
    }

    /*
     * 调用支付宝兑奖活动接口
     * @param type $userid 用户id
     * @param type $camp_id 抽奖活动id
     * @return boolean true|false
     */

    static public function aliExchange($userid, $camp_id) {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $fields = array();
//        {
//            "alipay_marketing_campaign_drawcamp_trigger_response":{
//                "camp_id":"62412",
//                "camp_log_id":"17080142100929939551",
//                "code":"10000",
//                "msg":"Success",
//                "prize_flag":"测试奖品0731",
//                "prize_id":"33039",
//                "prize_name":"测试奖品",
//                "trigger_result":true,
//            },
//            "sign":"tkdkFw==",
//        }
        try {
            $aop          = self::getAop();
            $request      = new \AlipayMarketingCampaignDrawcampTriggerRequest();
            $req          = [
                'user_id' => $userid,
                'camp_id' => $camp_id,
            ];
            $request->setBizContent(json_encode($req));
            $result       = $aop->execute($request);
            $responseNode = str_replace(".", "_", $request->getApiMethodName()) . "_response";
            $resultCode   = $result->$responseNode->code;
            //var_dump($result);
            //extend_field
            if (!empty($resultCode) && $resultCode == 10000) {
                if ($result->$responseNode->trigger_result) {
                    return ['iRet' => 0, 'sMsg' => 'ok'];
                } else if (preg_match('/规则中心/', $result->$responseNode->extend_field)) {
                    return ['iRet' => 99, 'sMsg' => '您的账户还未绑定淘宝账户'];
                } else {
                    return ['iRet' => 99, 'sMsg' => '已达当前兑换次数上限，看看其他奖品吧'];
                }
            }

            $error = json_encode($result);
            CUtil::writeLog($func, CError::ERR_SYSTEM, "exchange:userid:{$userid},error:{$error}", microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => '网络繁忙,请稍后再试<br/>'];
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
    }

    /*
     * 获取阿里用户积分信息
     * @param type $auth_code 阿里认证码
     * @param type $userid    用户id
     * @param number|boolean
     */

    static public function getAlipayuserscore($auth_code, $userid) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        $date  = date("Y-m-d H:i:s");
        try {
            $alipaytoken = '';
            if ($auth_code !== '') {
                $alipaytoken = self::getAlipayToken($auth_code, $userid, true, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
            } else {
                $alipaytoken_authuser = self::getAlipayToken('', $userid, true, CRedis::ALI_SCOPE_AUTH_MERGE);
                if ($alipaytoken_authuser) {
                    $alipaytoken = $alipaytoken_authuser;
                } else {
                    $alipaytoken = self::getAlipayToken('', $userid, true, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
                }
            }

            if ($alipaytoken) {
                $aop     = self::getAop();
                $request = new \AlipayUserGradeQueryRequest();
                $result  = $aop->execute($request, $alipaytoken);
//                {
//                    "alipay_user_grade_query_response": {
//                        "code": "10000",
//                        "msg": "Success",
//                        "balance": "4349",
//                        "grade": "golden", 会员等级
//                    },
//                    "sign": "ERITJKEIJKJHKKKKKKKHJEREEEEEEEEEEE",
//                }
                //token过期
                if (!empty($result->alipay_user_grade_query_response->code) && $result->alipay_user_grade_query_response->code == 20001) {
                    if ($auth_code) {
                        $alipaytoken = self::getAlipayToken($auth_code, $userid, false, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
                    } else {
                        $alipaytoken_authuser = self::getAlipayToken('', $userid, false, CRedis::ALI_SCOPE_AUTH_MERGE);
                        if ($alipaytoken_authuser) {
                            $alipaytoken = $alipaytoken_authuser;
                        } else {
                            $alipaytoken = self::getAlipayToken('', $userid, false, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
                        }
                    }
                    $result = $aop->execute($request, $alipaytoken);
                }

                if (!empty($result->alipay_user_grade_query_response->code) && $result->alipay_user_grade_query_response->code == 10000) {
                    $score = $result->alipay_user_grade_query_response->balance;
                    CUserScore::updateUserscore($userid, $score);
                    $array = ['is_check_ant' => 1];
                    $res   = self::update($userid, $array);

                    return $score;
                } else {
                    throw new \Exception($result->alipay_user_grade_query_response->msg, CError::ERR_ALIPAY_GETUSERSCORE);
                }
            }

            return false;
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /*
     * 调用支付宝扣积分接口
     * @param type $benefit_id 权益对应编号
     * @param type $out_biz_no 业务流水号
     * @param type $biz_type 业务大类
     * @param type $sub_biz_type 业务子类
     * @param type $auth_code 认证码
     * @param type $userid 用户id
     * @return boolean true|false
     */

    static public function aliPointDeduct($benefit_id, $out_biz_no, $biz_type, $sub_biz_type, $auth_code, $userid) {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $fields = array();
        $date   = date("Y-m-d H:i:s");

        try {
            $alipaytoken = '';
            if ($auth_code !== '') {
                $alipaytoken = self::getAlipayToken($auth_code, $userid, true, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
            } else {
                $alipaytoken_authuser = self::getAlipayToken('', $userid, true, CRedis::ALI_SCOPE_AUTH_MERGE);
                if ($alipaytoken_authuser) {
                    $alipaytoken = $alipaytoken_authuser;
                } else {
                    $alipaytoken = self::getAlipayToken('', $userid, true, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
                }
            }
            if ($alipaytoken) {
                $aop          = self::getAop();
                $request      = new \AlipayUserPointDeductRequest();
                /*
                 * $request
                 * benefit_id    string   maxlength 5   权益对应编号
                 * out_biz_no    string   maxlength 64  业务流水号
                 * biz_date      Date     maxlength 24  yyyy-MM-dd HH:mm:ss 请求时间
                 * biz_type      string   maxlength 32  业务大类
                 * sub_biz_type  string   maxlength 32  业务子类
                 */
                $req          = [
                    'benefit_id'   => $benefit_id,
                    'out_biz_no'   => $out_biz_no,
                    'biz_date'     => $date,
                    'biz_type'     => $biz_type,
                    'sub_biz_type' => $sub_biz_type,
                ];
                $request->setBizContent(json_encode($req));
                $result       = $aop->execute($request, $alipaytoken);
                /*
                 * $result
                 * {
                 *      "alipay_user_point_deduct_response":{
                 *          "code":"10000",
                 *          "msg":"Success",
                 *          },
                 *      "sign":"tkdkFw==",
                 *  }
                 */
                $responseNode = str_replace(".", "_", $request->getApiMethodName()) . "_response";
                $resultCode   = $result->$responseNode->code;

                //token过期
                if (!empty($resultCode) && $resultCode == 20001) {
                    if ($auth_code) {
                        $alipaytoken = self::getAlipayToken($auth_code, $userid, false, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
                    } else {
                        $alipaytoken_authuser = self::getAlipayToken('', $userid, false, CRedis::ALI_SCOPE_AUTH_MERGE);
                        if ($alipaytoken_authuser) {
                            $alipaytoken = $alipaytoken_authuser;
                        } else {
                            $alipaytoken = self::getAlipayToken('', $userid, false, CRedis::ALI_SCOPE_ANT_MEMBER_INFO);
                        }
                    }
                    $result = $aop->execute($request, $alipaytoken);
                }

                $responseNode = str_replace(".", "_", $request->getApiMethodName()) . "_response";
                $resultCode   = $result->$responseNode->code;

                if (!empty($resultCode) && $resultCode == 10000) {
                    return true;
                }
                return false;
            }

            return false;
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /*
     * 调用支付宝返还积分接口
     * @param type $userid 用户id
     * @param type $out_biz_no 业务流水号
     * @param type $biz_type 业务大类
     * @param type $sub_biz_type 业务子类
     * @return boolean true|false
     */

    static public function aliPointRefund($userid, $out_biz_no, $biz_type, $sub_biz_type) {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $fields = array();
        $date   = date("Y-m-d H:i:s");

        try {
            $aop          = self::getAop();
            $request      = new \AlipayUserPointRefundRequest();
            /*
             * $request
             * out_biz_no    string   maxlength 64  业务流水号
             * biz_type      string   maxlength 32  业务大类
             * sub_biz_type  string   maxlength 32  业务子类
             * user_id       string   maxlength 18  用户id
             */
            $req          = [
                'out_biz_no'   => $out_biz_no,
                'biz_type'     => $biz_type,
                'sub_biz_type' => $sub_biz_type,
                'user_id'      => $userid,
            ];
            $request->setBizContent(json_encode($req));
            $result       = $aop->execute($request);
            /*
             * $result
             * {
             *      "alipay_user_point_refund_response":{
             *          "code":"10000",
             *          "msg":"Success",
             *          },
             *      "sign":"tkdkFw==",
             *  }
             */
            $responseNode = str_replace(".", "_", $request->getApiMethodName()) . "_response";
            $resultCode   = $result->$responseNode->code;

            if (!empty($resultCode) && $resultCode == 10000) {
                return true;
            }
            return false;
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /**
     * 获取用户昵称
     * @param integer $user_id
     * @return string ''
     */
    public function getNicknameFromCache($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $idsuf           = substr($user_id, -3, 3);
            $userCacheFields = array(
                self::CACHE_USER_NICKNAME,
            );
            $userCacheInfo   = $this->getUserInfoCache($user_id, $userCacheFields);
            if (!$userCacheInfo) {
                $connection = self::getDB();
                $tablename  = self::getTableNameUser($user_id);
                $sql        = "select nickname from $tablename where user_id=:user_id";
                $command    = $connection->createCommand($sql);
                $command->bindParam(":user_id", $user_id);
                $row        = $command->queryOne();
                if ($row) {
                    return ($row['nickname']) ? ($row['nickname']) : '蚂蚁会员' . $idsuf;
                } else {
                    return '蚂蚁会员' . $idsuf;
                }
            } else {
                if ($userCacheInfo[self::CACHE_USER_NICKNAME] == '') {
                    return '蚂蚁会员' . $idsuf;
                } else {
                    return $userCacheInfo[self::CACHE_USER_NICKNAME];
                }
            }
        } catch (\Exception $ex) {
            CUtil::writeLog($func, CError::ERR_DB, $ex->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return '蚂蚁会员' . $idsuf;
        }
    }

    /**
     * 获取缓存中的某些字段的信息
     * 如果缓存不存在，会自动加载数据库数据并创建缓存
     * @param type $userid  用户id
     * @param type $fields  读取的字段数组，如 [SELF::CACHE_USER_NICKNAME]
     * @return false| 返回数组 [SELF::CACHE_USER_NICKNAME=>'0']
     * 注意：
     *      1、返回字段直接从redis中获取，调用方需要注意返回的数据都是字符串类型
     *      2、用户不存在时，会自动创建默认缓存，并返回默认值
     */
    public function getUserInfoCache($userid, $fields) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $redis = new CRedis();
            $key   = CRedis::H_USER_INFO_KEY . $userid;
            $ttl   = $redis->ttl($key); //TTL 查询生存时间，秒，   key不存在 -2，key存在但没有设置生存时间 -1
            $ret   = [];
            if ($ttl == -2) {
                //键不存在
                $bReadDB = TRUE; //标记从db中读取数据
                //重新加载db数据
                $data    = $this->queryUserInfoFromMysql($userid);
                if ($data === FALSE) {
                    throw new \Exception("queryUserInfoFromMysql failed", CError::ERR_SYSTEM);
                }
                //return $data;
                foreach ($fields as $f) {
                    $ret[$f] = $data[$f];
                }
                $bGetData = TRUE; //标记，已经获取到数据
                //设置缓存
                $redis->hmset($key, $data);
            } else {
                $data = $redis->hmget($key, $fields);
                ///可能存在bug，无法遍历data

                $bReload = FALSE;
                //检查，若缓存中某个值为null，重新加载缓存
                foreach ($data as $k => $v) {
                    if ($v === null) {
                        $data    = $this->queryUserInfoFromMysql($userid);
                        $redis->hmset($key, $data);
                        $bReload = TRUE;
                        CUtil::writeLog($func, 0, "reload cache,userid:{$userid}", microtime(TRUE) - $start, 'info', __METHOD__);
                        break;
                    }
                }

                if ($bReload) {
                    foreach ($fields as $f) {
                        $ret[$f] = $data[$f];
                    }
                } else {
                    $i = 0;
                    foreach ($fields as $f) {
                        $ret[$f] = $data[$i];
                        $i++;
                    }
                }

                $bGetData = TRUE; //标记，已经获取到数据
            }
            if ($ttl < 0) {
                $redis->expire($key, CRedis::EXPIRE_HASH_USER_INFO_KEY); //设置生命周期
            }

            return $ret;
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);

            if (isset($bGetData) && $bGetData) {
                //如果取得数据后发生异常，依然返回数据
                return $ret;
            }
            if (!isset($bReadDB)) {
                //redis操作导致异常，尝试从db中查询数据
                try {
                    $data = $this->queryUserInfoFromMysql($userid);
                    if ($data) {
                        $ret = [];
                        foreach ($fields as $f) {
                            $ret[$f] = $data[$f];
                        }
                        return $ret;
                    }
                } catch (\Exception $ex) {
                    $errCode = $ex->getCode();
                    $errMsg  = $ex->getMessage();
                    $sMsg    = "code:{$errCode},msg:{$errMsg}";
                    CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
                }
            }
            return FALSE;
        }
    }

    /**
     * 从数据库中查询某个用户的信息
     * 注意同步更新 queryUsersInfoFromMysql 接口
     * @param type $userid
     * @return boolean
     * @throws \Exception
     */
    private function queryUserInfoFromMysql($userid) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $connection = $this->getDB();
            $tableUser  = $this->getTableNameUser($userid);

            $sql = "select "
                    . "nickname,"
                    . "avatar,"
                    . "user_type,"
                    . "user_status,"
                    . "is_certified,"
                    . "province,"
                    . "city,"
                    . "is_student_certified,"
                    . "gender,"
                    . "is_check_user,"
                    . "is_check_ant "
                    . "from {$tableUser} "
                    . "where user_id=:user_id";

            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $userid);
            $ret     = $command->queryOne();
            if (!$ret) {
                //t_user表无记录
                $ret = [];
                // throw new \Exception("not find in t_user:" . $userid, CError::ERR_SYSTEM);
            }
            if (!isset($ret[self::CACHE_USER_NICKNAME]) || $ret[self::CACHE_USER_NICKNAME] === NULL) {
                $ret[self::CACHE_USER_NICKNAME] = '';
            }
            if (!isset($ret[self::CACHE_USER_AVATAR]) || $ret[self::CACHE_USER_AVATAR] === NULL) {
                $ret[self::CACHE_USER_AVATAR] = '';
            }
            if (!isset($ret[self::CACHE_USER_USERTYPE]) || $ret[self::CACHE_USER_USERTYPE] === NULL) {
                $ret[self::CACHE_USER_USERTYPE] = 0;
            }
            if (!isset($ret[self::CACHE_USER_USERSTATUS]) || $ret[self::CACHE_USER_USERSTATUS] === NULL) {
                $ret[self::CACHE_USER_USERSTATUS] = 'T';
            }
            if (!isset($ret[self::CACHE_USER_CERITIFIED]) || $ret[self::CACHE_USER_CERITIFIED] === NULL) {
                $ret[self::CACHE_USER_CERITIFIED] = 'T';
            }
            if (!isset($ret[self::CACHE_USER_PROVINCE]) || $ret[self::CACHE_USER_PROVINCE] === NULL) {
                $ret[self::CACHE_USER_PROVINCE] = '';
            }
            if (!isset($ret[self::CACHE_USER_CITY]) || $ret[self::CACHE_USER_CITY] === NULL) {
                $ret[self::CACHE_USER_CITY] = '';
            }
            if (!isset($ret[self::CACHE_USER_STUDENTCERTIFIED]) || $ret[self::CACHE_USER_STUDENTCERTIFIED] === NULL) {
                $ret[self::CACHE_USER_STUDENTCERTIFIED] = 'F';
            }
            if (!isset($ret[self::CACHE_USER_GENDER]) || $ret[self::CACHE_USER_GENDER] === NULL) {
                $ret[self::CACHE_USER_GENDER] = 'm';
            }
            if (!isset($ret[self::CACHE_USER_CHECKUSER]) || $ret[self::CACHE_USER_CHECKUSER] === NULL) {
                $ret[self::CACHE_USER_CHECKUSER] = 0;
            }
            if (!isset($ret[self::CACHE_USER_CHECKANT]) || $ret[self::CACHE_USER_CHECKANT] === NULL) {
                $ret[self::CACHE_USER_CHECKANT] = 0;
            }
            return $ret;
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return FALSE;
        }
    }

    /**
     * 查看用户是否支付宝授权用户信息
     * @param integer $user_id
     * @return int 0|1
     */
    static public function getIscheckalipay($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $connection = self::getDB();
            $tablename  = self::getTableNameUser($user_id);
            $sql        = "select is_check_user from $tablename where user_id=:user_id";
            $command    = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $row        = $command->queryOne();
            if ($row) {
                return (int) $row['is_check_user'];
            }
            return 0;
        } catch (\Exception $ex) {
            CUtil::writeLog($func, CError::ERR_DB, $ex->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return 0;
        }
    }

    /**
     * 查看用户是否支付宝授权查看用户积分
     * @param integer $user_id
     * @return int 0|1
     */
    static public function getIscheckalipayant($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $connection = self::getDB();
            $tablename  = self::getTableNameUser($user_id);
            $sql        = "select is_check_ant from $tablename where user_id=:user_id";
            $command    = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $row        = $command->queryOne();
            if ($row) {
                return (int) $row['is_check_ant'];
            }
            return 0;
        } catch (\Exception $ex) {
            CUtil::writeLog($func, CError::ERR_DB, $ex->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return 0;
        }
    }

    /**
     * 查看用户授权信息
     * @param integer $user_id
     * @return array
     */
    static public function getIscheckalipayall($user_id) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        $ret   = array('iRet' => 0, 'sMsg' => 'ok', 'data' => ['is_check_user' => 0, 'is_check_ant' => 0]);
        try {
            $connection = self::getDB();
            $tablename  = self::getTableNameUser($user_id);
            $sql        = "select is_check_user,is_check_ant from $tablename where user_id=:user_id";
            $command    = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $row        = $command->queryOne();
            if ($row) {
                $ret['data'] = [
                    'is_check_user' => $row['is_check_user'],
                    'is_check_ant'  => $row['is_check_ant'],
                ];
            }
            return $ret;
        } catch (\Exception $ex) {
            CUtil::writeLog($func, CError::ERR_DB, $ex->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
    }

    /**
     * 查看用户是否需要更新信息 大于固定时间未更新则更新
     * @param integer $user_id
     * @param integer $second default 86400 1day
     * @return boolean true|false
     */
    static public function getIsneedupdateinfo($user_id, $second = 86400) {
        $start = microtime(TRUE);
        $func  = __FUNCTION__;
        try {
            $connection = self::getDB();
            $tablename  = self::getTableNameUser($user_id);
            $sql        = "select UNIX_TIMESTAMP(utime) as utime from $tablename where user_id=:user_id";
            $command    = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $row        = $command->queryOne();
            if ($row) {
                if (time() - $row['utime'] > $second) {
                    return true;
                }
            }
            return false;
        } catch (\Exception $ex) {
            CUtil::writeLog($func, CError::ERR_DB, $ex->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /*
     * 查询金币数量
     * @param $userid 用户id
     * @return array ['iRet' => 0, 'sMsg' => 'ok' 'rest_gold'= 0]
     */

    public function querygold($userid) {
        $start = microtime(TRUE);
        $time  = time();
        $func  = __FUNCTION__;
        $ret   = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $tableUseraccount = $this->getTableNameUseraccount($userid);
            $connection       = $this->getDB();

            $sql     = "select gold from $tableUseraccount where user_id = :user_id";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $userid);
            $res     = $command->queryOne();

            if ($res) {
                $ret['rest_gold'] = $res['gold'];
            } else {
                $ret['rest_gold'] = 0;
            }
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_DB, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    /**
     * 进行增减金币操作
     * @param type :$userid 用户id
     * @param type :$actid  活动id
     * @param type :$cost   花费金币
     * @param type :$type   流水类型
     * @return array ['iRet' => 0, 'sMsg' => 'ok' ,sOrder_id = '']
     */
    public function updateGold($userid, $actid, $cost, $type) {
        $func  = __FUNCTION__;
        $start = microtime(TRUE);

        if ($cost > 10000000) {
            CUtil::writeLog($func, CError::ERR_SYSTEM, "user_id:{$userid}|actid:{$actid}|cost:{$cost}|type:{$type}", microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => 'limit error',];
        }

        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $orderid          = "";
            $connection       = $this->getDB();
            $transaction      = $connection->beginTransaction();
            $tableUseraccount = $this->getTableNameUseraccount($userid);
            if ($cost >= 0) {
                $sql = "update {$tableUseraccount} set gold=gold+:cost where user_id=:user_id";
            } else {
                $sql = "update {$tableUseraccount} set gold=gold+:cost where user_id=:user_id and gold>=abs(:cost)";
            }
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $userid);
            $command->bindParam(":cost", $cost);
            $bSucc   = $command->execute();
            if (!$bSucc) {
                //扣金币失败
                $errMsg = "金币更新失败";
                throw new \Exception($errMsg, CError::ERR_SYSTEM);
            }

            $tableGoldFlow = TGoldFlow::tableName();
            $connection1   = TGoldFlow::getDb();

            if ($actid == GuessExchange::PAOPAOTANG_ACT_ID) {
                $transaction->commit();
                return ['iRet' => 0, 'sMsg' => 'ok'];
            }

            $sql      = "insert into {$tableGoldFlow} (order_id,user_id,src_id,type,gold,src_ip) "
                    . "values (:order_id,:user_id,:src_id,:type,:gold,:src_ip)";
            $command1 = $connection1->createCommand($sql);
            $orderid  = $this->createOrderId($userid, $actid);
            $command1->bindParam(":order_id", $orderid);
            $command1->bindParam(":user_id", $userid);
            $command1->bindParam(":src_id", $actid);
            $command1->bindParam(":type", $type);
            $command1->bindParam(":gold", $cost);
            $src_ip   = '';
            if (method_exists(Yii::$app->request, 'getUserIP')) {
                $src_ip = Yii::$app->request->getUserIP();
            }

            $command1->bindParam(":src_ip", $src_ip);
            $command1->execute();
            //////////////////////////////////////来抽奖
//            if ($actid != GuessExchange::COME_PRIZE_ACT_ID){
//                CComeDrawPrize::userAddFreeTime($userid);
//            }
            CGameRank::setFrindGameType($userid, 1);
            $transaction->commit();
            return ['iRet' => 0, 'sMsg' => '更新成功', 'sOrder_id' => $orderid];
        } catch (\Exception $ex) {
            if (isset($transaction)) {
                $transaction->rollBack();
            }
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg, 'sOrder_id' => $orderid];
        }
    }

    /*
     * 生成金币流水订单号
     * @param type $uid 用户id
     * @param type $actid 活动id
     * @return string  20170731111743_2088902319381244_0001_041812 time+uid+actid+random
     */

    static public function createOrderId($uid, $actid) {
        $start  = microtime(TRUE);
        $func   = __FUNCTION__;
        $time   = date('YmdHis');
        $random = rand(10000, 99999);
        $uid    = sprintf('%08s', $uid);
        $actid  = sprintf('%04s', $actid);
        $random = sprintf('%06s', $random);
        return $time . "_" . $uid . "_" . $actid . "_" . $random;
    }

    static public function isInBlacklist($userid) {
        $blacklist = [
            '2088902573549853',
//            '2088902319381244', //wgw
//            '2088812040534885',//fish
//            '2088902001748191',//chaos
            '2088032069094067',
            '2088032070923927',
            '2088922510914900',
            '2088002062271280', //河南安阳张自峰
            '2088902601801711',
            '2088922662372438',
            '2088202211805205',
            '2088122658305259',
            '2088922699212590',
            '2088922706674720',
            '2088922706188670',
            '2088922718237030',
            '2088922711575649',
            '2088922663705770',
            '2088902601801711',
            '2088922557032654', //天津 张志国
            '2088412002432839',
            '2088922576365005',
            '2088922574367140',
            '2088812482296219',
            '2088922557666468',
            '2088922708181286',
            '2088002639180959',
            '2088922690154141',
            '2088122368377090', //山西 孙尉尉
            '2088702526863193',
            '2088802760783500',
            '2088522140550299',
        ];
        if (in_array($userid, $blacklist)) {
            return True;
        } else {
            return False;
        }
    }

    public function isNewUser($userid) {
        $start = microtime(TRUE);
        $time  = time();
        $func  = __FUNCTION__;
        $ret   = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $tableUseraccount = $this->getTableNameUseraccount($userid);
            $connection       = $this->getDB();

            $sql     = "select ctime from $tableUseraccount where user_id = :user_id";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $userid);
            $res     = $command->queryOne();

            if ($res) {
                $ctime = strtotime($res['ctime']);
                if (($time - $ctime) > 60 * 60 * 24) {
                    return false;
                }
            }
            return true;
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_DB, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return true;
        }
    }

    static public function isUser($userid) {
        $start = microtime(TRUE);
        $time  = time();
        $func  = __FUNCTION__;
        try {
            $tableUseraccount = self::getTableNameUseraccount($userid);
            $connection       = self::getDB();

            $sql     = "select * from $tableUseraccount where user_id = :user_id";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $userid);
            $res     = $command->queryOne();

            if ($res) {
                return true;
            }
            return false;
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_DB, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return false;
        }
    }

    /**
     * @param $user_id
     * @return string
     * 获取用户注册时间
     */
    public static function getUserRegTime($user_id) {
        $start = time();
        try {
            $tableUseraccount = self::getTableNameUseraccount($user_id);
            $connection       = self::getDB();
            $redis            = new CRedis();
            $redis_key        = CRedisKeys::UserRegTimeKey($user_id);
            $ctime            = $redis->get($redis_key);
            if (!$ctime) {
                $sql     = "select `ctime` from $tableUseraccount where user_id = :user_id";
                $command = $connection->createCommand($sql);
                $command->bindParam(":user_id", $user_id);
                $res     = $command->queryOne();
                $ctime   = isset($res['ctime']) ? $res['ctime'] : "";
                $redis->set($redis_key, $ctime);
                $redis->expire($redis_key, 86400);
            }
        } catch (\Exception $e) {
            CUtil::writeLog(__FUNCTION__, CError::ERR_DB, $e->getMessage(), microtime(TRUE) - $start, 'error', __METHOD__);
            $ctime = "";
        }

        return $ctime;
    }

}
