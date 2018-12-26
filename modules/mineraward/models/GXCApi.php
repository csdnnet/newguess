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
            return "http://rouge.lendx.vip.com";
        }
        return "https://blockcity.gxb.io";
    }

    public static function getAuthUrl() {
        return self::getHost() . "/blockcity/auth/authorize";
    }

}
