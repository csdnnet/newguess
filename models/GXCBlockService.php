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
        return ["rpc" => "https://node17.gxb.io/rpc", "rpc" => "https://node16.gxb.io/rpc", "rpc" => "https://node15.gxb.io/rpc"];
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
                if ($info && isset($info['result']) && isset($info['result']['head_block_number'])) {
                    return $info['result']['head_block_number'];
                }
            }
        }
        return 18161960;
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
                    $info = $curl->post($url);
                    $info = json_decode($info,true);
                    if ($info && isset($info['result'])) {
                        $info = $this->formatBlockInfo($blockNum, $info['result']);
                        if ($info) {
                            $this->setCache($idkey, $info, 60);
                            break;
                        }
                    }
                    continue;
                } elseif ($method == 'get') {
                    $info = $this->curl->get($url . "/" . $blockNum);
                    if ($info) {
                        $info = $this->formatBlockInfo($blockNum, $info);
                        if ($info) {
                            $this->setCache($idkey, $info, 60);
                            break;
                        }
                    }
                    continue;
                }
            }
        }
        return $info;
    }

}
