<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\lucky\models;

use Yii;
use app\models\CUtil;
use app\modules\lucky\models\TGameUser;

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
        $code   = CUtil::getRequestParam('default', 'access_code', 0);
        if ($shared) {
            return self::getHost() . "/lbank/auth/callback?code={$code}&shared=" . $shared;
        }
        return self::getHost() . "/lbank/auth/callback?code={$code}";
    }

    public static function getCheckToken($token) {
        $cache = Yii::$app->redisCache;
        $key   = __METHOD__ . $token;
        $userinfo  = $cache->get($key);
        if (!$userinfo) {
            $curl = new \linslin\yii2\curl\Curl();
            $url  = self::getHost() . "/lbank/auth/token";
            $info = $curl->setPostParams(['token' => $token])->post($url, false);
            if ($info && $info['code']==100) {
                $userinfo = $info['data'];
                $cache->set($key, $userinfo, 10);
                return $userinfo;
            }
        }

        return $userinfo;
    }

    public static function getShareCode($userid) {
        $curl       = new \linslin\yii2\curl\Curl();
        $url        = self::getHost() . "/blockcity/blockCode";
        $postFields = [
            "title"   => "幸运矿工",
            "content" => "猜对区块链挖矿矿工赢大奖",
            "url"     => self::getHost() . "/mineraward/jewel/gemquiz?shared=" . $userid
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
