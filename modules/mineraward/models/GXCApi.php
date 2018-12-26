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

    public function getHost() {
        if (ENV_SENDBOX) {
            return "https://sandbox.blockcity.gxb.io";
        }
        return "https://blockcity.gxb.io";
    }

    public function pay($param) {
        $url = $this->getHost()."/api/blockpay/api/gateway";
        
    }

}
