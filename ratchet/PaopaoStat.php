<?php

use app\controllers\PaopaoController;

class PaopaoStat {

    const PAOPAO_STAT_SAVEDB_INTERVAL = 60;

    public function __construct(&$g_paopaoWeb) {
        $this->m_paopaoWeb = &$g_paopaoWeb;
        $tNow = $this->roundTime(time());
        $this->m_last_save_db_time = $tNow;

        $this->m_statistics = array();
        $this->updateServerStat();
    }

    public function roundTime($t) {
        return $t - ($t % self::PAOPAO_STAT_SAVEDB_INTERVAL);
    }

    public function updateServerStat() {
        $server_stat = $this->m_paopaoWeb->getServerStat();
        $this->addStatics($server_stat);
    }

    function getVariableUseage() {
        $arr_var_size = array();
        foreach ($this->m_paopaoWeb as $key => $value) {
            $var_type = gettype($value);
            if ($var_type == "string") {
                continue;
            }
            if (in_array($key, array("m_paopaoStat"))) {
                continue;
            }
            $arr_var_size[$key] = strlen(serialize($value));
        }
        //print_r($this->m_paopaoWeb->user_info_map);
        $this->addStatics(array("var_memory_size" => $arr_var_size));
    }

    public function addStatics($statics_info, $sub_key = "") {
        if (is_string($statics_info)) {
            $statics_info = array($statics_info => 1);
        }
        if ($sub_key != "") {
            if (!isset($this->m_statistics[$sub_key])) {
                $this->m_statistics[$sub_key] = array();
            }
            $statistics = &$this->m_statistics[$sub_key];
        } else {
            $statistics = &$this->m_statistics;
        }
        foreach ($statics_info as $key => $value) {
            if (!isset($statistics[$key])) {
                $statistics[$key] = 0;
            }
            if (in_array($key, array("var_memory_size"))) {
                $statistics[$key] = $value;
                continue;
            }
            if (in_array($key, array("connect_count", "user_count", "memory_use", "gold_threshod", "new_user_count"))) {
                if ($statistics[$key] < $value) {
                    $statistics[$key] = $value;
                }
                continue;
            }
            $statistics[$key] += $value;
        }
    }

    public function checkSaveDb() {
        $tNow = time();
        if ($tNow - $this->m_last_save_db_time < self::PAOPAO_STAT_SAVEDB_INTERVAL) {
            return;
        }
        //$this->getVariableUseage();
        $tSaveTime = $this->roundTime($tNow);
        $this->m_last_save_db_time = $tSaveTime;

        $global_ip = $this->m_paopaoWeb->getGlobalIp();
        //dump_vars($this->m_statistics);

        PaopaoController::saveServerStat($global_ip, $tSaveTime, $this->m_statistics);

        $this->m_statistics = array();
        $this->updateServerStat();
    }

    public function addProcessTime($start, $type = "req") {
        $micro_use = (microtime(TRUE) - $start) * 1000;
        //$time_span = array(0,10,30,50,100);
        //echo "process $type\t\t$micro_use".PHP_EOL;

        $this->addStatics(array("${type}_time" => $micro_use, "${type}_num" => 1), "process_time");
    }

}
