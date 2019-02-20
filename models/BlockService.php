<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\models;

use Yii;

/**
 * Description of BlockService
 *
 * @author 13986
 */
abstract class BlockService {

    public $code;
    public $curl;

    public function __construct($crypto_code = false) {
        $this->code = $this->getCryptoCode();
        $curl       = new \linslin\yii2\curl\Curl();
        $curl->setOption(CURLOPT_TIMEOUT, 3);
        $curl->setOption(CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/535.1 (KHTML, like Gecko) Chrome/14.0.835.163 Safari/535.1");
        $curl->setOption(CURLOPT_CONNECTTIMEOUT, 3);
        $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
       // $curl->setOption(CURLOPT_SSL_VERIFYHOST, false);
        $this->curl = $curl;
    }

    public function blockInfoKey($block_num) {
        $code = $this->getCryptoCode();
        return $code . "_block_info_id_" . $block_num;
    }

    public function blockLastKey() {
        $code = $this->getCryptoCode();
        return $code . "_block_last_info";
    }

    public function get($url) {
        $info = $this->curl->get($url);
        return $info;
    }

    public function getCache($key) {
        $cache = Yii::$app->redisCache;
        return $cache->get($key);
    }

    public function setCache($key, $value, $duration = null, $dependency = null) {
        $cache = Yii::$app->redisCache;
        return $cache->set($key, $value, $duration, $dependency);
    }

    public abstract function getCryptoCode();

    public abstract function formatBlockInfo($blockNum, $info);

    public abstract function getBlockInfoUrl($blockNum);

    public abstract function deltaBlockTime();

    public abstract function getInitBlockId();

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
            $urls = $this->getBlockInfoUrl($blockNum); // "https://block.gxb.io/api/block/{$blockNum}";
            if (is_array($urls)) {
                foreach ($urls as $url) {
                    $info = $this->curl->get($url);
                    if ($info) {
                        $info = $this->formatBlockInfo($blockNum, $info);
                        if ($info) {
                            $this->setCache($idkey, $info, 60);
                            break;
                        }
                    }
                }
            } else {
                $info = $this->curl->get($urls);
                if ($info) {
                    $info = $this->formatBlockInfo($blockNum, $info);
                    if ($info) {
                        $this->setCache($idkey, $info, 60);
                    }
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
            $lastid = $this->getInitBlockId();
        } else {
            $lastid = $lastinfo['blockId'];
        }
        while (true) {
            $nextid = $lastid + 1;
            $info   = $this->getBlockInfo($nextid);
            if ($info) {
                $deltatime = $this->deltaBlockTime();
                if (time() - $info['blockTime'] > 2 * $deltatime) {
                    $lastid = $nextid + intval((time() - $info['blockTime']) / $deltatime);
                    $this->setCache($idkey, $info);
                    continue;
                }
                $lastid = $nextid;
            }
            if ($lastid != $nextid) {
                $info = $this->getBlockInfo($lastid);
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
    public function getFreshBlockId($fresh = false) {
        $idkey     = $this->blockLastKey();
        $lastinfo  = $this->getCache($idkey);
        $deltatime = $this->deltaBlockTime();
        if (!$fresh || $lastinfo && time() - $lastinfo['blockTime'] < 0.5 * $deltatime) {
            return $lastinfo['blockId'];
        }
        return $this->setFreshBlockId();
    }

}
