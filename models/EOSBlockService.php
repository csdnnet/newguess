<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\models;

use Yii;

/**
 * Description of GXCBlockService
 *
 * @author 13986
 */
class EOSBlockService extends \app\models\BlockService {

    public $code = "EOS";

    public function __construct() {
        parent::__construct();
        $this->curl->setOption(CURLOPT_TIMEOUT, 1);
        $this->curl->setOption(CURLOPT_CONNECTTIMEOUT, 1);
    }

    public function formatBlockInfo($blockNum, $info) {
        $info = is_array($info) ? $info : json_decode($info, true);
        if ($info && isset($info['id']) && strlen($info['id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
            $time = $this->get_date_format($info['timestamp']); //$info['block_num']
            return ['blockId' => $blockNum, 'blockHash' => $info['id'], 'blockTime' => $time];
        }
        return false;
    }

    public function getCryptoCode() {
        return "EOS";
    }

    public function getServiceUrls() {
        $urls = [
            "https://www.eosbeijing.one",
            "https://nodes.get-scatter.com",
            "http://mainnet.meet.one",
            "https://mainnet.eoscannon.io",
            "https://mainnet.eoscannon.io",
            "https://gamesky.eos.blockgo.vip",
            "https://eos.greymass.com",
            "https://api.eossweden.se",
            "https://proxy.eosnode.tools",
        ];
        return $urls;
    }

    public function getBlockInfoUrl($blockNum) {
        $apikey = \Yii::$app->params['eospark_api_key'];
        return "https://api.eospark.com/api?module=block&action=get_block_detail&apikey={$apikey}&block_num={$blockNum}";
    }

    public function deltaBlockTime() {
        return 1;
    }

    public function getInitBlockId() {
        $info = $this->getLatestBlock();
        if ($info && isset($info['blockId'])) {
            return $info['blockId'];
        }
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
            $url = $this->getBlockInfoUrl($blockNum);
            for ($i = 0; $i < 5; $i++) {
                $info_base = $this->curl->get($url);
                if ($info_base) {
                    $info = json_decode($info_base, true);
                    if ($info && $info['errno'] == 0 && !isset($info['data']['code'])) {
                        $data       = $info['data'];
                        $block_info = $this->formatBlockInfo($blockNum, $data);
                        $this->setCache($idkey, $block_info, 60);
                        return $block_info;
                    }
                }
                usleep(100000);
            }
            $urls   = $this->getServiceUrls(); // "https://block.gxb.io/api/block/{$blockNum}";
            shuffle($urls);
            $params = [
                'block_num_or_id' => $blockNum,
            ];
            for ($i = 0; $i < 2; $i++) {
                foreach ($urls as $url) {
                    $info = $this->curl->setRawPostData(json_encode($params))
                            ->post($url . "/v1/chain/get_block");
                    if ($info) {
                        $info = $this->formatBlockInfo($blockNum, $info);
                        if ($info) {
                            $this->setCache($idkey, $info, 60);
                            return $info;
                        }
                    }
                }
            }
        }
        return $info;
    }

    /**
     * 超级节点获取最新区块信息
     * @return boolean
     */
    public function getNewBlockInfoFromSuperPeer() {
        $urls = $this->getServiceUrls();
        foreach ($urls as $url) {
            $info_base = $this->curl->get($url . "/v1/chain/get_info");
            if ($info_base) {
                $info = json_decode($info_base, true);
                if ($info && isset($info['head_block_time']) && $info['head_block_time'] && strlen($info['head_block_id']) > 10) {
                    $time = $this->get_date_format($info['head_block_time']); //$info['block_num']
                    if (microtime(TRUE) - $time < $this->deltaBlockTime()) {
                        return $info; //['blockId' => $info['head_block_num'], 'blockHash' => $info['head_block_id'], 'blockTime' => $time];
                    }
                }
            }
        }
        return false;
    }

    /**
     * 获取最新区块信息
     * @return type
     */
    public function getLatestBlockInfo() {
        $key  = __METHOD__ . "_get_info";
        $data = $this->getCache($key);
        if ($data || (microtime(TRUE) - $data['cache_time'] > 0.4)) {
            $data      = FALSE;
            $apikey    = \Yii::$app->params['eospark_api_key'];
            $url       = "https://api.eospark.com/v1/chain/get_info?apikey={$apikey}";
            $info_base = $this->curl->get($url);
            if ($info_base) {
                $info = json_decode($info_base, true);
                if ($info && isset($info['head_block_time']) && $info['head_block_time'] && strlen($info['head_block_id']) > 10) {
                    $time = $this->get_date_format($info['head_block_time']); //$info['block_num']
                    if (microtime(TRUE) - $time < $this->deltaBlockTime()) {
                        $data = $info;
                    }
                }
            }
            $data = $data ? $data : $this->getNewBlockInfoFromSuperPeer();
            if ($data) {
                $data['cache_time'] = microtime(TRUE);
                $this->setCache($key, $data, 3);
            }
        }
        return $data;
    }

    /**
     * 获取最新区块信息，优先从EOSPARK获取，其次从超级节点获取  3bab306696b697fbedc6ae87d0235ec9
     * @return type
     */
    public function getLatestBlock() {
        $data = $this->getLatestBlockInfo();
        $time = $this->get_date_format($data['head_block_time']); //$info['block_num']
        return ['blockId' => $data['head_block_num'], 'blockHash' => $data['head_block_id'], 'blockTime' => $time];
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public function setFreshBlockId() {
        $idkey    = $this->blockLastKey();
        $lastinfo = $this->getLatestBlock();
        if ($lastinfo) {
            $lastinfo['cache_time'] = microtime(TRUE);
            $this->setCache($idkey, $lastinfo, 60);
            return $lastinfo['blockId'];
        }
        return FALSE;
    }

    function get_date_format($timestamp) {
        list($usec, $sec) = explode(".", $timestamp);
        $date = strtotime($usec) + 8 * 60 * 60;
        return $date . "." . $sec;
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public function getFreshBlockIdFrond() {
        $idkey    = $this->blockLastKey();
        $lastinfo = $this->getCache($idkey);
        if ($lastinfo) {
            return $lastinfo['blockId'];
        }
        return $this->setFreshBlockId();
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public function getFreshBlockId($fresh = false) {
        $idkey    = $this->blockLastKey();
        $lastinfo = $this->getCache($idkey);
        if ($lastinfo) {
            $deltatime  = $this->deltaBlockTime();
            $cache_time = $lastinfo['cache_time'];
            $delta      = microtime(true) - $cache_time;
            if (!$fresh && $lastinfo && $delta < 0.5) {
                return $lastinfo['blockId'];
            }
        }
        return $this->setFreshBlockId();
    }

    public function getBalance($account) {
        $urls   = $this->getServiceUrls();
        $params = [
            'account_name' => $account,
        ];
        foreach ($urls as $url) {
            $info = $this->curl->setRawPostData(json_encode($params))
                    ->post($url . "/v1/chain/get_account");
            if ($info) {
                $info    = json_decode($info, true);
                $balance = floatval($info['core_liquid_balance']);
                return $balance;
            }
        }
    }

}
