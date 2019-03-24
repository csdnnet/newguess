<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\mineraward\models;

use Yii;
use app\models\CUtil;
use app\modules\mineraward\models\TGameUser;

/**
 * Description of GXCApi
 *
 * @author 13986
 */
class GXCApi {

    public static function getHost() {
        return Yii::$app->params['api_domain'];
    }

    public static function getAuthUrl() {
        $shared = CUtil::getRequestParam('cookie', 'shared', 0);
        $shared = $shared != 0 ? $shared : CUtil::getRequestParam('default', 'shared', 0);
        if ($shared) {
            return self::getHost() . "/blockcity/auth/authorize?shared=" . $shared;
        }
        return self::getHost() . "/blockcity/auth/authorize";
    }

    public static function getCheckToken($token, $agent = false) {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . $token;
        $info  = $cache->get($key);
        if (!$info) {
            $curl = new \linslin\yii2\curl\Curl();
            $url  = self::getHost() . "/blockcity/auth/token?token=" . $token . ($agent ? "&agent=" . $agent : "");
            $curl->setOption(CURLOPT_TIMEOUT, 1);
            $curl->setOption(CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/535.1 (KHTML, like Gecko) Chrome/14.0.835.163 Safari/535.1");
            $curl->setOption(CURLOPT_CONNECTTIMEOUT, 1);
            for ($i = 0; $i < 3; $i++) {
                $info      = $curl->get($url);
                $http_code = $curl->getInfo(CURLINFO_HTTP_CODE);
                if ($http_code == 200 && $info) {
                    $info = json_decode($info, true);
                    if ($info) {
                        $cache->set($key, $info, 10);
                        return $info;
                    }
                }
            }
        }
        return $info;
    }

    /**
     * 获取用户信息
     * @param type $userid
     * @return boolean
     */
    public static function getUserInfo($userid) {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . $userid;
        $info  = $cache->get($key);
        if (!$info) {
            $uid  = TGameUser::getUIDByUserId($userid);
            $curl = new \linslin\yii2\curl\Curl();
            $url  = self::getHost() . "/blockcity/user/get?userId={$uid}";
            $info = $curl->get($url);
            if ($info) {
                $info = json_decode($info, true);
                $cache->set($key, $info, 30);
            }
        }
        return $info;
    }

    public static function getShareCode($userid) {
        $curl       = new \linslin\yii2\curl\Curl();
        $url        = self::getHost() . "/blockcity/blockCode";
        $postFields = [
            "title"   => "幸运矿工",
            "content" => "猜对区块链挖矿矿工赢大奖",
            "url"     => self::getHost() . "/mineraward/jewel/gemquiz?agent=blockcity&shared=" . $userid
        ];
        $response   = $curl->setOption(CURLOPT_TIMEOUT, 3)
                ->setOption(CURLOPT_SSL_VERIFYPEER, false)
                ->setOption(CURLOPT_POST, true)->setRequestBody(json_encode($postFields))
                ->setHeaders([
                    'Content-Type'   => 'application/json',
                    'Content-Length' => strlen(json_encode($postFields))
                ])
                ->post($url);
        if ($response) {
            return $info = json_decode($response, true);
        }
        return false;
    }

    /**
      #幸运矿工#复制这条信息，打开布洛克城，即可和你朋友一起[幸运矿工] ¥wehHK45hkoa¥
     */
}
