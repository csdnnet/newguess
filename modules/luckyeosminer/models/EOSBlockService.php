<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\luckyeosminer\models;

use Yii;

/**
 * Description of GXCBlockService
 *
 * @author 13986
 */
class EOSBlockService extends \app\models\BlockService {

    public $code = "EOS";

    public function formatBlockInfo($blockNum, $info) {
        $data = json_decode($info, true);
        if ($data && $data['errno'] == 0) {
            $info = $data['data'];
            if ($info && isset($info['id']) && strlen($info['id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
                $time = strtotime($info['timestamp']) + 8 * 60 * 60; //$info['block_num']
                return ['blockId' => $blockNum, 'blockHash' => $info['id'], 'blockTime' => $time];
            }
        }

        return false;
    }

    public function getCryptoCode() {
        return "EOS";
    }

    public function getBlockInfoUrl($blockNum) {
        //curl -X GET 'https://api.eospark.com/api?module=block&action=get_block_detail&apikey=a9564ebc3289b7a14551baf8ad5ec60a&block_num=18272475'
        return "https://api.eospark.com/api?module=block&action=get_block_detail&apikey=a9564ebc3289b7a14551baf8ad5ec60a&block_num={$blockNum}";
    }

    public function deltaBlockTime() {
        return 0.5;
    }

    public function getInitBlockId() {
        return 43051836;
    }

}
