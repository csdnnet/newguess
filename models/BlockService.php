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
class BlockService {

    protected $code;
    protected $curl;

    public function __construct($crypto_code) {
        $this->code = $crypto_code;
        $curl       = new \linslin\yii2\curl\Curl();
        $curl->setOption(CURLOPT_TIMEOUT, 3);
        $curl->setOption(CURLOPT_CONNECTTIMEOUT, 3);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        $this->curl = $curl;
    }

    public function blockInfoKey($block_num) {
        return $this->code . "_block_info_id_" . $block_num;
    }

    public function blockLastKey() {
        return $this->code . "_block_last_info";
    }

    public function get($url) {
        $info = $this->curl->get($url);
        return $info;
    }

    public function getCache($key) {
        $cache = Yii::$app->redisCache;
        return $cache->get($key);
    }

    public function setCache($key, $value, $duration = null, $dependency = nul) {
        $cache = Yii::$app->redisCache;
        return $cache->set($key, $value, $duration, $dependency);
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
            $url  = "https://block.gxb.io/api/block/{$blockNum}";
            $info = $this->curl->get($url);
            if ($info) {
                $info = json_decode($info, true);
                if ($info && isset($info['block_id']) && strlen($info['block_id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
                    $time = strtotime($info['timestamp']) + 8 * 60 * 60;
                    $info = ['blockId' => $blockNum, 'blockHash' => $info['block_id'], 'blockTime' => $time];
                    $this->setCache($idkey, $info, 60);
                } else {
                    $info = false;
                }
            }
        }

        return $info;
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public function setFreshBlockId() {
        $idkey    = $this->blockLastKey();
        $lastinfo = $this->getCache($idkey);
        if (!$lastinfo) {
            $lastid = 17270400;
        } else {
            $lastid = $lastinfo['blockId'];
        }
        while (true) {
            $nextid = $lastid + 1;
            $info   = self::getBlockInfo($nextid);
            if ($info) {
                if (time() - $info['blockTime'] > 6) {
                    $lastid = $nextid + intval((time() - $info['blockTime']) / 3);
                    continue;
                }
                $lastid = $nextid;
            }
            if ($lastid != $nextid) {
                $info = self::getBlockInfo($lastid);
                if (!$info) {
                    $lastid = $lastid - 2;
                    continue;
                }

                $this->setCache($idkey, $info);
                break;
            }
        }
        return $lastinfo['blockId'];
    }

    /**
     * 获取最新Block ID
     * @return type
     */
    public static function getFreshBlockId($fresh = false) {
        $idkey    = $this->blockLastKey();
        $lastinfo = $this->getCache($idkey);
        if (!$fresh || $lastinfo && time() - $lastinfo['blockTime'] < 2) {
            return $lastinfo['blockId'];
        }
        return self::setFreshBlockId();
    }

}
