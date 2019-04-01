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
class GXCBlockService extends \app\models\BlockService {

    public $code = "GXC";

    public function formatBlockInfo($blockNum, $info) {
        if ($info && isset($info['block_id']) && strlen($info['block_id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
            $time = strtotime($info['timestamp']) + 8 * 60 * 60;
            return ['blockId' => $blockNum, 'blockHash' => $info['block_id'], 'blockTime' => $time];
        }
        return false;
    }

    public function getCryptoCode() {
        return "GXC";
    }

    public function getBlockInfoUrl($blockNum = '') {
        return [
            "rpc" => "https://node17.gxb.io/rpc",
            "rpc" => "https://node16.gxb.io/rpc",
            "rpc" => "https://node15.gxb.io/rpc",
            "rpc" => "https://node1.gxb.io/rpc",
            "rpc" => "https://node5.gxb.io/rpc",
            "rpc" => "https://node8.gxb.io/rpc",
            "rpc" => "https://node11.gxb.io/rpc"
        ];
    }

    public function deltaBlockTime() {
        return 3;
    }

    public function getInitBlockId() {
        $urls = $this->getBlockInfoUrl();
        foreach ($urls as $method => $url) {
            if ($method == 'rpc') {
                $curl = $this->curl;
                $curl->setOption(CURLOPT_HTTPHEADER, ["Content-Type: application/json-rpc"]);
                $curl->setOption(CURLOPT_RETURNTRANSFER, 1);
                $data = [
                    'jsonrpc' => '2.0',
                    'method'  => 'get_dynamic_global_properties',
                    'id'      => 1,
                ];
                $curl->setRequestBody(json_encode($data));
                $info = $curl->post($url);
                $info = json_decode($info, true);
                if ($info && isset($info['result']) && isset($info['result']['head_block_number'])) {
                    return $info['result']['head_block_number'];
                }
            }
        }
        return false;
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
            $urls = $this->getBlockInfoUrl();
            foreach ($urls as $method => $url) {
                if ($method == 'rpc') {
                    $curl = $this->curl;
                    $curl->setOption(CURLOPT_HTTPHEADER, ["Content-Type: application/json-rpc"]);
                    $data = [
                        'jsonrpc' => '2.0',
                        'method'  => 'get_block',
                        'id'      => 1,
                        'params'  => [$blockNum]
                    ];
                    $curl->setRequestBody(json_encode($data));
                    for ($i = 0; $i < 3; $i++) {//尝试3次
                        $info = $curl->post($url);
                        $info = json_decode($info, true);
                        if ($info && isset($info['result']) && isset($info['result']['block_id'])) {
                            $info = $this->formatBlockInfo($blockNum, $info['result']);
                            if ($info && isset($info['blockId'])) {
                                $this->setCache($idkey, $info, 60);
                                break;
                            }
                        }
                    }
                    if ($info && isset($info['blockId'])) {
                        break;
                    }
                } elseif ($method == 'get') {
                    $info = $this->curl->get($url . "/" . $blockNum);
                    if ($info) {
                        $info = $this->formatBlockInfo($blockNum, $info);
                        if ($info) {
                            $this->setCache($idkey, $info, 60);
                            break;
                        }
                    }
                }
            }
        }
        return $info;
    }

    /**
     * 获取最新区块信息，优先从EOSPARK获取，其次从超级节点获取  3bab306696b697fbedc6ae87d0235ec9
     * @return type
     */
    public function getLatestBlock() {
        for ($i = 0; $i < 10; $i++) {
            $id   = $this->getInitBlockId();
            $info = $this->getBlockInfo($id);
            if ($info) {
                return $info;
            }
            usleep(300000);
        }
        return false;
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

    /**
     * 根据account id获取账户相关信息
     * @param type $accountid
     * @return type
     */
    public function getAccountInfo($accountid) {
        $idkey = $this->blockInfoKey($accountid);
        $info  = $this->getCache($idkey);
        if (!$info) {
            $urls = $this->getBlockInfoUrl();
            foreach ($urls as $method => $url) {
                if ($method == 'rpc') {
                    $curl = $this->curl;
                    $curl->setOption(CURLOPT_HTTPHEADER, ["Content-Type: application/json-rpc"]);
                    $data = [
                        'jsonrpc' => '2.0',
                        'method'  => 'get_accounts',
                        'id'      => 1,
                        'params'  => [[$accountid], true]
                    ];
                    $curl->setRequestBody(json_encode($data));
                    for ($i = 0; $i < 3; $i++) {//尝试3次
                        $curlinfo = $curl->post($url);
                        $curlinfo = json_decode($curlinfo, true);
                        // print_r($info['result'][0]['name']);
                        //    print_r($info['result'][0][1]['account']['name']);
                        if ($curlinfo && isset($curlinfo['result']) && count($curlinfo['result']) > 0) {
                            $info = $curlinfo['result'][0];
                            if ($info && isset($info['name'])) {
                                $this->setCache($idkey, $info);
                                break;
                            }
                        }
                    }
                    if ($info && isset($info['name'])) {
                        break;
                    }
                }
            }
        }
        return $info;
    }

    /**
     * 根据account id获取账户相关信息
     * @param type $accountid
     * @return type
     */
    public function getExchange($account) {
        $idkey = $this->blockInfoKey($account);
        $info  = $this->getCache($idkey);
        if (!$info) {
            $urls = $this->getBlockInfoUrl();
            foreach ($urls as $method => $url) {
                if ($method == 'rpc') {
                    $curl = $this->curl;
                    $curl->setOption(CURLOPT_HTTPHEADER, ["Content-Type: application/json-rpc"]);
                    $data = [
                        'jsonrpc' => '2.0',
                        'method'  => 'get_account_history_by_operations',
                        'id'      => 1,
                        'params'  => [$account,[], 1, 10]
                    ];
                    var_dump($data);
                    $curl->setRequestBody(json_encode($data));
                    for ($i = 0; $i < 3; $i++) {//尝试3次
                        $curlinfo = $curl->post($url);
                        $curlinfo = json_decode($curlinfo, true);
                        
                         print_r($curlinfo);
                         exit;
                        //    print_r($info['result'][0][1]['account']['name']);
                        if ($curlinfo && isset($curlinfo['result']) && count($curlinfo['result']) > 0) {
                            $info = $curlinfo['result'][0];
                            if ($info && isset($info['name'])) {
                                $this->setCache($idkey, $info);
                                break;
                            }
                        }
                    }
                    if ($info && isset($info['name'])) {
                        break;
                    }
                }
            }
        }
        return $info;
    }

}
