<?php

use app\components\CRedis;

require_once("InitYiiEnv.php");
require_once("PaopaoController.php");
require_once("PaopaoConfig.php");

class PaopaoBroadcast {

    const BROADCAST_MULTIPLE_SERVER = false;
    const BROADCAST_TIMEOUT_TIME = 5;
    const BROADCAST_REPORT_INTERVAL = 60;
    const BROADCAST_ADJUST_INTERVAL = 60;
    const BROADCAST_UPDATE_BCP_INTERVAL = 10;
    //const BROADCAST_ADJUST_INTERVAL = 10;
    const BROADCAST_REDIS_KEY = "PPT_BC";
    const BROADCAST_TYPE_MAX_GOLD = 1;
    const BROADCAST_TYPE_MAX_KILLNUM = 2;
    const BROADCAST_TYPE_CRTICALSTRIKE = 3;
    const BROADCAST_MAX_GOLD_LOWLIMIT = 100;
    //const BROADCAST_MAX_GOLD_LOWLIMIT = 10;
    const BROADCAST_MAX_GOLD_DEFAULT = 1000;

    public function __construct($global_ip) {
        $this->broadcastHistory = array();
        $this->m_serverId = "$global_ip";
        $threshold_gold_info = $this->getGoldThresholdFromDb();
        if (!$threshold_gold_info) {
            $this->m_broadGoldThreshold = self::BROADCAST_MAX_GOLD_DEFAULT;
        } else {
            $this->m_broadGoldThreshold = intval($threshold_gold_info["config"]);
        }
        $this->m_adjustTime = time();
        echo date("Y-m-d H:i:s") . " init GoldThreshold " . $this->m_broadGoldThreshold . PHP_EOL;

        $broadcast_probability = $this->getBCProbabilityFromDb();
        if (!$threshold_gold_info) {
            $this->broadcast_probability = array("max_gold" => 100, "killnum" => 20, "critical_strike" => 5);
        } else {
            $this->broadcast_probability = json_decode($broadcast_probability["config"], true);
        }
        $this->m_updateBCProbabilityTime = time();

        echo date("Y-m-d H:i:s") . " init broadcast_probability " . $broadcast_probability["config"] . PHP_EOL;


        if (self::BROADCAST_MULTIPLE_SERVER) {
            $this->m_redis = new CRedis();
        }
    }

    public function getBroadcastHistorySize() {
        return count($this->broadcastHistory);
    }

    public function getGoldThresholdFromDb() {
        $ret = \app\controllers\PaopaoController::getPaopaoConfig(PaopaoConfig::CONFIG_TYPE_BROADCAST_GOLDTHRESHOLD);
        if ($ret["iRet"] != 0) {
            return false;
        }
        $record = $ret["records"][0];
        return $record;
    }

    public function getBCProbabilityFromDb() {
        $ret = \app\controllers\PaopaoController::getPaopaoConfig(PaopaoConfig::CONFIG_TYPE_BC_PROBABILITY, 1);
        if ($ret["iRet"] != 0) {
            return false;
        }
        $record = $ret["records"][0];
        return $record;
    }

    public function setNewGoldThreshold($broadGoldThreshold) {
        $tNow = time();
        $config = $broadGoldThreshold . "";
        $where = "(CAST(config AS signed) < $broadGoldThreshold or $tNow - UNIX_TIMESTAMP(utime)>" . self::BROADCAST_ADJUST_INTERVAL . ")";
        \app\controllers\PaopaoController::updateGoldThresholdConfig(PaopaoConfig::CONFIG_TYPE_BROADCAST_GOLDTHRESHOLD, $config, $where);
    }

    public function updateState() {
        $this->clearBroadcasts();
        $this->adjustBoradcast();
    }

    public function getGoldThreshold() {
        return $this->m_broadGoldThreshold;
    }

    public function updateBCProbability() {
        $tNow = time();
        if ($tNow - $this->m_updateBCProbabilityTime < self::BROADCAST_UPDATE_BCP_INTERVAL) {
            return;
        }
        $this->m_updateBCProbabilityTime = $tNow;
        $record = $this->getBCProbabilityFromDb();
        if (!$record) {
            return;
        }
        //echo "updateBCProbability" . PHP_EOL;

        $this->broadcast_probability = json_decode($record["config"], true);
        //print_r($this->broadcast_probability);
    }

    public function needBoradcast($broadcast_type) {
        $probability = 0;
        switch ($broadcast_type) {
            case self::BROADCAST_TYPE_MAX_GOLD:
                $probability = $this->broadcast_probability["max_gold"];
                break;
            case self::BROADCAST_TYPE_MAX_KILLNUM:
                $probability = $this->broadcast_probability["killnum"];
                break;
            case self::BROADCAST_TYPE_CRTICALSTRIKE:
                $probability = $this->broadcast_probability["critical_strike"];
                break;
        }
        $probability = intval($probability);
        $r = rand(0, 99);
        //echo "needBoradcast broadcast_type=$broadcast_type random=$r probability=$probability" . PHP_EOL;
        if ($r < $probability) {
            return true;
        }
        return false;
    }

    public function updateGoldThreshold() {
        $tNow = time();
        if ($tNow - $this->m_adjustTime < self::BROADCAST_ADJUST_INTERVAL) {
            return;
        }
        $this->m_adjustTime = $tNow;
        $record = $this->getGoldThresholdFromDb();
        //echo "getGoldThresholdFromDb" . PHP_EOL;
        //print_r($record);
        if (!$record) {
            return;
        }
        $gold_threshold = intval($record["config"]);
        $update_timestamp = strtotime($record["utime"]);

        $this->m_broadGoldThreshold = $gold_threshold;
        //echo date("Y-m-d H:i:s") . " updateGoldThreshold new gold threshold $gold_threshold" . PHP_EOL;
    }

    public function adjustBoradcast() {
        $tNow = time();
        if ($tNow - $this->m_adjustTime < self::BROADCAST_ADJUST_INTERVAL) {
            return;
        }
        $this->m_adjustTime = $tNow;
        $max_gold_gain = 0;
        foreach ($this->broadcastHistory as $broadcast_id => $broadcast) {
            $timestamp = self::getTimestampFromRedisKey($broadcast_id);
            if ($broadcast["broadcast_type"] != self::BROADCAST_TYPE_MAX_GOLD) {
                continue;
            }
            $data = $broadcast["data"];
            if ($data["returnGold"] > $max_gold_gain) {
                $max_gold_gain = $data["returnGold"];
            }
        }
        $bNeedUpdateDb = true;
        $cur_gold_threshold = $this->m_broadGoldThreshold;
        //echo "cur threshold ".$cur_gold_threshold.PHP_EOL;
        $new_gold_threshold = $this->m_broadGoldThreshold;
        if ($max_gold_gain < $cur_gold_threshold) {
            $new_gold_threshold = intval($new_gold_threshold * 60 / 100);
            if ($max_gold_gain > $new_gold_threshold) {
                $new_gold_threshold = $max_gold_gain;
            }
            if ($new_gold_threshold < self::BROADCAST_MAX_GOLD_LOWLIMIT) {
                $new_gold_threshold = self::BROADCAST_MAX_GOLD_LOWLIMIT;
            }

            if ($cur_gold_threshold == $new_gold_threshold) {
                $bNeedUpdateDb = false;
            }
        }
        if ($bNeedUpdateDb) {
            $this->setNewGoldThreshold($new_gold_threshold);
        }

        $record = $this->getGoldThresholdFromDb();
        //echo "getGoldThresholdFromDb" . PHP_EOL;
        //print_r($record);
        if (!$record) {
            return;
        }
        $gold_threshold = intval($record["config"]);
        $update_timestamp = strtotime($record["utime"]);
        if ($tNow - $update_timestamp > self::BROADCAST_ADJUST_INTERVAL) {
            return;
        }
        $this->m_broadGoldThreshold = $gold_threshold;
        //echo date("Y-m-d H:i:s") . " adjustBoradcast update db new threshold to " . $this->m_broadGoldThreshold . PHP_EOL;
    }

    public function addBroadcastBoard($user_id, $broadcast_type, $broadcast_msg, $data = array()) {
        $this->clearBroadcasts();
        $tNow = time();

        $broad_cast_id = self::BROADCAST_REDIS_KEY . "_" . $this->m_serverId . "_" . $this->createBroadcastId();
        $broad_cast = array("broadcast_user_id" => $user_id, "broadcast_type" => $broadcast_type, "broadcast_msg" => $broadcast_msg, "data" => $data);
        if (in_array($broadcast_type, array(self::BROADCAST_TYPE_MAX_GOLD, self::BROADCAST_TYPE_MAX_KILLNUM))) {
            $this->broadcastHistory[$broad_cast_id] = $broad_cast;
        }

        if (self::BROADCAST_MULTIPLE_SERVER) {
            if (in_array($broadcast_type, array(self::BROADCAST_TYPE_MAX_GOLD, self::BROADCAST_TYPE_MAX_KILLNUM))) {
                $str_json = json_encode($broad_cast, true);
                $this->m_redis->set($broad_cast_id, $str_json);
                $this->m_redis->expire($broad_cast_id, 5);
                //dump_vars($broad_cast_id,$str_json);
            }
            //echo "addBroadcastBoard $tNow $broad_cast_id, $str_json".PHP_EOL;
        }

        if ($broadcast_type == self::BROADCAST_TYPE_MAX_GOLD) {
            if ($data["returnGold"] > $this->m_broadGoldThreshold) {
                $this->m_broadGoldThreshold = $data["returnGold"];
                //echo date("Y-m-d H:i:s")." update local gold threshold to ".$this->m_broadGoldThreshold.PHP_EOL;
            }
        }

        \app\controllers\PaopaoController::savePaopaoBroadcast($user_id, $broadcast_type, $broadcast_msg, $data);
    }

    public function getBroadcastBoard() {
        if (!self::BROADCAST_MULTIPLE_SERVER) {
            return array();
        }
        $redis_keys = $this->m_redis->keys(self::BROADCAST_REDIS_KEY . "*");
        $arr_need_key = array();
        $prefix_len = strlen(self::BROADCAST_REDIS_KEY);
        //if (count($redis_keys) > 0)print_r($redis_keys);

        foreach ($redis_keys as $key) {
            if (isset($this->broadcastHistory[$key])) {
                continue;
            }
            $arr_need_key[] = $key;
        }
        if (count($arr_need_key) <= 0) {
            return array();
        }
        $broadcast_datas = Yii::$app->redis->executeCommand('mget', $arr_need_key);

        //dump_vars_json("getBroadcastBoard",$redis_keys, $arr_need_key, $this->broadcastHistory);
        $broadcasts = array();
        for ($i = 0; $i < count($broadcast_datas); $i++) {
            $value = $broadcast_datas[$i];
            if (!$value) {
                continue;
            }
            $broadcast_data = json_decode($value, true);
            $this->broadcastHistory[$arr_need_key[$i]] = $broadcast_data;
            $broadcasts[] = $broadcast_data;
        }

        //print_r($broadcasts);
        return $broadcasts;
    }

    public function clearBroadcasts() {
        //echo "clear broadcast history size:".count($this->broadcastHistory).PHP_EOL;

        $tNow = time();
        $arr_need_clear = array();
        foreach ($this->broadcastHistory as $broadcast_id => $broadcasts) {
            $timestamp = self::getTimestampFromRedisKey($broadcast_id);
            //echo date("Y-m-d H:i:s")." clearBroadcasts $broadcast_id $timestamp ".date("Y-m-d H:i:s",$timestamp).PHP_EOL;
            if ($tNow - $timestamp > self::BROADCAST_ADJUST_INTERVAL + 5) {
                $arr_need_clear[] = $broadcast_id;
                //echo "clearBroadcasts $broadcast_id   $timestamp".PHP_EOL;
            }
        }
        foreach ($arr_need_clear as $broadcast_id) {
            unset($this->broadcastHistory[$broadcast_id]);
            //echo "clear broadcast $broadcast_id history size:" . count($this->broadcastHistory) . PHP_EOL;
        }
    }

    static public function createBroadcastId() {
        $tNow = time();
        return $tNow . "_" . rand(10000, 99999);
    }

    static public function getTimestampFromRedisKey($redis_key) {
        $timestamp = intval(preg_replace('/.*_([0-9]+)_[0-9]+$/', "$1", $redis_key));
        return $timestamp;
    }

    public function bigprizeNeedBroadcast($monistor_type) {
        $prob = getValueFromConfig($this->broadcast_probability, "bigprize_m" . $monistor_type);
        $ratio = rand(1, 100);
        if ($ratio <= $prob) {
            return true;
        }
        return false;
    }

    public function getBigprizeLimitInfo() {
        $arrBigprizeLimits = array();
        foreach ($this->broadcast_probability as $key => $value) {
            if (preg_match('/bigprize_limit_/', $key)) {
                $gold = preg_replace('/bigprize_limit_/', '', $key);
                $gold = preg_replace('/w/', '0000', $gold);
                $gold = intval($gold);
                $arrBigprizeLimits[$gold] = intval($value);
            }
        }
        return $arrBigprizeLimits;
    }

    public function getBigprizeLimitType($returnGold) {
        $arrBigprizeLimits = $this->getBigprizeLimitInfo();
        foreach ($arrBigprizeLimits as $gold => $limit_seconds) {
            if ($returnGold >= intval($gold)) {
                return array("limit_type" => $gold, "limit_value" => $limit_seconds, "returnGold" => $returnGold);
            }
        }
        return 0;
    }
    
    public function getValueFromConfig($config_name) {
        if (isset($this->broadcast_probability[$config_name])) {
            $val = intval($this->broadcast_probability[$config_name]);
            if ($val <= 0) {
                $val = 0;
            }
            return $val;
        }
        return 0;
    }

}

/*
date_default_timezone_set("PRC");
$ret = \app\controllers\PaopaoController::updateGoldThresholdConfig(1, 400);
print_r($ret);

$PaopaoBroadcast = new PaopaoBroadcast("116.62.173.110");
$PaopaoBroadcast->addBroadcastBoard(2088902001748191, 1, "hello world",array("returnGold"=>20000));
$PaopaoBroadcast->addBroadcastBoard(2088902001748191, 1, "hello world",array("returnGold"=>19000));
while (true){
    $PaopaoBroadcast->updateState();
    sleep(5);
}*/
