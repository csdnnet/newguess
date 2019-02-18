<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\mineraward\models;

use Yii;

/**
 * Description of GXCBlockService
 *
 * @author 13986
 */
class GXCBlockService extends \app\models\BlockService {

    public $code = "GXC";

    public function formatBlockInfo($blockNum, $info) {
        $info = json_decode($info, true);
        if ($info && isset($info['block_id']) && strlen($info['block_id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
            $time = strtotime($info['timestamp']) + 8 * 60 * 60;
            return ['blockId' => $blockNum, 'blockHash' => $info['block_id'], 'blockTime' => $time];
        }
        return false;
    }

    public function getCryptoCode() {
        return "GXC";
    }

    public function getBlockInfoUrl($blockNum) {
        return "https://block.gxb.io/api/block/{$blockNum}";
    }

    public function deltaBlockTime() {
        return 3;
    }

    public function getInitBlockId() {
        return 17270400;
    }

}
