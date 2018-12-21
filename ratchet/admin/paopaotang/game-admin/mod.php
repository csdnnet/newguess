<?php

require_once(__DIR__ . "/../lib/InitYiiEnv.php");
require_once(__DIR__ . "/../lib/adminCheckController.php");

date_default_timezone_set("PRC");

require_once(__DIR__ . "/../../../PaopaoConfig.php");
require_once(__DIR__ . "/../../../PaopaoController.php");
require_once(__DIR__ . "/../../../public_func.php");

use app\controllers\PaopaoController;
use app\models\TGameNotice;
use app\models\TGameStat;
use app\models\CGameGoldMsg;
use app\models\CAccount;
use app\models\GuessExchange;
use app\models\lottery\TComeDrawPrizeLog;
use app\models\lottery\CComeDataReport;
use app\models\lottery\TLotteryScrollBanner;
use app\models\lottery\TComeNotice;
use app\models\admin\RemoteCommand;
use app\models\lottery\CLotteryUtil;
use app\models\lottery\TComeExchange;
use \app\models\lottery\CComeDrawPrize;
use app\models\TReportpv;
use app\models\admin\TReportCache;
use app\models\choujiang\CDrawPrize2;

class PaopaotangConfigMod {

    function dsaReturnInfo($ret = 0, $msg = '', $data = array()) {
        return array("returnCode" => $ret, "returnMessage" => $msg, "data" => $data);
    }

    function run() {
        $raw_post_data = file_get_contents('php://input', 'r');
        //print_r($raw_post_data);
        $raw_post_data = json_decode($raw_post_data, true);
        $adminCheckController = new app\controllers\adminCheckController(1, 2);
        if (!$adminCheckController->checkValidUser()) {
            return;
        }

        $action = $raw_post_data["action"];

        $data = @$raw_post_data["data"];
        if (!isset($data))
            $data = array();

        $this->data = $data;
        $method = "action_$action";
        if (!method_exists($this, $method)) {
            $result = $this->dsaReturnInfo(-1, "不支持此接口");
        } else {
            $result = $this->$method();
        }
        echo json_encode($result);
    }

    function action_QueryConfig() {
        $params = $this->data;
        //print_r($params);
        $config_type = @intval($params["config_type"]);
        if (!isset($config_type)) {
            return array("iRet" => -1, "sMsg" => "缺少参数config_type");
        }
        if (!isset($params["version"])) {
            $version = -1;
        } else {
            $version = @intval($params["version"]);
        }

        $ret = PaopaoController::getPaopaoConfig($config_type, $version);
        $ret["current_version"] = PaopaoConfig::CONFIG_CURRENT_VERSION;
        return $ret;
    }

    function action_UpdateConfig() {
        //echo "action_UpdateConfig".PHP_EOL;
        $params = $this->data;
        $config_type = intval($params["config_type"]);
        $version = intval($params["version"]);
        $config = $params;
        $config_str = json_encode($config, true);
        $ret = PaopaoController::getPaopaoConfig($config_type, $version);
        if ($ret["iRet"] != 0) {
            return array("iRet" => $ret["iRet"], "sMsg" => $ret["sMsg"]);
        }
        if (!isset($ret["records"][0])) {
            return array("iRet" => -1, "sMsg" => "版本已不存在");
        }
        $ret = PaopaoController::updatePaopaoConfig($config_type, $version, $config_str);
        //print_r($ret);
        return $ret;
    }

    function action_AddConfig() {
        //echo "action_AddConfig".PHP_EOL;
        $params = $this->data;
        //print_r($params);
        $config_type = intval($params["config_type"]);
        $version = intval($params["version"]);
        $config = $params;
        $config_str = json_encode($config, true);
        $ret = PaopaoController::getPaopaoConfig($config_type, $version);
        if ($ret["iRet"] != 0) {
            return array("iRet" => $ret["iRet"], "sMsg" => $ret["sMsg"]);
        }
        if (isset($ret["records"][0])) {
            return array("iRet" => -1, "sMsg" => "版本已存在");
        }
        $ret = PaopaoController::updatePaopaoConfig($config_type, $version, $config_str);
        //print_r($ret);
        return $ret;
    }

    function action_AddGold() {
        $params = $this->data;
        $user_id_add = @intval($params["user_id_add"]);
        $gold_add = intval(@$params["gold_add"]);

        if (!isset($user_id_add) || !$user_id_add || !isset($gold_add) || !$gold_add) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $whitelist_config = $this->getWhiteListFromDb();
        if (!$whitelist_config) {
            return array("iRet" => -1, "sMsg" => "读取配置失败，请稍候再试");
        }
        if (!isset($whitelist_config[$user_id_add])) {
            return array("iRet" => -1, "sMsg" => "${user_id_add}不在白名单中");
        }
        $update_gold_ret = PaopaoController::updateGold($user_id_add, $gold_add);
        if ($update_gold_ret["iRet"] != 0) {
            return array("iRet" => -1, "sMsg" => "更新金币失败");
        }
        return array("iRet" => 0, "sMsg" => "OK");
    }

    function queryUserGold($user_id) {
        $query_gold_ret = PaopaoController::querygold($user_id);
        //print_r($query_gold_ret);
        if ($query_gold_ret["iRet"] != 0) {
            return -1;
        }
        return intval($query_gold_ret["rest_gold"]);
    }

    function getWhiteListFromDb() {
        $admin_user = [2088812040534885, 2088902001748191, 2088902319381244, 2088012395477318, 2088722639229347, 2088902180166980, 2088502627490586, 2088702882514764, 2088902893315071, 2088502436206695];
        $whitelists = [];
        for ($i = 0; $i < count($admin_user); $i++) {
            $whitelists[$admin_user[$i]] = [];
        }
        return $whitelists;
        $ret = PaopaoController::getPaopaoConfig(Paopaoconfig::CONFIG_TYPE_WHITELIST_CONFIG, 1);
        if ($ret["iRet"] != 0 || !isset($ret["records"][0])) {
            return false;
        }
        $record = $ret["records"][0];
        //echo date("Y-m-d H:i:s")." getWhiteListFromDb:".$record["config"].PHP_EOL;
        $config = json_decode($record["config"], true);
        return $config;
    }

    function queryUserProfitLoss($user_id) {
        $ret = PaopaoController::getProfitLossFactor($user_id);
        //print_r($ret);
        if ($ret["iRet"] != 0) {
            return 0;
        }
        $record = $ret["record"];
        $profit_loss = 0;
        if ($record) {
            $profit_loss = intval($record["profit_loss"]);
        }
        return $profit_loss;
    }

    function getUseronistorGenFactor($user_id) {
        $total_gold = $this->queryUserGold($user_id);
        $profit_loss = $this->queryUserProfitLoss($user_id);
        return $total_gold + $profit_loss;
    }

    function action_GetWhiteList() {
        $whitelist_config = $this->getWhiteListFromDb();
        if (!$whitelist_config) {
            return array("iRet" => -1, "sMsg" => "读取配置失败，请稍候再试");
        }
        foreach ($whitelist_config as $user_id => $config) {
            $whitelist_config[$user_id]["nickname"] = PaopaoController::getUserNickname($user_id);
            $whitelist_config[$user_id]["goldnum"] = $this->queryUserGold($user_id);
            $whitelist_config[$user_id]["real_monistor_gen_factor"] = $this->getUseronistorGenFactor($user_id);
        }
        return array("iRet" => 0, "sMsg" => "OK", "data" => $whitelist_config);
    }

    function action_UpdateWhiteList() {
        $params = $this->data;
        //print_r($params);
        $user_id_update = @intval($params["user_id_update"]);
        $config_update = @$params["config_update"];

        if (!isset($user_id_update) || !isset($config_update) || !$config_update) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $whitelist_config = $this->getWhiteListFromDb();
        if (!$whitelist_config) {
            return array("iRet" => -1, "sMsg" => "读取配置失败，请稍候再试");
        }
        if (!isset($whitelist_config[$user_id_update])) {
            //$whitelist_config[$user_id_update] = [];
            return array("iRet" => -1, "sMsg" => "${user_id_update}不在白名单中");
        }
        foreach ($config_update as $key => $value) {
            if (1 || isset($whitelist_config[$user_id_update][$key])) {
                $whitelist_config[$user_id_update][$key] = $value;
            }
        }

        $config_str = json_encode($whitelist_config, true);
        $ret = PaopaoController::updatePaopaoConfig(Paopaoconfig::CONFIG_TYPE_WHITELIST_CONFIG, 1, $config_str);
        return $ret;
    }

    function action_QueryServerStat() {
        $params = $this->data;
        $start_tm = @$params["start_tm"];
        if (!isset($start_tm)) {
            $start_tm = date("Y-m-d") . " 00:00:00";
        }
        $end_tm = @$params["end_tm"];
        if (!isset($end_tm)) {
            $end_tm = date("Y-m-d H:i:s");
        }
        $start_timestamp = strtotime($start_tm);
        $end_timestamp = strtotime($end_tm);
        $tNow = time();
        if (!$start_timestamp) {
            $start_timestamp = $tNow - $tNow % 86400;
        }
        if (!$end_timestamp) {
            $end_timestamp = $tNow;
        }
        $server_id = @$params["server_id"];
        if (!isset($server_id) || $server_id == "") {
            return $this->queryAllServerStat($start_timestamp, $end_timestamp);
        }
        $server_id = preg_replace('/[^0-9\.]/', '', $server_id);
        $ret = PaopaoController::queryServerStat($server_id, $start_timestamp, $end_timestamp);
        return $ret;
    }

    function addJsons(&$jsons) {
        $arr_key_avg = array("gold_threshod", "memory_use", "avg_process_time");
        $arr_key_ignore = array();
        $arr_keys = array();
        foreach ($jsons as $json) {
            foreach ($json as $key => $value) {
                if (in_array($key, $arr_key_ignore)) {
                    continue;
                }
                $arr_keys[$key][] = $value;
            }
        }
        $ret_json = array();
        foreach ($arr_keys as $key => $values) {
            $var_type = gettype($values[0]);
            if (in_array($var_type, array("array", "object"))) {
                $ret_json[$key] = $this->addJsons($values);
                continue;
            }
            $total_value = array_sum($values);
            if (in_array($key, $arr_key_avg)) {
                $ret_json[$key] = $total_value / (count($values));
            } else {
                $ret_json[$key] = $total_value;
            }
        }
        return $ret_json;
    }

    function addServerStatJsons(&$records) {
        $arr_timestamp_stat = array();
        for ($i = 0; $i < count($records); $i++) {
            $timestamp = intval($records[$i]["ctime"]);
            $stat = json_decode($records[$i]["stat"]);
            $arr_timestamp_stat[$timestamp][] = $stat;
        }
        $ret_records = array();
        foreach ($arr_timestamp_stat as $timestamp => $stats) {
            $total_stat = $this->addJsons($stats);
            $ret_records[] = array("ctime" => $timestamp, "stat" => $total_stat);
        }
        return $ret_records;
    }

    function queryAllServerStat($start_timestamp, $end_timestamp) {
        $ret = PaopaoController::queryServerStat("", $start_timestamp, $end_timestamp);
        if ($ret["iRet"] != 0) {
            return $ret;
        }
        $ret["records"] = $this->addServerStatJsons($ret["records"]);
        $ret["active_today"] = $this->queryAllActiveToday();
        return $ret;
    }

    function queryAllActiveToday() {
        $active_today = 0;
        for ($i = 0; $i < 10; $i++) {
            $table_name = sprintf("t_paopao_user_info%02d", $i % 10);
            $sql = "select count(*) as active from $table_name where ctime >='" . date("Y-m-d") . "'";
            $command = Yii::$app->db_paopao->createCommand($sql);
            $records = $command->queryAll();
            if ($records) {
                $active_today += intval($records[0]["active"]);
            }
        }
        return $active_today;
    }

    function action_QueryBroadcast() {
        $params = $this->data;
        $start_tm = @$params["start_tm"];
        if (!isset($start_tm)) {
            $start_tm = date("Y-m-d") . " 00:00:00";
        }
        $end_tm = @$params["end_tm"];
        if (!isset($end_tm)) {
            $end_tm = date("Y-m-d H:i:s");
        }
        $start_timestamp = strtotime($start_tm);
        $end_timestamp = strtotime($end_tm);
        $tNow = time();
        if (!$start_timestamp) {
            $start_timestamp = $tNow - $tNow % 86400;
        }
        if (!$end_timestamp) {
            $end_timestamp = $tNow;
        }

        $ctime_start = date("Y-m-d H:i:s", $start_timestamp);
        $ctime_end = date("Y-m-d H:i:s", $end_timestamp);
        $user_id = @$params["user_id"];
        if (!isset($user_id) || !preg_match('/^\d{1,16}$/', $user_id)) {
            $user_id = 0;
        }
        $broadcast_type = @intval($params["broadcast_type"]);
        if (!isset($user_id)) {
            $broadcast_type = 0;
        }
        $sqls = array();
        $limit = 100;
        $where = "ctime>='$ctime_start' and ctime<'$ctime_end' and user_id > 1000000";
        if ($broadcast_type > 0) {
            $where .= " and msg_type=$broadcast_type";
        }
        $where .= " order by ctime desc";
        $table_name = "t_paopao_broadcast_" . date("Ymd", $start_timestamp);
        if ($user_id > 0) {
            $sqls[] = "select * from $table_name where user_id=$user_id and $where limit $limit";
        } else {
            $sqls[] = "select * from $table_name where $where limit $limit";
        }
        $broadcasts = array();
        for ($i = 0; $i < count($sqls); $i++) {
            $sql = $sqls[$i];
            $command = Yii::$app->db_paopao->createCommand($sql);
            $records = $command->queryAll();
            if ($records) {
                $broadcasts = array_merge($broadcasts, $records);
            }
        }
        return array("iRet" => 0, "sMsg" => "OK", "records" => $broadcasts);
    }

    function action_queryBCProbability() {
        $ret = PaopaoController::getPaopaoConfig(Paopaoconfig::CONFIG_TYPE_BC_PROBABILITY, 1);
        if ($ret["iRet"] != 0 || !isset($ret["records"][0])) {
            return array("iRet" => -1, "sMsg" => "读取配置失败，请稍候再试");
        }
        $record = $ret["records"][0];
        $config = json_decode($record["config"], true);
        return array("iRet" => 0, "sMsg" => "OK", "data" => $config);
    }

    function action_UpdateBCProbability() {
        $params = $this->data;
        //print_r($params);
        $config_update = @$params["config_update"];

        if (!isset($config_update) || !$config_update) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $config_str = json_encode($config_update, true);
        $ret = PaopaoController::updatePaopaoConfig(Paopaoconfig::CONFIG_TYPE_BC_PROBABILITY, 1, $config_str);
        return $ret;
    }

    public function getNotices($status) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $notices = array();
        try {
            $tableGameNotice = TGameNotice::tableName();
            $sql = "select * from $tableGameNotice";
            if ($status >= 0) {
                $sql .= "where status=:status";
            }
            $sql .= " order by ctime desc limit 1000";
            $connection = TGameNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":status", $status);
            $records = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        if (!$records) {
            $records = array();
        }
        $ret["data"] = $records;
        return $ret;
    }

    public function addNotice($des) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $des = json_encode($des, true);
        try {
            $tableGameNotice = TGameNotice::tableName();
            $sql = "insert into $tableGameNotice(des) values (:des)";
            $connection = TGameNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":des", $des);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    public function updateNotice($id, $des) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $des = json_encode($des, true);
        try {
            $tableGameNotice = TGameNotice::tableName();
            $sql = "update $tableGameNotice set des=:des where id=:id";
            $connection = TGameNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":des", $des);
            $command->bindParam(":id", $id);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    public function setNoticeStatus($id, $status) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $status = intval($status);
        try {
            $tableGameNotice = TGameNotice::tableName();
            $sql = "update $tableGameNotice set status=:status where id=:id";
            $connection = TGameNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":status", $status);
            $command->bindParam(":id", $id);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    function action_getNotices() {
        $params = $this->data;
        $status = @$params["status"];

        if (!isset($status) || !$status) {
            $status = -1;
        }

        $ret = $this->getNotices($status);
        return $ret;
    }

    function action_updateNotice() {
        $params = $this->data;
        $des = @$params["des"];
        $id = @intval($params["id"]);

        if (!isset($des) || !$des || !isset($id) || $id <= 0) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $ret = $this->updateNotice($id, $des);
        return $ret;
    }

    function action_setNoticeStatus() {
        $params = $this->data;
        $status = @$params["status"];
        $id = @intval($params["id"]);

        if (!isset($status) || $status < 0 || !isset($id) || $id <= 0) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $ret = $this->setNoticeStatus($id, $status);
        return $ret;
    }

    function action_addNotice() {
        $params = $this->data;
        $des = @$params["des"];

        if (!isset($des) || !$des) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $ret = $this->addNotice($des);
        return $ret;
    }

    function action_getPrizeObjects() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        try {
            $connection = Yii::$app->db_act;
            $sql = "select * from t_prize_object order by obj_id desc";
            $command = $connection->createCommand($sql);
            $records_obj = $command->queryAll();
            $sql = "select * from t_prize_lib";
            $command = $connection->createCommand($sql);
            $records_lib = $command->queryAll();
            if (count($records_obj) > 0) {
                $arr_object_ids = [];
                for ($i = 0; $i < count($records_obj); $i++) {
                    $arr_object_ids[] = $records_obj[$i]["obj_id"];
                }
            }
            $sql = "select obj_id, count(*) as month_exchange_num from t_guess_exchange_log where status not in(102,103) and ctime>='" . date("Y-m-01") . " 00:00:00' and obj_id in(" . join(",", $arr_object_ids) . ") group by obj_id";
            $command = $connection->createCommand($sql);
            $records_month_exchange_num = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        $ret["records_obj"] = $records_obj;
        $ret["records_lib"] = $records_lib;
        $ret["records_month_exchange_num"] = $records_month_exchange_num;

        return $ret;
    }

    function action_UpdatePrizeLibConfig() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        $params = $this->data;
        $obj_id = @intval($params["obj_id"]);
        if (!isset($obj_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数obj_id");
        }
        $left_num = @intval($params["left_num"]);
        if (!isset($left_num) || $left_num < 0) {
            return array("iRet" => -1, "sMsg" => "缺少参数left_num");
        }
        try {
            $connection = Yii::$app->db_act;
            $sql = "update t_prize_object set left_num=$left_num where obj_id=$obj_id";
            $command = $connection->createCommand($sql);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    function action_OfflinePrizeLib() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        $params = $this->data;
        $obj_id = @intval($params["obj_id"]);
        if (!isset($obj_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数obj_id");
        }
        try {
            $connection = Yii::$app->db_act;
            $sql = "update t_prize_object set is_used=0 where obj_id=$obj_id";
            $command = $connection->createCommand($sql);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    function action_OnlinePrizeLib() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        $params = $this->data;
        $obj_id = @intval($params["obj_id"]);
        if (!isset($obj_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数obj_id");
        }
        try {
            $connection = Yii::$app->db_act;
            $sql = "update t_prize_object set is_used=1 where obj_id=$obj_id";
            $command = $connection->createCommand($sql);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    ///////////////////////////////////////////////
    function action_QueryGameStat() {
        $params = $this->data;
        $start_tm = @$params["start_tm"];
        if (!isset($start_tm)) {
            $start_tm = date("Y-m-d") . " 00:00:00";
        }
        $end_tm = @$params["end_tm"];
        if (!isset($end_tm)) {
            $end_tm = date("Y-m-d H:i:s");
        }
        $start_timestamp = strtotime($start_tm);
        $end_timestamp = strtotime($end_tm);
        $tNow = time();
        if (!$start_timestamp) {
            $start_timestamp = $tNow - $tNow % 86400;
        }
        if (!$end_timestamp) {
            $end_timestamp = $tNow;
        }
        $server_id = @$params["server_id"];
        if (!isset($server_id) || $server_id == "") {
            $server_id = "";
        }
        $server_id = preg_replace('/[^0-9\.]/', '', $server_id);

        $game_id = @intval($params["game_id"]);
        if (!isset($game_id)) {
            $game_id = 0;
        }

        $start_date = date("Y-m-d H:i:s", $start_timestamp);
        $end_date = date("Y-m-d H:i:s", $end_timestamp);

        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = TGameStat::getDb();
            $tablename = TGameStat::tableName();
            $sql = "select * from $tablename where ctime>='$start_date'  and ctime < '$end_date' ";
            if ($server_id != "") {
                $sql .= " and server_id='$server_id' ";
            }
            if ($game_id > 0) {
                $sql .= " and game_id=$game_id ";
            }
            $command = $connection->createCommand($sql);
            $records = $command->queryAll();
            return ['iRet' => 0, 'sMsg' => '成功', "records" => $records];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }

        return $ret;
    }

    /////////////////////////////////////////////////////////////////////////////////////////////////
    function addGoldAndMsg($user_id, $title, $content, $gold_add) {
        $add_gold_ret = false;
        $account = new CAccount();
        $actid = GuessExchange::ADMIN_ACT_ID;
        $type = GuessExchange::GOLD_TYPE_LOG_ADMIN_ADD;

        for ($i = 0; $i < 3; $i++) {
            $ret = $account->updateGold($user_id, $actid, $gold_add, $type);
            if ($ret['iRet'] == 0) {
                $add_gold_ret = true;
                break;
            }
        }
        if (!$add_gold_ret) {
            return false;
        }
        $ret = CGameGoldMsg::addMsg($user_id, $title, $content);
        if ($ret["iRet"] != 0) {
            //return false;
        }
        return true;
    }

    function action_addGoldAndMsg() {
        $params = $this->data;
        $title = $params["title"];
        $content = $params["content"];
        $gold_add = intval($params["gold_add"]);
        $user_ids = explode(",", $params["user_ids"]);
        $success_user_ids = [];
        $fail_user_ids = [];
        foreach ($user_ids as $user_id) {
            $user_id = intval($user_id);
            if ($user_id < 10000) {
                continue;
            }
            $ret = $this->addGoldAndMsg($user_id, $title, $content, $gold_add);
            if ($ret) {
                $success_user_ids[] = $user_id;
            } else {
                $fail_user_ids[] = $user_id;
            }
        }
        return array("iRet" => 0, "sMsg" => "OK", "success_user_ids" => $success_user_ids, "fail_user_ids" => $fail_user_ids);
    }

/////////////////////////////// 来抽奖
    public function getComeTodayPrizeNum() {
        $connection = TComeDrawPrizeLog::getDB();
        $tableName = TComeDrawPrizeLog::tableName();
        try {
            $sql = "select object_id, count(*) as draw_num_today from {$tableName} group by object_id ";
            $command = $connection->createCommand($sql);
            $records = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return [];
        }
        return $records;
    }

    function action_getComePrizeObjects() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        try {
            $connection = Yii::$app->db_lottery;
            $sql = "select * from t_come_prize_object order by obj_id desc";
            $command = $connection->createCommand($sql);
            $records_obj = $command->queryAll();
            $sql = "select * from t_come_prize_lib";
            $command = $connection->createCommand($sql);
            $records_lib = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        $ret["records_obj"] = $records_obj;
        $ret["records_lib"] = $records_lib;
        $ret["draw_num_today"] = $this->getComeTodayPrizeNum();
        return $ret;
    }

    function action_UpdateComePrizeLibConfig() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        $params = $this->data;
        $obj_id = @intval($params["obj_id"]);
        if (!isset($obj_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数obj_id");
        }
        $left_num = @intval($params["left_num"]);
        if (!isset($left_num) || $left_num < 0) {
            return array("iRet" => -1, "sMsg" => "缺少参数left_num");
        }
        try {
            $connection = Yii::$app->db_lottery;
            $sql = "update t_come_prize_object set left_num=$left_num where obj_id=$obj_id";
            $command = $connection->createCommand($sql);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    function action_OfflineComePrizeLib() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        $params = $this->data;
        $obj_id = @intval($params["obj_id"]);
        if (!isset($obj_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数obj_id");
        }
        try {
            $connection = Yii::$app->db_lottery;
            $sql = "update t_come_prize_object set is_used=0 where obj_id=$obj_id";
            $command = $connection->createCommand($sql);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    function action_OnlineComePrizeLib() {
        $ret = ["iRet" => 0, "sMsg" => ""];
        $params = $this->data;
        $obj_id = @intval($params["obj_id"]);
        if (!isset($obj_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数obj_id");
        }
        try {
            $connection = Yii::$app->db_lottery;
            $sql = "update t_come_prize_object set is_used=1 where obj_id=$obj_id";
            $command = $connection->createCommand($sql);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    ///////////////////////////////////////////////
    function action_GetComeDataReport() {
        $records = CComeDataReport::getStatisticAll();
        $datas = [];
        for ($i = 0; $i < count($records); $i++) {
            $date = $records[$i]["report_time"];
            $data["日期"] = $records[$i]["report_time"];
            $data = array_merge($data, json_decode($records[$i]["statis"], true));
            $t = [];
            foreach ($data as $key => $value) {
                if ($key == "历史活跃总人数") {
                    continue;
                }
                $t[$key] = $value;
                if ($key == "30日活跃人数") {
                    if (!isset($data["历史活跃总人数"])) {
                        $t["历史活跃总人数"] = $data["30日活跃人数"];
                    } else {
                        $t["历史活跃总人数"] = $data["30日活跃人数"];
                    }
                }
            }
            $data = $t;
            $datas[] = $data;
        }
        return ["iRet" => 0, "sMsg" => "OK", "data" => $datas];
    }

    function action_GetComePrizeReport() {
        $ret = CComeDataReport::getPrizeReportAll();
        return $ret;
    }

    function action_GetPrizeLiucunAll() {
        $ret = CComeDataReport::getPrizeLiucunAll();
        return $ret;
    }

    function action_GetActiveLiucunAll() {
        $ret = CComeDataReport::getActiveLiucunAll();
        return $ret;
    }

    function init_statis_record() {
        $record["日期"] = "";
        $record["大厅"] = [
            "活跃人数" => 0,
            "活跃人次" => 0,
            "日新增" => 0,
            "周活跃" => 0,
            "月活跃" => 0,
            "次日留存" => 0,
            "七日留存" => 0,
        ];
        $record["拉霸"] = [
            "活跃人数" => 0,
            "游戏人数" => 0,
            "游戏人次" => 0,
            "平均游戏次数" => 0,
            "平均游戏时长" => 0,
            "周活跃" => 0,
            "月活跃" => 0,
        ];
        /* $record["猜猜乐"] = [
          "活跃人数" => 0,
          "游戏人数" => 0,
          "日新增" => 0,
          "游戏人次" => 0,
          "平均游戏次数" => 0,
          "平均游戏时长" => 0,
          "周活跃" => 0,
          "月活跃" => 0,
          "次日留存" => 0,
          "七日留存" => 0,
          ]; */
        $record["送外卖"] = [
            "活跃人数" => 0,
            "游戏人数" => 0,
            "日新增" => 0,
            "游戏人次" => 0,
            "平均游戏次数" => 0,
            "平均游戏时长" => 0,
            "周活跃" => 0,
            "月活跃" => 0,
            "次日留存" => 0,
            "七日留存" => 0,
        ];
        $record["炮炮堂"] = [
            "活跃人数" => 0,
            "游戏人数" => 0,
            "日新增" => 0,
            "平均游戏时长" => 0,
            "周活跃" => 0,
            "月活跃" => 0,
            "次日留存" => 0,
            "七日留存" => 0,
        ];
        $record["跷跷板"] = [
            "活跃人数" => 0,
            "游戏人数" => 0,
            "游戏人次" => 0,
            "周活跃" => 0,
            "月活跃" => 0,
            "次日留存" => 0,
            "七日留存" => 0,
        ];
        return $record;
    }

    function find_statis_record_by_day($records, $day) {
        for ($i = 0; $i < count($records); $i++) {
            if (isset($records[$i]["id"]) && $records[$i]["id"] == $day) {
                return $records[$i];
            }
            if (isset($records[$i]["day"]) && $records[$i]["day"] == $day) {
                return $records[$i];
            }
            if (isset($records[$i]["id"]) && $records[$i]["id"] < $day) {
                return null;
            }
            if (isset($records[$i]["day"]) && $records[$i]["day"] < $day) {
                return null;
            }
        }
        return null;
    }

    function action_GetDayUserStatis() {
        $ret = ["iRet" => 0, "sMsg" => "", "records" => []];

        $row_get = 33;

        try {
            $connection = Yii::$app->db_statis;
            $sql = "select * from t_game_active_statis order by id desc limit $row_get";
            $command = $connection->createCommand($sql);
            $game_records = $command->queryAll();
            $sql = "select * from t_guess_statis order by id desc limit $row_get";
            $command = $connection->createCommand($sql);
            $guess_records = $command->queryAll();
            $sql = "select * from t_paopao_statis order by id desc limit $row_get";
            $command = $connection->createCommand($sql);
            $paopao_records = $command->queryAll();
            $sql = "select * from t_seesaw_statis order by id desc limit $row_get";
            $command = $connection->createCommand($sql);
            $seesaw_records = $command->queryAll();
            $sql = "select * from t_game_month_active_statis order by id desc limit $row_get";
            $command = $connection->createCommand($sql);
            $month_active_records = $command->queryAll();

            $sql = "select * from t_waimai_report order by day desc limit $row_get";
            $command = Yii::$app->db_log->createCommand($sql);
            $waimai_records = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        $records = [];
        $tNow = time();
        for ($i = 0; $i < $row_get; $i++) {
            $tDay = $tNow - $i * 86400;
            $day = date("Ymd", $tDay);
            if ($day <= "20180127") {
                //break;
            }
            $day = intval($day);
            $record_game = $this->find_statis_record_by_day($game_records, $day);
            if (!$record_game) {
                continue;
            }
            $record_guess = $this->find_statis_record_by_day($guess_records, $day);
            $record_paopao = $this->find_statis_record_by_day($paopao_records, $day);
            $record_seesaw = $this->find_statis_record_by_day($seesaw_records, $day);
            $record_month_active = $this->find_statis_record_by_day($month_active_records, $day);
            $record_waimai = $this->find_statis_record_by_day($waimai_records, $day);

            $record = $this->init_statis_record();
            $record["日期"] = $day;

            $record["大厅"]["活跃人数"] = $record_game["active_user_center"] + $record_game["active_user_center_chgame"];
            $record["大厅"]["活跃人次"] = $record_game["active_center"];
            if ($record_guess) {
                $record["大厅"]["日新增"] = $record_guess["add_user_count"];
            }
            if ($record_month_active) {
                $record["大厅"]["周活跃"] = $record_month_active["active_week_center"];
                $record["大厅"]["月活跃"] = $record_month_active["active_month_center"];
            }
            self::getDaTingLiucun($record["大厅"], $tDay);

            $record["拉霸"]["活跃人数"] = $record_game["active_user_center"] + $record_game["active_user_center_chgame"];
            $record["拉霸"]["游戏人数"] = $record_game["active_user_laba"];
            $record["拉霸"]["游戏人次"] = $record_game["active_laba"];
            if ($record["拉霸"]["游戏人数"] > 0) {
                $record["拉霸"]["平均游戏次数"] = sprintf("%.1f", $record["拉霸"]["游戏人次"] / $record["拉霸"]["游戏人数"]);
                $record["拉霸"]["平均游戏时长"] = sprintf("%.1f", $record_game["active_laba_time"] / $record["拉霸"]["游戏人数"]);
            }

            if ($record_month_active) {
                $record["拉霸"]["周活跃"] = $record_month_active["active_week_lb"];
                $record["拉霸"]["月活跃"] = $record_month_active["active_month_lb"];
            }

            /* $record["猜猜乐"]["活跃人数"] = $record_game["active_user_guess"];
              if ($record_guess) {
              $record["猜猜乐"]["游戏人数"] = $record_guess["game_user_count"];
              $record["猜猜乐"]["日新增"] = $record_guess["add_game_user_count"];
              $record["猜猜乐"]["游戏人次"] = $record_guess["game_turn_count"];
              }
              if ($record["猜猜乐"]["游戏人数"] > 0) {
              $record["猜猜乐"]["平均游戏次数"] = sprintf("%.1f", $record["猜猜乐"]["游戏人次"] / $record["猜猜乐"]["游戏人数"]);
              }
              if ($record_game["active_user_guess"] > 0) {
              $record["猜猜乐"]["平均游戏时长"] = sprintf("%.1f", $record_game["active_guess_time"] / $record_game["active_user_guess"]);
              }

              if ($record_month_active) {
              $record["猜猜乐"]["周活跃"] = $record_month_active["active_week_guess"];
              $record["猜猜乐"]["月活跃"] = $record_month_active["active_month_guess"];
              }
              self::getCaicaileLiucun($record["猜猜乐"], $tDay); */

            $record["炮炮堂"]["活跃人数"] = $record_game["active_user_paopaotang"];
            if ($record_paopao) {
                $record["炮炮堂"]["游戏人数"] = $record_paopao["game_user_count"];
                $record["炮炮堂"]["日新增"] = $record_paopao["add_game_user_count"];
            }
            if ($record["炮炮堂"]["活跃人数"] > 0) {
                $record["炮炮堂"]["平均游戏时长"] = sprintf("%.1f", $record_game["active_paopaotang_time"] / $record["炮炮堂"]["活跃人数"]);
            }

            if ($record_month_active) {
                $record["炮炮堂"]["周活跃"] = $record_month_active["active_week_paopao"];
                $record["炮炮堂"]["月活跃"] = $record_month_active["active_month_paopao"];
            }

            self::getPaopaoLiucun($record["炮炮堂"], $tDay);

            /*
             * t_seesaw_statis.active_user_count 活跃人数
              t_seesaw_statis.game_user_count 游戏人数
              t_seesaw_statis.game_count 游戏人次
             */

            if ($record_seesaw) {
                $record["跷跷板"]["活跃人数"] = $record_seesaw["active_user_count"];
                $record["跷跷板"]["游戏人数"] = $record_seesaw["game_user_count"];
                $record["跷跷板"]["游戏人次"] = $record_seesaw["game_count"];
            }
            if ($record_month_active) {
                $record["跷跷板"]["周活跃"] = $record_month_active["active_week_seesaw"];
                $record["跷跷板"]["月活跃"] = $record_month_active["active_month_seesaw"];
            }
           self::getQiaoqiaobanLiucun($record["跷跷板"], $tDay);

            if ($record_waimai) {
                //print_r($record_waimai);
                $waimai_data = json_decode($record_waimai["report_day"], true);
                foreach ($record["送外卖"] as $key => $value) {
                    if (isset($waimai_data[$key])) {
                        $record["送外卖"][$key] = $waimai_data[$key];
                    }
                }
                if (empty($record["送外卖"]["游戏人次"])) {
                    $record["送外卖"]["游戏人次"] = $waimai_data["电池消耗数"];
                }

                $record["送外卖"]["次日留存"] = $record_waimai["liucun_1"] . "%";
                $record["送外卖"]["七日留存"] = $record_waimai["liucun_7"] . "%";
                if ($record["送外卖"]["次日留存"] == "0%" || $record["送外卖"]["次日留存"] == "") {
                    $record["送外卖"]["次日留存"] = "";
                }
                if ($record["送外卖"]["七日留存"] == "0%" || $record["送外卖"]["七日留存"] == "") {
                    $record["送外卖"]["七日留存"] = "";
                }
            }

            $records[] = $record;
        }
        $ret["records"] = $records;
        return $ret;
    }

    public static function getPaopaoLiucun(&$record, $tDay) {
		$tNow = time();
        $day = date("Ymd", $tDay);
        if ($day < date("Ymd", $tNow - 7*86400)){
            $cache_key = "paopao_liucun_{$day}";
            $cache_report = TReportCache::getReportCaches([$cache_key]);
            if (isset($cache_report[$cache_key])) {
				//echo "cache_report $cache_key".PHP_EOL;
				//print_r($cache_report);
				$liucun_record = $cache_report[$cache_key];
                foreach($liucun_record as $key => $value){
					$record[$key] = $value;
				}
                return;
            }
        }
        $remains = app\modules\adminguess\models\TPaopaoTrapped::getRemain($day);
        if (!$remains) {
            return false;
        }
        $liucun_record["次日留存"] = $remains["1"];
        $liucun_record["七日留存"] = $remains["6"];
		foreach($liucun_record as $key => $value){
			$record[$key] = $value;
		}
        if (!empty($record["次日留存"]))
            $record["次日留存"] .= "%";
        if (!empty($record["七日留存"]))
            $record["七日留存"] .= "%";
        if (empty($record["次日留存"]))
            $record["次日留存"] = "";
        if (empty($record["七日留存"]))
            $record["七日留存"] = "";
		
		if ($day < date("Ymd", $tNow - 8*86400)){
			//echo "set $cache_key".PHP_EOL;
			//print_r($cache_report);
			$cache_report = [$day=>$liucun_record];
			TReportCache::setReportCaches($cache_report);
		}
    }
    
    public static function getDaTingLiucun(&$record, $tDay) {
		$tNow = time();
        $day = date("Ymd", $tDay);
        if ($day < date("Ymd", $tNow - 8*86400)){
            $cache_key = "dating_liucun_{$day}";
            $cache_report = TReportCache::getReportCaches([$cache_key]);
            if (isset($cache_report[$cache_key])) {
				//echo "cache_report $cache_key".PHP_EOL;
				//print_r($cache_report);
				$liucun_record = $cache_report[$cache_key];
                foreach($liucun_record as $key => $value){
					$record[$key] = $value;
				}
                return;
            }
        }
        
        $remains = app\modules\adminguess\models\TGamepageTrapped::getRemain($day);
        if (!$remains) {
            return false;
        }
        $liucun_record["次日留存"] = $remains["1"];
        $liucun_record["七日留存"] = $remains["7"];
		foreach($liucun_record as $key => $value){
			$record[$key] = $value;
		}
        if (!empty($record["次日留存"]))
            $record["次日留存"] .= "%";
        if (!empty($record["七日留存"]))
            $record["七日留存"] .= "%";
        if (empty($record["次日留存"]))
            $record["次日留存"] = "";
        if (empty($record["七日留存"]))
            $record["七日留存"] = "";
		if ($day < date("Ymd", $tNow - 8*86400)){
			//echo "set $cache_key".PHP_EOL;
			//print_r($cache_report);
			$cache_report = [$day=>$liucun_record];
			TReportCache::setReportCaches($cache_report);
		}
    }

    public static function getQiaoqiaobanLiucun(&$record, $tDay) {
		$tNow = time();
        $day = date("Ymd", $tDay);
        if ($day < date("Ymd", $tNow - 8*86400)){
            $cache_key = "qiaoqiao_liucun_{$day}";
            $cache_report = TReportCache::getReportCaches([$cache_key]);
            if (isset($cache_report[$cache_key])) {
				//echo "cache_report $cache_key".PHP_EOL;
				//print_r($cache_report);
				$liucun_record = $cache_report[$cache_key];
                foreach($liucun_record as $key => $value){
					$record[$key] = $value;
				}
                return;
            }
        }
        $remains = app\modules\seesaw\models\TSeesawTrapped::getRemain($day);
        if (!$remains) {
            return false;
        }
        $liucun_record["次日留存"] = $remains["1"];
        $liucun_record["七日留存"] = $remains["6"];
		foreach($liucun_record as $key => $value){
			$record[$key] = $value;
		}
        if (!empty($record["次日留存"]))
            $record["次日留存"] .= "%";
        if (!empty($record["七日留存"]))
            $record["七日留存"] .= "%";
        if (empty($record["次日留存"]))
            $record["次日留存"] = "";
        if (empty($record["七日留存"]))
            $record["七日留存"] = "";
		
		if ($day < date("Ymd", $tNow - 8*86400)){
			//echo "set $cache_key".PHP_EOL;
			//print_r($cache_report);
			$cache_report = [$day=>$liucun_record];
			TReportCache::setReportCaches($cache_report);
		}
    }

    public static function getCaicaileLiucun(&$record, $tDay) {
		$tNow = time();
        $day = date("Ymd", $tDay);
        if ($day < date("Ymd", $tNow - 8*86400)){
            $cache_key = "caicaile_liucun_{$day}";
            $cache_report = TReportCache::getReportCaches([$cache_key]);
            if (isset($cache_report[$cache_key])) {
				//echo "cache_report $cache_key".PHP_EOL;
				//print_r($cache_report);
				$liucun_record = $cache_report[$cache_key];
                foreach($liucun_record as $key => $value){
					$record[$key] = $value;
				}
                return;
            }
        }
        $remains = app\modules\adminguess\models\TGuessTrapped::getRemain($day);
        if (!$remains) {
            return false;
        }
        $liucun_record["次日留存"] = $remains["1"];
        $liucun_record["七日留存"] = $remains["7"];
		foreach($liucun_record as $key => $value){
			$record[$key] = $value;
		}
        if (!empty($record["次日留存"]))
            $record["次日留存"] .= "%";
        if (!empty($record["七日留存"]))
            $record["七日留存"] .= "%";
        if (empty($record["次日留存"]))
            $record["次日留存"] = "";
        if (empty($record["七日留存"]))
            $record["七日留存"] = "";
		
		if ($day < date("Ymd", $tNow - 8*86400)){
			//echo "set $cache_key".PHP_EOL;
			//print_r($cache_report);
			$cache_report = [$day=>$liucun_record];
			TReportCache::setReportCaches($cache_report);
		}
    }

    /////////////////////////////////////////////////////////////////

    function action_AddScrollBanner() {
        $params = $this->data;
        return TLotteryScrollBanner::addScrollBanner($params);
    }

    function action_UpdateScrollBanner() {
        $params = $this->data;
        return TLotteryScrollBanner::updateScrollBanner($params);
    }

    function action_OnlineScrollBanner() {
        $params = $this->data;
        $id = intval($params["id"]);
        return TLotteryScrollBanner::onlineScrollBanner($id);
    }

    function action_OfflineScrollBanner() {
        $params = $this->data;
        $id = intval($params["id"]);
        return TLotteryScrollBanner::offlineScrollBanner($id);
    }

    function action_GetAllScrollBanner() {
        return TLotteryScrollBanner::getAllScrollBanner();
    }

    ///////////////////////////////////////////////////////////////////////
    public function getLotteryNotices($status) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $notices = array();
        try {
            $tableGameNotice = TComeNotice::tableName();
            $sql = "select * from $tableGameNotice";
            if ($status >= 0) {
                $sql .= "where status=:status";
            }
            $sql .= " order by ctime desc limit 1000";
            $connection = TComeNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":status", $status);
            $records = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        if (!$records) {
            $records = array();
        }
		
        $ret["data"] = $records;
        return $ret;
    }

    public function addLotteryNotice($des) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        //$des["msg"] = rawurldecode($des["msg"]);
        //$des = json_encode($des, true);
		$msg = $des["msg"];
        try {
            $tableGameNotice = TComeNotice::tableName();
            $sql = "insert into $tableGameNotice(des) values (:des)";
            $connection = TComeNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":des", $msg);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    public function updateLotteryNotice($id, $des) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $msg = $des;
        try {
            $tableGameNotice = TComeNotice::tableName();
            $sql = "update $tableGameNotice set des=:des where id=:id";
            $connection = TComeNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":des", $msg);
            $command->bindParam(":id", $id);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    public function setLotteryNoticeStatus($id, $status) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $status = intval($status);
        try {
            $tableGameNotice = TComeNotice::tableName();
            $sql = "update $tableGameNotice set status=:status where id=:id";
            $connection = TComeNotice::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":status", $status);
            $command->bindParam(":id", $id);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    function action_getLotteryNotices() {
        $params = $this->data;
        $status = @$params["status"];

        if (!isset($status) || !$status) {
            $status = -1;
        }

        $ret = $this->getLotteryNotices($status);
        return $ret;
    }

    function action_updateLotteryNotice() {
        $params = $this->data;
        $des = @$params["des"];
        $id = @intval($params["id"]);

        if (!isset($des) || !$des || !isset($id) || $id <= 0) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $ret = $this->updateLotteryNotice($id, $des);
        return $ret;
    }

    function action_setLotteryNoticeStatus() {
        $params = $this->data;
        $status = @$params["status"];
        $id = @intval($params["id"]);

        if (!isset($status) || $status < 0 || !isset($id) || $id <= 0) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $ret = $this->setLotteryNoticeStatus($id, $status);
        return $ret;
    }

    function action_addLotteryNotice() {
        $params = $this->data;
        $des = @$params["des"];

        if (!isset($des) || !$des) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }

        $ret = $this->addLotteryNotice($des);
        return $ret;
    }

    ///////////////////////////////////////////////////////////
    function getValidDate($date_para) {
        if (empty($date_para)) {
            return "";
        }
        $start_timestamp = strtotime($date_para);
        if (!$start_timestamp) {
            return "";
        }
        return date("Y-m-d H:i:s", $start_timestamp);
    }

    function action_execCommand() {
        $params = $this->data;
        if (!isset($params["command"]) || empty($params["command"])) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }
        if (!isset($params["server_ips"]) || empty($params["server_ips"])) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }
        RemoteCommand::action_execRemoteCommand($params["server_ips"], $params["command"]);
        $ret = ["iRet" => 0, "sMsg" => "OK"];
        return $ret;
    }

    function action_queryCommands() {
        $params = $this->data;
        $query_params = [];

        if (!empty($params["start_tm"])) {
            $start_tm = $this->getValidDate($params["start_tm"]);
            if (!empty($start_tm)) {
                $query_params["start_tm"] = $start_tm;
            }
        }
        if (!empty($params["end_tm"])) {
            $end_tm = $this->getValidDate($params["end_tm"]);
            if (!empty($end_tm)) {
                $query_params["end_tm"] = $end_tm;
            }
        }
        if (!empty($params["server_ip"]) && $params["server_ip"] != "all" && $params["server_ip"] != "*") {
            $query_params["server_ip"] = $params["server_ip"];
        }
        if (!empty($params["command"])) {
            $query_params["command"] = $params["command"];
        }

        $records = RemoteCommand::action_queryCommands($query_params);
        $ret = ["iRet" => 0, "sMsg" => "OK", "records" => $records];
        return $ret;
    }

    function action_queryAllServers() {
        $records = RemoteCommand::action_queryAllServers();
        $ret = ["iRet" => 0, "sMsg" => "OK", "records" => $records];
        return $ret;
    }

    function sort_kind_address($a, $b) {
        if ($a["recv_address"] != "" && $b["recv_address"] == "") {
            return -1;
        }
        if ($a["recv_address"] == "" && $b["recv_address"] != "") {
            return 1;
        }
        if ($a["recv_address"] != "" && $b["recv_address"] != "" && $a["来源"] == "来抽奖" && $b["来源"] == "来抽奖") {
            if ($a["send_status"] > $b["send_status"]) {
                return 1;
            }
            if ($a["send_status"] < $b["send_status"]) {
                return -1;
            }
        }
        if ($a["utime"] > $b["utime"]) {
            return -1;
        }
        if ($a["utime"] < $b["utime"]) {
            return 1;
        }
        return 0;
    }

    function mapAliPrizeToConfig($prize_id){
        $prize_configs = [
            "55"=>["prize_name" => "诺梵巧克力", "cost" => 0, "type" => "kind", "oid" => 55, "id" => 28],
        ];
        if (isset($prize_configs[$prize_id])) {
            return $prize_configs[$prize_id];
        }
        return null;
    }
    function findDrawPrizeInfo($prize_id){
        $prize_ratios = CDrawPrize2::getDrawPrizeConfig(CDrawPrize2::DRAW_PRIZE_TYPE_SCORE);
        for ($i = 0; $i < count($prize_ratios); $i++){
            if ($prize_ratios[$i]["oid"] == $prize_id){
                return $prize_ratios[$i];
            }
        }
        return null;
    }
    function action_GetComeKindAddress_old() {
        $connection = TComeExchange::getDb();
        $tableKindExchangeLog = TComeExchange::getTableNameKindPrize();
        $sql = "select * from $tableKindExchangeLog order by utime desc,exchange_id desc limit 1000";
        $records = CLotteryUtil::getRecordsRawSql($sql, $connection);
        for ($i = 0; $i < count($records); $i++) {
            $records[$i]["来源"] = "来抽奖";
        }
        $records_draw = [];
        for ($i = 0; $i < 100; $i++){
            $table_exchange = sprintf("t_guess_exchange_log_%02d", $i);
            $sql = "select * from $table_exchange where active_id=3 and obj_id in(55,22,13) order by utime desc,exchange_id desc limit 100";
            $records_draw_tmp = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_act);
            for ($t = 0; $t < count($records_draw_tmp); $t++) {
                $records_draw_tmp[$t]["来源"] = "幸运抽奖";
            }
            $records_draw = array_merge($records_draw_tmp, $records_draw);
        }
        
        $address_records = [];
        $records = array_merge($records, $records_draw);
        usort($records, [$this, "sort_kind_address"]);
        for ($i = 0; $i < count($records); $i++) {
            $record = $records[$i];
            $address = [];
            $address["ID"] = $record["exchange_id"];
            if ("来抽奖" == $record["来源"]){
                $prize_info = CComeDrawPrize::aliPrizeId2GameId($record["prize_id"]);
            }
            else if ("幸运抽奖" == $record["来源"]){
                if ($record["obj_id"] == 55){
                    $prize_info = $this->mapAliPrizeToConfig($record["obj_id"]);
                    if (!$prize_info){
                        continue;
                    }
                }
                else{
                    $prize_draw = self::findDrawPrizeInfo($record["obj_id"]);
                    if (!$prize_draw){
                        continue;
                    }
                    $prize_info["prize_name"] = $prize_draw["name"];
                }
                
            }
            
            $address["来源"] = $record["来源"];
            $address["user_id"] = $record["user_id"];
            $address["奖品名称"] = empty($prize_info["prize_name"]) ? $record["prize_id"] : $prize_info["prize_name"];
            $address["中奖时间"] = $record["ctime"];
            $address["地址创建时间"] = $record["utime"];
            $address["姓名"] = empty($record["recv_name"]) ? '' : $record["recv_name"];
            $address["手机号码"] = empty($record["recv_phone"]) ? '' : $record["recv_phone"];
            $address["收获地址"] = empty($record["recv_address"]) ? '' : urldecode($record["recv_address"]);
            //$address["发货状态"] = $record["send_status"] ? "已发货" : "未发货";
            $address_records[] = $address;
        }

        $ret = ["iRet" => 0, "sMsg" => "OK", "data" => $address_records];
        return $ret;
    }

    function action_GetComeKindAddress() {
        $connection = TComeExchange::getDb();
        $tableKindExchangeLog = TComeExchange::getTableNameKindPrize();
        $sql = "select * from $tableKindExchangeLog order by utime desc,exchange_id desc limit 1000";
        $records = CLotteryUtil::getRecordsRawSql($sql, $connection);
        $address_records = [];
        usort($records, [$this, "sort_kind_address"]);
        for ($i = 0; $i < count($records); $i++) {
            $record = $records[$i];
            $address = [];
            $address["ID"] = $record["exchange_id"];
            $prize_info = CComeDrawPrize::aliPrizeId2GameId($record["prize_id"]);
            $address["user_id"] = $record["user_id"];
            $address["奖品名称"] = empty($prize_info["prize_name"]) ? $record["prize_id"] : $prize_info["prize_name"];
            $address["中奖时间"] = $record["ctime"];
            $address["地址创建时间"] = $record["utime"];
            $address["姓名"] = empty($record["recv_name"]) ? '' : $record["recv_name"];
            $address["手机号码"] = empty($record["recv_phone"]) ? '' : $record["recv_phone"];
            $address["收获地址"] = empty($record["recv_address"]) ? '' : urldecode($record["recv_address"]);
            $address["发货状态"] = $record["send_status"] ? "已发货" : "未发货";
            $address_records[] = $address;
        }

        $ret = ["iRet" => 0, "sMsg" => "OK", "data" => $address_records];
        return $ret;
    }

    function action_SetComeKindFlag() {
        $params = $this->data;
        $exchange_id = @intval($params["exchange_id"]);
        if (empty($exchange_id)) {
            return array("iRet" => -1, "sMsg" => "缺少参数");
        }
        $send_status = @intval($params["send_status"]);
        if (empty($send_status)) {
            $send_status = 0;
        }
        $sql = "update t_come_user_kind_prize set send_status=$send_status where exchange_id=$exchange_id";
        $connection = TComeExchange::getDb();
        $ret = CLotteryUtil::execRawSql($connection, $sql);
        if ($ret === false) {
            $ret = ["iRet" => 99, "sMsg" => "系统繁忙"];
        }
        return ["iRet" => 0, "sMsg" => "OK", "data" => ["exchange_id" => $exchange_id, "send_status" => $send_status]];
    }

    function action_GetLotteryAdDataAll() {
        $records_report_all = CComeDataReport::getStatisticAll();
        $report_all = [];
        for ($i = 0; $i < count($records_report_all); $i++) {
            $report_all[$records_report_all[$i]["report_time"]] = json_decode($records_report_all[$i]["statis"], true);
        }

        $statistic_all = [];
        $connection = TReportpv::dbConnection();
        $tNow = time();
        $cache_report = [];
        $cache_keys = [];
        for ($i = 1; $i < 31; $i++) {
            $day = date("Ymd", $tNow - 86400 * $i);
            $cache_keys[] = "lottery_ad_{$day}";
        }
        $cache_report = TReportCache::getReportCaches($cache_keys);
        //print_r($cache_report);

        $save_cache_report = [];
        for ($i = 0; $i < 31; $i++) {
            $day = date("Ymd", $tNow - 86400 * $i);
            if ($day < "20180404") {
                continue;
            }
            $cache_key = "lottery_ad_{$day}";
            if (isset($cache_report[$cache_key])) {
                $statistic_all[] = $cache_report[$cache_key];
                continue;
            }

            $statistic = [];
            $statistic["日期"] = $day;

            $table_name = "t_report_pv_" . $day;
            $sql = "select count(*) as total_pv, count(distinct user_id) as total_uv from $table_name where ch in(3001,3002,3003,3004,3005)";
            $record = CLotteryUtil::getOneRecordRawSql($sql, $connection);
            $statistic["总人数"] = $record["total_uv"];
            $statistic["总人次"] = $record["total_pv"];
            $sql = "select count(*) as total_pv, count(distinct user_id) as total_uv from $table_name where ch=3001";
            $record_jifenle = CLotteryUtil::getOneRecordRawSql($sql, $connection);
            $statistic["积分乐总人数"] = $record_jifenle["total_uv"];
            $statistic["积分乐总人次"] = $record_jifenle["total_pv"];
            
            $sql = "select count(*) as total_pv from $table_name where ch=3003";
            $record_jfenle_baoguang = CLotteryUtil::getOneRecordRawSql($sql, $connection);
            $statistic["积分乐曝光量"] = $record_jfenle_baoguang["total_pv"];
            $statistic["积分乐点击率"] = 0;
            if ($record_jfenle_baoguang["total_pv"] > 0) {
                $statistic["积分乐点击率"] = intval(($record_jifenle["total_pv"] / $record_jfenle_baoguang["total_pv"]) * 100);
            }
            if ($statistic["积分乐点击率"] > 100) {
                $statistic["积分乐点击率"] = 100;
            }


            $sql = "select count(*) as total_pv, count(distinct user_id) as total_uv from $table_name where ch=3002";
            $record_10 = CLotteryUtil::getOneRecordRawSql($sql, $connection);
            $statistic["非积分乐总人数"] = $record_10["total_uv"];
            $statistic["非积分乐总人次"] = $record_10["total_pv"];

            $sql = "select count(*) as total_pv from $table_name where ch=3004";
            $record_10_baoguang = CLotteryUtil::getOneRecordRawSql($sql, $connection);
            $statistic["非积分乐曝光量"] = $record_10_baoguang["total_pv"];
            $statistic["非积分乐点击率"] = 0;
            if ($record_10_baoguang["total_pv"] > 0) {
                $statistic["非积分乐点击率"] = intval(($record_10["total_pv"] / $record_10_baoguang["total_pv"]) * 100);
            }
            if ($statistic["非积分乐点击率"] > 100) {
                $statistic["非积分乐点击率"] = 100;
            }

            $sql = "select count(*) as total_pv, count(distinct user_id) as total_uv from $table_name where ch=3005";
            $record_banner = CLotteryUtil::getOneRecordRawSql($sql, $connection);
            $statistic["banner点击人数"] = $record_banner["total_uv"];
            $statistic["banner点击人次"] = $record_banner["total_pv"];
            $statistic["banner曝光量"] = "";
            $statistic["banner点击率"] = "";
            if (isset($report_all[$day])) {
                $statistic["banner曝光量"] = $report_all[$day]["总活跃人次"];
            }
            if ($statistic["banner曝光量"] > 0) {
                $statistic["banner点击率"] = intval($statistic["banner点击人次"] * 100 / $statistic["banner曝光量"]);
                if ($statistic["banner点击率"] > 100) {
                    $statistic["banner点击率"] = 100;
                }
                $statistic["banner点击率"] .= "%";
            }


            $statistic_all[] = $statistic;
            if ($i > 0) {
                $save_cache_report[$cache_key] = $statistic;
            }
        }
        TReportCache::setReportCaches($save_cache_report);

        for ($i = 0; $i < count($statistic_all); $i++) {
            $statistic_all[$i]["非积分乐点击率"] .= "%";
            $statistic_all[$i]["积分乐点击率"] .= "%";
        }
        //print_r($save_cache_report);
        return ["iRet" => 0, "sMsg" => "OK", "data" => $statistic_all];
    }

}

$PaopaotangConfigMod = new PaopaotangConfigMod();
$PaopaotangConfigMod->run();

