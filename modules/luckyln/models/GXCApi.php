<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyln\models;

use Yii;
use app\models\CUtil;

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
}
