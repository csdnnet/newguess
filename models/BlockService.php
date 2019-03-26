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

    public function __construct() {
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
        return $code . "_block_last_info1";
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
    public abstract function getBlockInfo($blockNum);

    /**
     * 获取最新Block ID
     * @return type
     */
    public function setFreshBlockId() {
        $idkey     = $this->blockLastKey();
        $lastinfo  = $this->getCache($idkey);
        $lastid    = $this->getInitBlockId();
        $deltatime = $this->deltaBlockTime();
        if (!$lastinfo || time() - $lastinfo['blockTime'] > 0.8 * $deltatime) {
            while (true) {
                $info = $this->getBlockInfo($lastid);
                if ($info) {
                    $deltatime = $this->deltaBlockTime();
                    if (time() - $info['blockTime'] > $deltatime) {
                        $lastid++;
                        $this->setCache($idkey, $info);
                        continue;
                    }
                }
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
        if (($lastinfo && !$fresh) || ($lastinfo && time() - $lastinfo['blockTime'] < 0.8 * $deltatime)) {
            return $lastinfo['blockId'];
        }
        return $this->setFreshBlockId();
    }

}
