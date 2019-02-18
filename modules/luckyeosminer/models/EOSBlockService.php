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
        $info = json_decode($info, true);
        if ($info && isset($info['id']) && strlen($info['id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
            $time = $this->get_data_format($info['timestamp']); //$info['block_num']
            return ['blockId' => $blockNum, 'blockHash' => $info['id'], 'blockTime' => $time];
        }
        return false;
    }

    public function getCryptoCode() {
        return "EOS";
    }

    public function getServiceUrls() {
        $urls = [
            "http://mainnet.meet.one/v1/chain",
            "https://mainnet.eoscannon.io/v1/chain",
        ];
        return $urls;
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

    /**
     * 获取指定区块信息
     * @param type $blockNum
     * @return boolean
     */
    public function getBlockInfo($blockNum) {
        if (!is_int($blockNum) || $blockNum < 1) {
            return FALSE;
        }
        $idkey = $this->blockInfoKey($blockNum);
        $info  = $this->getCache($idkey);
        if (!$info) {
            $urls   = $this->getServiceUrls(); // "https://block.gxb.io/api/block/{$blockNum}";
            $params = [
                'block_num_or_id' => $blockNum,
            ];
            foreach ($urls as $url) {
                $info = $this->curl->setRawPostData(json_encode($params))
                        ->post($url . "/get_block");
                if ($info) {
                    $info = $this->formatBlockInfo($blockNum, $info);
                    if ($info) {
                        $this->setCache($idkey, $info, 60);
                        break;
                    }
                }
            }
        }
        return $info;
    }

    public function getNewBlockInfo() {
        $urls = $this->getServiceUrls();

        foreach ($urls as $url) {
            $info = $this->curl->get($url . "/get_info");
            if ($info) {
                $info = json_decode($info, true);
                if ($info && $info['head_block_time'] && strlen($info['head_block_id']) > 10) {
                    $time = $this->get_data_format($info['head_block_time']); //$info['block_num']
                    return ['blockId' => $info['head_block_num'], 'blockHash' => $info['head_block_id'], 'blockTime' => $time];
                }
            }
        }
        return false;
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public function setFreshBlockId() {
        $idkey    = $this->blockLastKey();
        $lastinfo = $this->getNewBlockInfo();
        if ($lastinfo) {
            $this->setCache($idkey, $lastinfo, 1);
            return $lastinfo['blockId'];
        }
        return FALSE;
    }

    function get_data_format($timestamp) {
        list($usec, $sec) = explode(".", $timestamp);
        $date = strtotime($usec) + 8 * 60 * 60;
        return $date . "." . $sec;
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public function getFreshBlockId($fresh = false) {
        $idkey     = $this->blockLastKey();
        $lastinfo  = $this->getCache($idkey);
        $deltatime = $this->deltaBlockTime();
        if (!$fresh && $lastinfo && microtime(true) - $lastinfo['blockTime'] < 0.5) {
            return $lastinfo['blockId'];
        }
        return $this->setFreshBlockId();
    }

    public function getBalance($account) {
        $urls   = $this->getServiceUrls(); // "https://block.gxb.io/api/block/{$blockNum}";
        $params = [
            'account_name' => $account,
        ];
        foreach ($urls as $url) {
            $info = $this->curl->setRawPostData(json_encode($params))
                    ->post($url . "/get_account");
            if ($info) {
                $info    = json_decode($info, true);
                $balance = floatval($info['core_liquid_balance']);
                return $balance;
            }
        }
    }

}
