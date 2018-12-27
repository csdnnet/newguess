<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\mineraward\models;

/**
 * Description of GXCApi
 *
 * @author 13986
 */
class GXCApi {

    const ENV_SENDBOX = TRUE;

    public static function getHost() {
        if (self::ENV_SENDBOX) {
            return "http://rouge.lendx.vip";
        }
        return "https://blockcity.gxb.io";
    }

    public static function getAuthUrl() {
        return self::getHost() . "/blockcity/auth/authorize";
    }

    public static function getCheckToken($token) {
        $curl = new \linslin\yii2\curl\Curl();
        $url  = self::getHost() . "/blockcity/auth/token?token=" . $token;
        $info = $curl->get($url);
        if ($info) {
            $info = json_decode($info, true);
            return $info;
        }
        return false;
    }

    public function getUserInfo($userid) {
        $uid  = \app\modules\mineraward\models\TGameUser::getUIDByUserId($userid);
        $curl = new \linslin\yii2\curl\Curl();
        $url  = self::getHost() . "/blockcity/user/get?userId={$uid}";
        $info = $curl->get($url);
        if ($info) {
            $info = json_decode($info, true);
            return $info;
        }
        return false;
    }

    public function getShareContent($userid) {
        $curl       = new \linslin\yii2\curl\Curl();
        $url        = self::getHost() . "/blockcity/blockCode";
        $title      = "幸运矿工，猜对区块链挖矿矿工赢大奖";
        $content    = "长按复制这段文字后，打开布洛克城APP，可进入「幸运矿工」";
        $postFields = [
            "title"   => "幸运矿工，猜对区块链挖矿矿工赢大奖",
            "content" => "长按复制这段文字后，打开布洛克城APP，可进入「幸运矿工」",
            "url"     => "http://rouge.lendx.vip/index.php/mineraward/jewel/gemquiz?shared=" . $userid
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
            $info = json_decode($info, true);
            if (isset($info['data'])) {
                return "【{$title}】{$content}¥{$info['data']}¥";
            }
        }
        return false;
    }

}
