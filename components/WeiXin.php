<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/5/14
 * Time: 17:39
 * https://mp.weixin.qq.com/wiki?t=resource/res_main&id=mp1421140183
 */
namespace app\components;

use app\models\CUtil;

class WeiXin  {
    protected static $_instance = array ();

    public static $me = array ();

    /**
     * error code 说明.
     * <ul>
     *    <li>-41001: encodingAesKey 非法</li>
     *    <li>-41003: aes 解密失败</li>
     *    <li>-41004: 解密后得到的buffer非法</li>
     *    <li>-41005: base64加密失败</li>
     *    <li>-41016: base64解密失败</li>
     * </ul>
     */
    CONST ErrorCode = [
        'OK'                => 0,
        'IllegalAesKey'     => -41001,
        'IllegalIv'         => -41002,
        'IllegalBuffer'     => -41003,
        'DecodeBase64Error' => -41004,
    ];

    public function __construct() {

    }


    public static function factory() {

        if (!isset(self::$_instance['weixin_instance']) || !is_object ( self::$_instance['weixin_instance'])) {
            self::$_instance ['weixin_instance'] = new self();
        }

        return self::$_instance ['weixin_instance'];
    }

    /**
     * @param string $code
     * @return mixed
     * 获取Access Token
     */
    public function getAccessInfo($code=''){
        if(!$code) {
            return [];
        }
        $key   = CRedisKeys::weiXinFbAccessToken($code);
        $redis = new CRedis();
        $ret   = $redis->get($key);
        $ret   = json_decode($ret,true);
        if(empty($ret)){
            $weixin_config = CUtil::getConfigNew('weixin');
            $appId     = isset($weixin_config['appId'])     ? $weixin_config['appId'] : "";
            $appSecret = isset($weixin_config['appSecret']) ? $weixin_config['appSecret'] : "";
            $url       = "https://api.weixin.qq.com/sns/oauth2/access_token?appid={$appId}&secret={$appSecret}&code={$code}&grant_type=authorization_code";

            $ret = CUtil::curl_get($url);
            $ret = json_decode($ret,true);

            if(empty($ret['access_token']) || empty($ret['openid'])) {
                die("获取Token 失败");
            }

            $expire = isset($ret['expires_in']) ? intval($ret['expires_in']) : 7200;
            $redis->SETEX($key, $expire, json_encode($ret));
        }

        return $ret;
    }

    /**
     * @param string $code
     * @return mixed
     * 获取Access Token
     */
    public function getGpAccessInfo($js_code=''){
        if(!$js_code) {
            return [];
        }
        $skey = CRedisKeys::weiXinGpAccessToken($js_code);
        $key   = 'wxgame_guesspets_sessionid' . $skey;
        $redis = new CRedis();
        $ret   = $redis->get($key);
        $ret   = json_decode($ret,true);
        if(empty($ret)){
//            $weixin_config = CUtil::getConfigNew('weixin');
//            $appId     = isset($weixin_config['appId'])     ? $weixin_config['appId'] : "";
//            $appSecret = isset($weixin_config['appSecret']) ? $weixin_config['appSecret'] : "";
//            $url       = "https://api.weixin.qq.com/sns/jscode2session?appid={$appId}&secret={$appSecret}&js_code={$js_code}&grant_type=authorization_code";
//
//            $ret = CUtil::curl_get($url);
//            $ret = json_decode($ret,true);
//
//            if(empty($ret['session_key']) || empty($ret['openid'])) {
//                die("获取Token 失败");
//            }
//
//            $expire = isset($ret['expires_in']) ? intval($ret['expires_in']) : 86400;
            $ret=[''];
            $redis->SETEX($key, $expire, json_encode($ret));
        }
        $ret['sessionid'] = $skey;
        return $ret;
    }

    /**
     * @param $access_token
     * @param $openid
     * 获取微信用户信息--用来验证合法性
     */
    public function getWeiXinUserInfo($access_token,$openid) {
        //$get_user_info = "https://api.weixin.qq.com/cgi-bin/user/info?access_token={$access_token}&openid={$openid}&lang=zh_CN";

        $get_user_info = "https://api.weixin.qq.com/sns/userinfo?access_token={$access_token}&openid={$openid}";
        $info          = CUtil::curl_get($get_user_info);
        $arr           = json_decode($info, true);
        self::$me      = $arr ;
    }


    /**
     * 检验数据的真实性，并且获取解密后的明文.
     * @param $encryptedData string 加密的用户数据
     * @param $iv string 与用户数据一同返回的初始向量
     * @param $data string 解密后的原文
     *
     * @return int 成功0，失败返回对应的错误码
     */
    private function _decryptData($appId,$sessionKey,$encryptedData, $iv, &$data) {
        if (strlen($sessionKey) != 24) {
            return self::ErrorCode['IllegalAesKey'];
        }
        $aesKey=base64_decode($sessionKey);


        if (strlen($iv) != 24) {
            return self::ErrorCode['IllegalIv'];
        }
        $aesIV=base64_decode($iv);

        $aesCipher=base64_decode($encryptedData);

        $result=openssl_decrypt( $aesCipher, "AES-128-CBC", $aesKey, 1, $aesIV);
        $dataObj=json_decode( $result );

        if( $dataObj  == NULL ) {
            return self::ErrorCode['IllegalBuffer'];
        }

        if( $dataObj->watermark->appid != $appId ) {
            return self::ErrorCode['IllegalBuffer'];
        }
        $data = $result;
        return self::ErrorCode['OK'];
    }


    /**
     * @param $encryptedData
     * @param $sessionKey
     * @param $iv
     * @return array
     * 小程序 用户数据的签名验证和加解密
     * https://developers.weixin.qq.com/minigame/dev/tutorial/open-ability/signature.html
     */
    public function decryptUserData($encryptedData,$sessionKey,$iv) {
        $weixin_config = CUtil::getConfigNew('weixin');
        $appId         = isset($weixin_config['appId'])     ? $weixin_config['appId'] : "";
        $errCode       = $this->_decryptData($appId,$sessionKey,$encryptedData, $iv, $data );
        if ($errCode == 0) {
            $data = json_decode($data,true);
            return [true,$data];
        } else {
            return [false,$errCode];
        }
    }

    /**
     * @param $js_code
     * @return array
     * 根据code获取数据
     * https://developers.weixin.qq.com/minigame/dev/document/open-api/login/code2accessToken.html
     */
    public function code2accessToken($js_code) {
        $weixin_config = CUtil::getConfigNew('weixin');
        $appId     = isset($weixin_config['appId'])     ? $weixin_config['appId'] : "";
        $appSecret = isset($weixin_config['appSecret']) ? $weixin_config['appSecret'] : "";
        $url       = "https://api.weixin.qq.com/sns/jscode2session?appid={$appId}&secret={$appSecret}&js_code={$js_code}&grant_type=authorization_code";

//        $ret = "{\"session_key\":\"w\/5Brgmf0fRWnvH9GoIHBg==\",\"openid\":\"o7a5J5DmQX7RpEduCfXL6HZtBDRQ\"}";
        $ret = CUtil::curl_get($url);
        $ret = json_decode($ret,true);

        if(isset($ret['openid'])) {
            $key = CRedisKeys::weixinOsKey($ret['openid']);
            $redis = new CRedis();
            $redis->set($key, $ret['session_key']);
            $redis->expire($key, 86400);
            return [true, $ret];
        }
        return [false,$ret];
    }

}