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

    protected $code = "GXC";

    public function formatBlockInfo($blockNum, $info) {
        $info = json_decode($info, true);
        if ($info && isset($info['block_id']) && strlen($info['block_id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
            $time = strtotime($info['timestamp']) + 8 * 60 * 60;
            return ['blockId' => $blockNum, 'blockHash' => $info['block_id'], 'blockTime' => $time];
        }
        return false;
    }

    public function getBlockInfoUrl($blockNum) {
        return "https://block.gxb.io/api/block/{$blockNum}";
    }

    /**
     * 获取指定区块信息
     * @param type $blockNum
     * @return boolean
     */
    public static function getBlockInfo($blockNum) {
        $cache = Yii::$app->redisCache;
        if (!is_int($blockNum) || $blockNum < 1) {
            return FALSE;
        }
        $idkey = "gxc_block_info_id_" . $blockNum;
        $info  = $cache->get($idkey);
        if (!$info) {
            $curl = new \linslin\yii2\curl\Curl();
            $curl->setOption(CURLOPT_TIMEOUT, 3);
            $curl->setOption(CURLOPT_CONNECTTIMEOUT, 3);
            $curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
            $url  = "https://block.gxb.io/api/block/{$blockNum}";
            $info = $curl->get($url);
            if ($info) {
                $info = json_decode($info, true);
                if ($info && isset($info['block_id']) && strlen($info['block_id']) > 10 && isset($info['timestamp']) && $info['timestamp']) {
                    $time = strtotime($info['timestamp']) + 8 * 60 * 60;
                    $info = ['blockId' => $blockNum, 'blockHash' => $info['block_id'], 'blockTime' => $time];
                    $cache->set($idkey, $info, 60);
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
    public static function setFreshBlockId() {
        $cache    = Yii::$app->redisCache;
        $idkey    = self::GXC_BLOCK_LAST_INFO_KEY;
        $lastinfo = $cache->get($idkey);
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

                $cache->set($idkey, $info);
                break;
            }
        }
        return $lastinfo['blockId'];
    }

    const GXC_BLOCK_LAST_INFO_KEY = "gxc_block_last_info";

    /**
     * 获取最新Block ID
     * @return type
     */
    public static function getFreshBlockId($fresh = false) {
        $cache    = Yii::$app->redisCache;
        $idkey    = self::GXC_BLOCK_LAST_INFO_KEY;
        $lastinfo = $cache->get($idkey);
        if (!$fresh || $lastinfo && time() - $lastinfo['blockTime'] < 2) {
            return $lastinfo['blockId'];
        }
        return self::setFreshBlockId();
    }

}
