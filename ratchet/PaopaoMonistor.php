<?php

use app\controllers\PaopaoController;

class PaopaoMonistor {

    public function __construct() {
         $this->m_monistors_config = array(
          1 => array("HP"=>20,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>90, "KillRewardHigh"=>116, "DoubleKillRatio"=>3),
          2 => array("HP"=>50,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>90, "KillRewardHigh"=>116, "DoubleKillRatio"=>3),
          3 => array("HP"=>200,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>80, "KillRewardHigh"=>110, "DoubleKillRatio"=>2),
          4 => array("HP"=>500,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>80, "KillRewardHigh"=>110, "DoubleKillRatio"=>2),
          5 => array("HP"=>2000,	"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>80, "KillRewardHigh"=>116, "DoubleKillRatio"=>1),
          6 => array("HP"=>5000,"HitRewardLow"=>60,	"HitRewardHigh"=>120,	"KillRewardLow"=>80, "KillRewardHigh"=>116, "DoubleKillRatio"=>1),
          );
          $this->m_monistors_ratio = array(
          array(	"low_limit"=>0,		"ratios"=>array(["type"=>1, "ratio"=>50],	["type"=>2, "ratio"=>30],	["type"=>3, "ratio"=>10],	["type"=>4, "ratio"=>5],	["type"=>5, "ratio"=>4],	["type"=>6, "ratio"=>1])	),
          array(	"low_limit"=>1000,		"ratios"=>array(["type"=>1, "ratio"=>40],	["type"=>2, "ratio"=>28],	["type"=>3, "ratio"=>14],	["type"=>4, "ratio"=>8],	["type"=>5, "ratio"=>6],	["type"=>6, "ratio"=>4])	),
          array(	"low_limit"=>10000	,	"ratios"=>array(["type"=>1, "ratio"=>30],	["type"=>2, "ratio"=>24],	["type"=>3, "ratio"=>20],	["type"=>4, "ratio"=>12],	["type"=>5, "ratio"=>8],	["type"=>6, "ratio"=>6])	),
          array(	"low_limit"=>20000	,	"ratios"=>array(["type"=>1, "ratio"=>20],	["type"=>2, "ratio"=>18],	["type"=>3, "ratio"=>26],	["type"=>4, "ratio"=>16],	["type"=>5, "ratio"=>12],	["type"=>6, "ratio"=>8])	),
          array(	"low_limit"=>30000	,	"ratios"=>array(["type"=>1, "ratio"=>10],	["type"=>2, "ratio"=>12],	["type"=>3, "ratio"=>30],	["type"=>4, "ratio"=>20],	["type"=>5, "ratio"=>18],	["type"=>6, "ratio"=>10])	),
          array(	"low_limit"=>40000,	"ratios"=>array(["type"=>1, "ratio"=>0],	["type"=>2, "ratio"=>6],	["type"=>3, "ratio"=>38],	["type"=>4, "ratio"=>24],	["type"=>5, "ratio"=>20],	["type"=>6, "ratio"=>12])	),
          array(	"low_limit"=>50000,	"ratios"=>array(["type"=>1, "ratio"=>0],	["type"=>2, "ratio"=>0],	["type"=>3, "ratio"=>38],	["type"=>4, "ratio"=>26],	["type"=>5, "ratio"=>22],	["type"=>6, "ratio"=>14])	),
          ); 
        $this->m_cannon_config = array(
            1 => array("NeedGold" => 10),
            2 => array("NeedGold" => 100),
            3 => array("NeedGold" => 1000),
			4 => array("NeedScore" => 10,"NeedGold" => 0),
        );
        $this->m_white_list = array();
        $ret = $this->getMonistorConfigFromDb();
        if ($ret != 0) {
            echo "获取配置失败，请检查db" . PHP_EOL;
            exit;
        }
    }

    public function checkNeedUpdateConfigFromDb() {
        if (time() - $this->m_last_update_config_db_time < 60) {
            //if (time() - $this->m_last_update_config_db_time < 5){
            return false;
        }
        $this->getMonistorConfigFromDb();
    }

    public function getWhiteListFromDb() {
        $ret = PaopaoController::getPaopaoConfig(Paopaoconfig::CONFIG_TYPE_WHITELIST_CONFIG, 1);
        if ($ret["iRet"] != 0 || !isset($ret["records"][0])) {
            return $ret["iRet"];
        }
        $record = $ret["records"][0];
        //echo date("Y-m-d H:i:s")." getWhiteListFromDb:".$record["config"].PHP_EOL;
        $config = json_decode($record["config"], true);
        $this->m_white_list = $config;
        //echo json_encode($this->m_white_list).PHP_EOL;
    }

    public function getMonistorConfigFromDb() {
        $ret = PaopaoController::getPaopaoConfig(Paopaoconfig::CONFIG_TYPE_MONISTORS_CONFIG);
        if ($ret["iRet"] != 0 || !isset($ret["records"][0])) {
            return $ret["iRet"];
        }
        $record = $ret["records"][0];
        $config = json_decode($record["config"], true);
        if (!$config || !isset($config["monistors_config"]) || !isset($config["monistors_ratio"])) {
            return -1;
        }
        //echo date("Y-m-d H:i:s")."  获取怪物配置：".$record["config"].PHP_EOL;
        $this->m_monistors_config = $config["monistors_config"];
        $this->m_monistors_ratio = $config["monistors_ratio"];
        //echo json_encode($this->m_monistors_config).PHP_EOL;
        //echo json_encode($this->m_monistors_ratio).PHP_EOL;
        $this->getWhiteListFromDb();
        $this->m_last_update_config_db_time = time();
        return 0;
    }

    public function getWhiteInfo($user_id) {
        if (isset($this->m_white_list[$user_id])) {
            return $this->m_white_list[$user_id];
        }
        return null;
    }

    public function getMonistorTypes() {
        $arrTypes = array();
        foreach ($this->m_monistors_config as $type => $config) {
            $arrTypes[] = $type;
        }
        return $arrTypes;
    }

    function getUniqueId($index = 0) {
        return time() . "_" . rand() . "_" . $index;
    }

    public function NewMonistor($user_monistor_gen_factor, $force_not_bigprize = false) {
        if ($user_monistor_gen_factor < 0) {
            $user_monistor_gen_factor = 0;
        }
        $monistor_rato_index = -1;
        for ($i = count($this->m_monistors_ratio) - 1; $i >= 0; $i--) {
            if ($user_monistor_gen_factor >= $this->m_monistors_ratio[$i]["low_limit"]) {
                $ratios = &$this->m_monistors_ratio[$i]["ratios"];
                $monistor_rato_index = $i;
                break;
            }
        }
        $pos = rand(0, 99);
        $ratio_num = count($ratios);
        for ($i = 0; $i < $ratio_num; $i++) {
            if ($pos < $ratios[$i]["ratio"]) {
                $monistor_type = $ratios[$i]["type"];
                break;
            }
            $pos -= $ratios[$i]["ratio"];
        }
        if (!isset($monistor_type)) {
            $monistor_type = $ratios[$ratio_num - 1]["type"];
        }
        $id = $this->getUniqueId($i + 1);


        $monistor_config = $this->getMonistorConfig($monistor_type);
        if ($force_not_bigprize) {
            $isBigPrize = false;
        } else {
            $isBigPrize = $this->isBigPrize($monistor_type);
        }

        //$lowHighSpan = $monistor_config["KillRewardHigh"] - $monistor_config["KillRewardLow"];
        $lowHighSpan = $this->m_monistors_config[$monistor_rato_index]["KillRewardHigh"] - $monistor_config["KillRewardLow"];
        //echo "$lowHighSpan $monistor_rato_index ".$this->m_monistors_ratio[$monistor_rato_index]["KillRewardHigh"] . "  ".$monistor_config["KillRewardLow"].PHP_EOL;
        if ($lowHighSpan <= 0) {
            $returnGoldRatioNormal = $monistor_config["KillRewardLow"];
        } else {
            $returnGoldRatioNormal = $monistor_config["KillRewardLow"] + (rand() % ($lowHighSpan));
        }

        if ($isBigPrize) {
            $returnGoldRatio = $this->bigPrizeRatio($monistor_type);
            //$this->addStatics("big_prize");
        } else {
            $returnGoldRatio = $returnGoldRatioNormal;
        }

        $monistor_gold = intval($returnGoldRatio * $monistor_config["HP"] / 100);
        $monistor_gold_normal = intval($returnGoldRatioNormal * $monistor_config["HP"] / 100);

        $monistor = array("type" => $monistor_type, "id" => $id, "total_gold" => $monistor_gold, "total_gold_normal" => $monistor_gold_normal, "big_prize" => $isBigPrize);
        //echo date("Y-m-d H:i:s")." isBigPrize=$isBigPrize monistor_type=$monistor_type returnGoldRatio=$returnGoldRatio total_gold=$monistor_gold".PHP_EOL;
        //echo date("Y-m-d H:i:s")." returnGoldRatio:$returnGoldRatio newmonistor: ".json_encode($monistor).PHP_EOL;
        return $monistor;
    }

    public function getMonistorConfig($monistor_type) {
        if (isset($this->m_monistors_config[$monistor_type])) {
            return $this->m_monistors_config[$monistor_type];
        }
        return null;
    }

    public function getCannonConfig($cannon_type) {
        if (isset($this->m_cannon_config[$cannon_type])) {
            return $this->m_cannon_config[$cannon_type];
        }
        return null;
    }

    public function getValueFromMonistorConfig(&$monistor_config, $config_name) {
        if (isset($monistor_config[$config_name])) {
            $val = intval($monistor_config[$config_name]);
            if ($val <= 0) {
                $val = 0;
            }
            return $val;
        }
        return 0;
    }

    public function isCriticalStrike($monistor_type) {
        if (!isset($this->m_monistors_config[$monistor_type])) {
            return 0;
        }
        $monistor_config = $this->m_monistors_config[$monistor_type];
        $DoubleKillRatio = $this->getValueFromMonistorConfig($monistor_config, "DoubleKillRatio");
        if (my_rand(1, 100) <= $DoubleKillRatio) {
            return 1;
        }
        return 0;
    }

    public function bigPrizeRatio($monistor_type) {
        if (!isset($this->m_monistors_config[$monistor_type])) {
            return 0;
        }
        $monistor_config = $this->m_monistors_config[$monistor_type];
        //print_r($monistor_config);
        $ratio_low = $this->getValueFromMonistorConfig($monistor_config, "BigprizeRewardLow");
        $ratio_high = $this->getValueFromMonistorConfig($monistor_config, "BigprizeRewardHigh");
        if ($ratio_high == $ratio_low) {
            $ratio = $ratio_low;
        } else {
            $ratio = $ratio_low + my_rand(0, ($ratio_high - $ratio_low));
        }
        //echo " monistor_type=$monistor_type ratio_low=$ratio_low ratio_high= $ratio_high ratio = $ratio".PHP_EOL;
        return $ratio;
    }

    public function isBigPrize($monistor_type) {
        if (!isset($this->m_monistors_config[$monistor_type])) {
            return 0;
        }
        $ret = 0;
        $monistor_config = $this->m_monistors_config[$monistor_type];
        //print_r($monistor_config);
        $ratio = $this->getValueFromMonistorConfig($monistor_config, "BigprizeRatio");
        $r = rand(0, 999);

        if ($r < $ratio) {
            $ret = 1;
        }
        //echo " bigprize monistor_type=$monistor_type $ratio/1000 r=$r $ret".PHP_EOL;
        return $ret;
    }

    public function getBigprizeHitRatio($monistor_type) {
        if (!isset($this->m_monistors_config[$monistor_type])) {
            return 0;
        }
        $monistor_config = $this->m_monistors_config[$monistor_type];
        //print_r($monistor_config);
        $ratio_low = $this->getValueFromMonistorConfig($monistor_config, "BigprizeHitRewardLow");
        $ratio_high = $this->getValueFromMonistorConfig($monistor_config, "BigprizeHitRewardHigh");
        if ($ratio_high == $ratio_low) {
            $ratio = $ratio_low;
        } else {
            $ratio = $ratio_low + my_rand(0, ($ratio_high - $ratio_low));
        }
        //echo " monistor_type=$monistor_type ratio_low=$ratio_low ratio_high= $ratio_high ratio = $ratio".PHP_EOL;
        return $ratio;
    }

}

/*
require_once("InitYiiEnv.php");
require_once("PaopaoController.php");
require_once("PaopaoConfig.php");
$m = new PaopaoMonistor();
for ($i = 0; $i < 2; $i++){
	try{
	$m->NewMonistor(1000);
	}catch(\Exception $e){
		echo date("y-m-d H:i:s") . '	onError Message: ' . $e->getMessage() . "\t".$e->getFile().":".$e->getLine().PHP_EOL;
	}
}*/

