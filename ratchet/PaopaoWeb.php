<?php

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use React\EventLoop\Timer\Timer;
use React\EventLoop\Timer\Timers;
use app\controllers\PaopaoController;
use app\models\CUtil;
use app\models\CReportxly;
use app\models\CGameBroadcast;
use app\components\CFrequency;
use app\models\CGameStat;
use app\models\daytask\CDaytask;
use app\models\paopaotang\TPaopaoSpecial;
use app\models\paopaotang\TPaopaoScoreLog;
use app\models\lottery\CLotteryUtil;
use app\models\GuessExchange;
use app\models\TExGoldFlow;
use app\models\CError;

require __DIR__ . '/vendor/autoload.php';
require_once("PaopaoMonistor.php");
require_once("PaopaoController.php");
require_once("PaopaoBroadcast.php");
require_once("PaopaoConfig.php");
require_once("PaopaoStat.php");

class PaoPaoWeb implements MessageComponentInterface {

    const ACTION_HEARTBEAT = 8;
    const ACTION_LOGIN = 1000;
    const ACTION_NEW_MONISTOR = 10001;
    const ACTION_ATTACK_MONISTOR = 10002;
    const ACTION_PAOPAO_BROADCAST = 10003;
    const ACTION_PAOPAO_MONISTOR_8 = 10004;
    const ACTION_PAOPAO_DUMP = 20001;
    const ERROR_PAOPAO_ARG_INVALID = 1001;
    const ERROR_PAOPAO_NOT_LOGIN = 1002;
    const ERROR_PAOPAO_SYSTEM_ERROR = 1003;
    const ERROR_PAOPAO_MONISTOR_NOTEXIST = 1004;
    const ERROR_PAOPAO_MONISTOR_DEAD = 1005;
    const ERROR_PAOPAO_NO_ENOUGH_GOLD = 1006;
    const ERROR_PAOPAO_SCORE_LIMIT = 1007;
    const ERROR_PAOPAO_SCORE_NOTENOUGH = 1008;
    const MONISTOR_MAX_LIFETIME = 240;
    const PAOPAO_UPDATE_PROFIT_LOSS_INTERVAL = 60;
    const PAOPAO_MAX_RECONNECT_TIME = 30;
    const PAOPAO_MAX_PROFITLOSS = 30000;
    const PAOPAO_MAX_SCORE_DAY = 10;
    const PAOPAO_SCORE_PER_CANNON = 10;
    const PAOPAO_SCORE_HP = 3000;

    protected $clients;

    public function __construct($global_ip) {
        $this->clients = new \SplObjectStorage;
        $this->user_info_map = array();
        echo "ready.." . PHP_EOL;
        $this->m_pappaoMonistor = new PaopaoMonistor();
        $this->m_paopaoBroadcast = new PaopaoBroadcast($global_ip);
        $this->m_paopaoStat = new PaopaoStat($this);
        $this->m_global_ip = $global_ip;
    }

    public function isInBlackList($user_id) {
        return false;
        $arr_black_list = [
            2088902319381244,
                //2088902001748191,
        ];
        if (in_array($user_id, $arr_black_list)) {
            return true;
        }
        return false;
    }

/////////////////////////////////////////////////////////////////////////////////
    public function retClient(&$client, $ret = 0, $err = 'OK', $req_args = array(), $data = array()) {
        $op = 0;
        if ($req_args && isset($req_args["op"])) {
            $op = $req_args["op"];
        }
        $arr_ret = array("body" => array(), "op" => $op);
        foreach ($req_args["body"] as $key => $value) {
            $arr_ret["body"][$key] = $value;
        }
        $arr_ret["body"]["data"] = $data;
        $arr_ret["body"]["iRet"] = $ret;
        $arr_ret["body"]["sMsg"] = $err;
        if (isset($req_args["body"]["userid"]) && $this->isInBlackList($req_args["body"]["userid"])) {
            echo date("y-m-d H:i:s") . "	ret " . json_encode($arr_ret) . PHP_EOL;
        }
        $client->send(json_encode($arr_ret));
        return 0;
    }

    public function getGlobalIp() {
        return $this->m_global_ip;
    }

    public function getServerStat() {
        $connect_count = $this->clients->count();
        $user_count = count($this->user_info_map);
        $memory_use = memory_get_usage() * 1.0 / 1024 / 1024;
        $arr_server_stat = array("connect_count" => $connect_count, "user_count" => $user_count, "memory_use" => $memory_use);
        $arr_server_stat["gold_threshod"] = $this->m_paopaoBroadcast->getGoldThreshold();
        $new_user_count = 0;
        foreach ($this->user_info_map as $key => $value) {
            if (isset($this->user_info_map[$key]["user_type"]) && $this->user_info_map[$key]["user_type"] == "new") {
                $new_user_count++;
            }
        }
        $arr_server_stat["new_user_count"] = $new_user_count;
        return $arr_server_stat;
    }

    public function onDumpServerInfo() {
        $connect_count = $this->clients->count();
        $user_count = count($this->user_info_map);
        $memory_use = memory_get_usage() * 1.0 / 1024 / 1024;
        echo "dump------------------------------------------------------------------" . PHP_EOL;
        echo "connect_count:\t$connect_count" . PHP_EOL;
        echo "memory_use:\t$memory_use" . PHP_EOL;
        echo "user_count:\t$user_count" . PHP_EOL;
        foreach ($this->user_info_map as $user_id => $info) {
            echo $user_id . PHP_EOL;
            print_r($info);
        }
        print_r($this->m_paopaoBroadcast->broadcastHistory);
        echo "dump------------------------------------------------------------------" . PHP_EOL;
    }

    public function getDataInfoFromClient(&$client) {
        $this->clients->rewind();
        while ($this->clients->valid()) {
            if ($this->clients->current() == $client) {
                $data = $this->clients->getInfo();
                return $data;
            }
            $this->clients->next();
        }
        return null;
    }

    public function getUserIdFromClient(&$client) {
        $user_data = $this->getDataInfoFromClient($client);
        if (!$user_data) {
            return 0;
        }
        $user_id = $user_data["user_id"];
        return $user_id;
    }

    public function &getUserInfoFromClient(&$client) {
        $user_data = $this->getDataInfoFromClient($client);
        if (!$user_data) {
            return null;
        }
        $user_id = $user_data["user_id"];
        return $this->getUserInfoFromUserId($user_id);
    }

    public function &getUserInfoFromUserId($user_id) {
        if (isset($this->user_info_map[$user_id])) {
            return $this->user_info_map[$user_id];
        }
        $ret = null;
        return $ret;
    }

    public function addMonistor2UserInfo($user_id, $monistor_data) {
        $timestamp = time();
        if (!isset($this->user_info_map[$user_id])) {
            return false;
        }

        $monistors = &$this->user_info_map[$user_id]["this_game_info"]["monistors"];
        foreach ($monistor_data as $index => $monistor) {
            $monistor_type = $monistor["type"];
            $monistor_config = $this->m_pappaoMonistor->getMonistorConfig($monistor_type);
            if (!$monistor_config) {
                continue;
            }
            $monistor["HP"] = $monistor_config["HP"];
            $monistor["CTIME"] = $timestamp;
            $monistors[$timestamp][] = $monistor;
        }
        $this->clearTimeoutMonistor($user_id);
    }

    public function clearTimeoutMonistor($user_id) {
        $user_info = &$this->getUserInfoFromUserId($user_id);
        $monistor_data = &$user_info["this_game_info"]["monistors"];
        $timestamp_now = time();

        $need_clear_timestamp = array();
        foreach ($monistor_data as $timestamp => $monistors) {
            if ($timestamp < $timestamp_now - self::MONISTOR_MAX_LIFETIME) {
                $need_clear_timestamp[] = $timestamp;
            }
        }
        foreach ($need_clear_timestamp as $timestamp) {
            //echo date("Y-m-d H:i:s") . "	$timestamp clearTimeoutMonistor " . PHP_EOL;
            unset($monistor_data[$timestamp]);
        }
    }

    public function clearNoConnectUser() {
        $this->clients->rewind();
        $client_user_ids = array();
        while ($this->clients->valid()) {
            $data = $this->clients->getInfo();
            $client_user_ids[$data["user_id"]] = 1;
            $this->clients->next();
        }
        $need_remove_ids = array();
        foreach ($this->user_info_map as $user_id => $info) {
            if (!isset($client_user_ids[$user_id])) {
                $need_remove_ids[] = $user_id;
            }
        }
        foreach ($need_remove_ids as $user_id) {
            $last_close_time = @$this->user_info_map[$user_id]["last_close_time"];
            if (!isset($last_close_time) || $last_close_time <= 0) {
                echo_var("remove non connect $user_id");
                $this->onCloseUser($user_id);
                continue;
            }
            if (self::PAOPAO_MAX_RECONNECT_TIME <= time() - $last_close_time) {
                echo_var("remove non connect and timeout $user_id");
                $this->sendLifeMsg($this->user_info_map[$user_id], $user_id);
                unset($this->user_info_map[$user_id]);
            }
        }
    }

    public function &findMonistorById($monistor_id, &$monistor_data, $timestamp_now) {
        foreach ($monistor_data as $timestamp => $monistors) {
            foreach ($monistors as $index => $monistor) {
                if ($monistor_id == $monistor["id"]) {
                    return $monistor_data[$timestamp][$index];
                }
            }
        }
        $ret = null;
        return $ret;
    }

    public function getTotalGold($user_id) {
        if (!$this->user_info_map[$user_id]) {
            return 0;
        }
        $user_game_info = &$this->user_info_map[$user_id]["user_game_info"];
        return $user_game_info["total_gold"];
    }

    public function addKillRecord($user_id, $monistor) {
        if (!$this->user_info_map[$user_id]) {
            return false;
        }
        $user_game_info = &$this->user_info_map[$user_id]["user_game_info"];
        $this_game_info = &$this->user_info_map[$user_id]["this_game_info"];
        $monistor_type = $monistor["type"];
        if (!isset($user_game_info["arr_kill_num"][$monistor_type])) {
            $user_game_info["arr_kill_num"][$monistor_type] = 0;
        }
        if (!isset($this_game_info["arr_kill_num"][$monistor_type])) {
            $this_game_info["arr_kill_num"][$monistor_type] = 0;
        }
        $user_game_info["arr_kill_num"][$monistor_type] ++;
        $this_game_info["arr_kill_num"][$monistor_type] ++;

        $kill_num_total_today = $user_game_info["arr_kill_num"][$monistor_type];
        if ($kill_num_total_today == 50 ||
                $kill_num_total_today == 100 ||
                $kill_num_total_today > 100 && $kill_num_total_today % 100 == 0) {
            $nick_name = PaopaoController::getUserNickname($user_id);
            $this->addToBroadcastBoard($user_id, PaopaoBroadcast::BROADCAST_TYPE_MAX_KILLNUM, "${nick_name}今日共击杀${kill_num_total_today}个<img src=\"/img/paopaotang/monster${monistor_type}.png\" alt=\"\" />！");
        }

        /* if ($kill_num_total_today == 2 ||
          $kill_num_total_today == 5 ||
          $kill_num_total_today > 10 && $kill_num_total_today % 10 == 0) {
          $nick_name = PaopaoController::getUserNickname($user_id);
          echo date("Y-m-d H:i:s") . " 连续今日共击杀${kill_num_total_today}个${monistor_type}怪物" . PHP_EOL;
          $this->addToBroadcastBoard($user_id, PaopaoBroadcast::BROADCAST_TYPE_MAX_KILLNUM, "${nick_name}今日共击杀${kill_num_total_today}个<img src=\"/img/paopaotang/monster${monistor_type}.png\" alt=\"\" />！");
          } */
    }

    public function checkNeedUpdateGameInfo($user_id, $force = false) {
        $user_info = &$this->getUserInfoFromUserId($user_id);
        $user_game_info = &$user_info["user_game_info"];
        $tNow = time();
        $last_updatedb_time = $user_info["last_updatedb_time"];
        $last_updategoldlog_time = $user_info["last_updategoldlog_time"];

        $last_day_time = $user_game_info["last_day_time"];
        if (isSameDay($tNow, $last_day_time) && $tNow - $last_updatedb_time < 60 && !$force) {
            return false;
        }
        if ($user_info["game_info_changed"]) {
            $user_info["game_info_changed"] = false;

            $game_data = array();
            $game_data["use_gold"] = $user_game_info["total_use_gold"];
            $game_data["gain_gold"] = $user_game_info["total_gain_gold"];
            $game_data["critical_strike"] = $user_game_info["total_crticaltrike_num"];
            $game_data["attack_num"] = $user_game_info["total_attack_num"];
            $arrMonistorKilled = array();
            foreach ($user_game_info["arr_kill_num"] as $monistor_type => $killed_num) {
                $arrMonistorKilled[] = $monistor_type . ":" . $killed_num;
            }
            $game_data["monester_killed"] = join(";", $arrMonistorKilled);
            $game_day = date("Y-m-d 00:00:00", $last_day_time);

            $ret = PaopaoController::saveGameFlow($user_id, $game_data, $game_day);
            $ret = PaopaoController::updateUserInfo2Db($user_id, $user_info);
        }


        if (!isSameDay($tNow, $last_day_time)) {
            echo "clear userinfo $tNow, $last_day_time" . PHP_EOL;
            $this->clearUserGameInfo($user_game_info);
        }
        $user_info["last_updatedb_time"] = $tNow;
    }

    public function checkNeedUpdateGoldLog($user_id, $force = false) {
        $user_info = &$this->getUserInfoFromUserId($user_id);
        $this_game_info = &$user_info["this_game_info"];
        $tNow = time();
        $last_updategoldlog_time = $user_info["last_updategoldlog_time"];
        if ($tNow - $last_updategoldlog_time < 10 * 60 && !$force) {
            return false;
        }
        if ($user_info["log_changed"]) {
            $total_log_use_gold = $this_game_info["total_log_use_gold"];
            $total_log_gain_gold = $this_game_info["total_log_gain_gold"];
            $cost = $total_log_gain_gold - $total_log_use_gold;
            $game_id = $this_game_info["game_id"];
            PaopaoController::saveGoldFlow($user_id, $game_id, $cost);
            $this_game_info["total_log_use_gold"] = 0;
            $this_game_info["total_log_gain_gold"] = 0;

            $user_info["log_changed"] = false;
        }
        $user_info["last_updategoldlog_time"] = $tNow;
    }

    public function checkNeedUpdateDb($user_id) {
        $this->checkNeedUpdateGameInfo($user_id);
        $this->checkNeedUpdateGoldLog($user_id);
    }

////////////////////////////////////////////////////////////////////
    public function broadcastToClient($broadcast_type, $broadcast_msg, $broadcast_user_id, $exclude_users = []) {
        $broad_cast = array("body" => array("broadcast_user_id" => $broadcast_user_id, "broadcast_type" => $broadcast_type, "broadcast_msg" => $broadcast_msg), "op" => self::ACTION_PAOPAO_BROADCAST);
        $str_broad_cast = json_encode($broad_cast);
        //echo "broad_cast" . $str_broad_cast . PHP_EOL;
        $exclude_users_obj = [];
        foreach ($exclude_users as $exclude_user) {
            $exclude_users_obj[$exclude_user] = 1;
        }
        foreach ($this->clients as $client) {
            if (count($exclude_users) > 0) {
                $data = $this->clients->getInfo();
                $user_id = $data["user_id"];
                if (isset($exclude_users_obj[$user_id])) {
                    continue;
                }
            }
            $client->send($str_broad_cast);
        }
    }

    public function addToBroadcastBoard($user_id, $broadcast_type, $broadcast_msg, $data = array(), $force = false, $exclude_users = []) {
        if (!$force && !$this->m_paopaoBroadcast->needBoradcast($broadcast_type)) {
            return;
        }
        $this->broadcastToClient($broadcast_type, $broadcast_msg, $user_id, $exclude_users);
        $this->m_paopaoBroadcast->addBroadcastBoard($user_id, $broadcast_type, $broadcast_msg, $data);
        $this->addStatics("broad_cast_" . $broadcast_type);
    }

    public function closeClient($user_id) {
        $this->clients->rewind();
        $need_close_client = null;
        while ($this->clients->valid()) {
            $data = $this->clients->getInfo();
            if ($data["user_id"] == $user_id) {
                $need_close_client = $this->clients->current();
                break;
            }
            $this->clients->next();
        }
        if (isset($need_close_client)) {
            echo "close multi connect of $user_id" . PHP_EOL;
            $need_close_client->close();
            $this->clients->detach($need_close_client);
            $this->onCloseUser($user_id);
        }
    }

////////////////////////////////////////////////////////////////////
    public function onOpen(ConnectionInterface $conn) {

        //echo date("y-m-d H:i:s")."  open ".PHP_EOL;
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        //echo date("y-m-d H:i:s") . "	req " . $msg . PHP_EOL;
        $start = microtime(TRUE);
        $req_args = @json_decode($msg, true);
        if (!isset($req_args) || !$req_args || !isset($req_args["op"])) {
            return $this->retClient($from, self::ERROR_PAOPAO_ARG_INVALID, "arg invalid", $req_args);
        }

        $op = intval($req_args["op"]);
        if ($op == self::ACTION_HEARTBEAT) {
            $this->m_paopaoStat->addProcessTime($start, "heartbeat");
            return $this->onActionHeartBeat($from, $req_args);
        }

        if (!isset($req_args["body"])) {
            return $this->retClient($from, self::ERROR_PAOPAO_ARG_INVALID, "arg invalid", $req_args);
        }
        $req_body = $req_args["body"];
        $user_id = @$req_body["userid"];
        $session_id = @$req_body["sessionid"];

        if (!isset($user_id) || !isset($session_id)) {
            return $this->retClient($from, self::ERROR_PAOPAO_ARG_INVALID, "arg invalid", $req_args);
        }
        if (!PaopaoController::isLogined($user_id, $session_id)) {
            return $this->retClient($from, self::ERROR_PAOPAO_NOT_LOGIN, "need login", $req_args);
        }

        if ($op == self::ACTION_PAOPAO_DUMP) {
            if (2088902001748191 == $user_id) {
                $this->onDumpServerInfo();
            }
            return $this->retClient($from, 0, "OK", $req_args);
        }

        /* if ($op == self::ACTION_PAOPAO_BROADCAST) {
          $this->addToBroadcastBoard($user_id, PaopaoBroadcast::BROADCAST_TYPE_CRTICALSTRIKE, "aaa对<img src=\"/img/paopaotang/monster1.png\" alt=\"\" />完美一次暴击！");
          return $this->retClient($from, 0, "OK", $req_args);
          } */

        if ($this->isInBlackList($user_id)) {
            echo date("y-m-d H:i:s") . "	req " . $msg . PHP_EOL;
        }


        if ($op == self::ACTION_LOGIN) {
            $this->closeClient($user_id);
            $client_data = array("user_id" => $user_id, "session_id" => $session_id, "time" => date("Y-m-d H:i:s"));

            $this->clients->attach($from, $client_data);
            $ret = $this->onActionLogin($from, $req_args);
            $this->m_paopaoStat->updateServerStat();
            //echo date("y-m-d H:i:s") . "  login $user_id " . PHP_EOL;
            $this->m_paopaoStat->addProcessTime($start, "login");
            return $ret;
        }
        if ($op == self::ACTION_PAOPAO_MONISTOR_8) {
            $monistor_8 = TPaopaoSpecial::getSpecialPrize();
            return $this->retClient($from, 0, "OK", $req_args, $monistor_8);
        }

        $user_data = $this->getDataInfoFromClient($from);
        if (!$user_data) {
            return $this->retClient($from, self::ERROR_PAOPAO_NOT_LOGIN, "需要登录", $req_args);
        }

        if (isset($this->user_info_map[$user_id])) {
            $this->checkNeedUpdateDb($user_id);
            $tNow = time();
            if ($this->user_info_map[$user_id]["user_game_info"]["last_day_time"] < $tNow) {
                $this->user_info_map[$user_id]["user_game_info"]["last_day_time"] = time();
            }
        }


        if ($op == self::ACTION_NEW_MONISTOR) {
            $ret = $this->onActionNewMonistor($from, $req_args, $user_data);
            $this->m_paopaoStat->addProcessTime($start, "new_m");
            return $ret;
        } else if ($op == self::ACTION_ATTACK_MONISTOR) {
            $ret = $this->onActionAttackMonistor($from, $req_args, $user_data);
            $this->m_paopaoStat->addProcessTime($start, "attack");
            return $ret;
        }

        return $this->retClient($from, 0, '', $req_args);
    }

    public function sendLifeMsg(&$user_info, $user_id) {
        $this_game_info = &$user_info["this_game_info"];
        $total_killed_num = 0;

        foreach ($this_game_info["arr_kill_num"] as $monistor_type => $killed_num) {
            if ($killed_num <= 0) {
                continue;
            }
            $total_killed_num += $killed_num;
        }
        $total_gain_gold = $this_game_info["total_gain_gold"];
        $total_use_gold = $this_game_info["total_use_gold"];
        $profit_gold = $total_gain_gold - $total_use_gold;
        echo_var("check $user_id need sendLifeMsg  : profit_gold $profit_gold  kill_num $total_killed_num");
        if ($total_killed_num <= 0) {
            return;
        }
        $msg = getLifeMsg($this_game_info["arr_kill_num"]);
        $title = "恭喜您击杀了${total_killed_num}个小怪兽！";

        if ($profit_gold <= 0) {
            //return;
        }
        PaopaoController::sendLifeMsg($user_id, $title, $msg, $total_gain_gold);
    }

    public function onClose(ConnectionInterface $conn) {
        $this->addStatics("close_num");
        $user_id = $this->getUserIdFromClient($conn);
        if ($user_id) {
            echo date("Y-m-d H:i:s") . " $user_id close" . PHP_EOL;
            $this->onCloseUser($user_id);
        }
        $this->clients->detach($conn);
    }

    public function onCloseUser($user_id) {
        if (!$user_id) {
            return;
        }

        $user_info = &$this->getUserInfoFromUserId($user_id);
        $ret = $this->checkNeedUpdateGameInfo($user_id, true);
        $ret = $this->checkNeedUpdateGoldLog($user_id, true);

        $this_game_info = &$user_info["this_game_info"];
        $game_start_time = $this_game_info["start_time"];
        $tNow = time();
        echo date("Y-m-d H:i:s") . " $user_id exit game, game start at " . date("Y-m-d H:i:s") . " game last " . ($tNow - $game_start_time) . " seconds" . PHP_EOL;
        $this->user_info_map[$user_id]["last_close_time"] = time();
        //unset($this->user_info_map[$user_id]);
        $this->reportGameTimeLen($user_id, $tNow - $game_start_time);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $this->addStatics("error_num");
        echo_var('	onError Message: ' . $e->getMessage() . "\t" . $e->getFile() . ":" . $e->getLine());
    }

    public function checkSaveDbWorker() {
        $this->checkDbLose();

        $this->clearNoConnectUser();

        foreach ($this->clients as $client) {
            $user_id = $this->getUserIdFromClient($client);
            if ($user_id) {
                //echo date("Y-m-d H:i:s")." $user_id checkNeedUpdateDb".PHP_EOL;
                $this->checkNeedUpdateDb($user_id);
            }
        }
        $this->m_pappaoMonistor->checkNeedUpdateConfigFromDb();

        if ($this->clients->count() <= 0) {
            return;
        }
        $this->m_paopaoStat->checkSaveDb();

        foreach ($this->user_info_map as $user_id => $value) {
            $this->clearTimeoutMonistor($user_id);
        }

        $this->checkReportUvPv();


        return;
    }

    public function checkBroadcastBoardWorker() {
        $this->m_paopaoBroadcast->updateBCProbability();
        if ($this->clients->count() <= 0) {
            //$this->m_paopaoBroadcast->updateGoldThreshold();
            return;
        }

        $broadcasts = $this->m_paopaoBroadcast->getBroadcastBoard();
        for ($i = 0; $i < count($broadcasts); $i++) {
            $broad_cast = $broadcasts[$i];
            $broadcast_type = $broad_cast["broadcast_type"];
            $broadcast_msg = $broad_cast["broadcast_msg"];
            $broadcast_user_id = $broad_cast["broadcast_user_id"];
            $this->broadcastToClient($broadcast_type, $broadcast_msg, $broadcast_user_id);
        }
        $this->m_paopaoBroadcast->updateState();

        $this->checkBigBroackcast();
        return;
    }

    public function getUserMonistorGenFactor($user_id) {
        $user_info = &$this->getUserInfoFromUserId($user_id);
        $whitelist_info = $this->m_pappaoMonistor->getWhiteInfo($user_id);
        if ($whitelist_info) {
            $monistor_gen_factor = intval($whitelist_info["monistor_gen_factor"]);
            if (isset($monistor_gen_factor) && $monistor_gen_factor >= 0) {
                return $monistor_gen_factor;
            }
        }
        $this->updateProfitLossFactor($user_id);
        $gen_factor = $user_info["total_gold"] + $user_info["profit_loss_factor"];
        //echo date("Y-m-d H:i:s") . " $user_id gen_factor:$gen_factor  profit_loss :".$user_info["profit_loss_factor"]."  gold:".$user_info["total_gold"].PHP_EOL;
        return $gen_factor;
    }

    public function updateProfitLossFactor($user_id) {
        $user_info = &$this->getUserInfoFromUserId($user_id);
        $tNow = time();
        //echo "updateProfitLossFactor $tNow ".$user_info["profit_loss_factor_time"]." ".self::PAOPAO_UPDATE_PROFIT_LOSS_INTERVAL;
        if ($tNow - $user_info["profit_loss_factor_time"] < self::PAOPAO_UPDATE_PROFIT_LOSS_INTERVAL) {
            return;
        }
        /*
          $ret = PaopaoController::getProfitLossFactor($user_id);
          //print_r($ret);
          if ($ret["iRet"] != 0) {
          return 0;
          }
          $record = $ret["record"];
          $profit_loss = 0;
          if ($record) {
          $profit_loss = intval($record["profit_loss"]);
          } */
        $profit_loss = 0;
        $user_info["profit_loss_factor"] = $profit_loss;
        $user_info["profit_loss_factor_time"] = $tNow;

        $query_gold_ret = PaopaoController::querygold($user_id);
        if ($query_gold_ret["iRet"] == 0) {
            $user_info["total_gold"] = $query_gold_ret["rest_gold"];
        }

        return;

        $gen_factor = $user_info["total_gold"] + $user_info["profit_loss_factor"];
        //echo date("y-m-d H:i:s")." $user_id total_gold=".$user_info["total_gold"]." profit_loss_factor=".$user_info["profit_loss_factor"]." gen_factor=$gen_factor".PHP_EOL;
        if ($gen_factor > self::PAOPAO_MAX_PROFITLOSS) {
            $needSubFactor = $gen_factor - self::PAOPAO_MAX_PROFITLOSS;
            PaopaoController::updateProfitLoss($user_id, -$needSubFactor);
            echo date("y-m-d H:i:s") . " $user_id sub profit_loss $needSubFactor total_gold=" . $user_info["total_gold"] . " profit_loss_factor=" . $user_info["profit_loss_factor"] . PHP_EOL;
            $user_info["profit_loss_factor"] -= $needSubFactor;
        }
    }

    public function addStatics($arrInfo) {
        $this->m_paopaoStat->addStatics($arrInfo);
    }

    public function clearUserGameInfo(&$user_game_info) {
        $tNow = time();
        $user_game_info = array(
            "last_day_time" => $tNow,
            "arr_kill_num" => array(),
            "total_attack_num" => 0,
            "total_crticaltrike_num" => 0,
            "total_use_gold" => 0,
            "total_gain_gold" => 0,
        );
    }

    public function createGameId() {
        return rand(10000, 99999);
    }

    public function onRecconectLogin(&$user_info) {
        $user_info["last_close_time"] = 0;
        $user_game_info = &$user_info["user_game_info"];
    }

///////////////////////////////////////////////////////////////////////////////////////////////
    public function onActionHeartBeat(&$from, &$req_args) {
        $this->retClient($from, 0, "OK", $req_args);
    }

    public function onActionLogin(&$from, &$req_args) {
        $req_body = $req_args["body"];
        $user_id = @$req_body["userid"];

        $tNow = time();
        $total_gold = 0;
        $query_gold_ret = PaopaoController::querygold($user_id);
        if ($query_gold_ret["iRet"] == 0) {
            $total_gold = $query_gold_ret["rest_gold"];
        }

        $game_id = $this->createGameId();
        if (isset($this->user_info_map[$user_id])) {
            $user_info = &$this->user_info_map[$user_id];
            $this->onRecconectLogin($user_info);
            dump_vars_json("reconnect $user_id", $this->user_info_map[$user_id]);
            $user_game_info = &$this->user_info_map[$user_id]["user_game_info"];
        } else {
            $this->user_info_map[$user_id] = array(
                "profit_loss_factor" => 0,
                "profit_loss_factor_time" => 0,
                "total_gold" => $total_gold,
                "last_updatedb_time" => $tNow,
                "last_updategoldlog_time" => $tNow,
                "game_info_changed" => false,
                "log_changed" => false,
                "user_game_info" => array(
                    "last_day_time" => 0,
                ),
                "this_game_info" => array(
                    "game_id" => $game_id,
                    "start_time" => $tNow,
                    "total_log_use_gold" => 0,
                    "total_log_gain_gold" => 0,
                    "total_use_gold" => 0,
                    "total_gain_gold" => 0,
                    "monistors" => array(
                    ), //怪物生成记录
                    "arr_kill_num" => array(//本局游戏中的杀怪记录
                    ),
                )
            );
            $user_game_info_template = array(
                "last_day_time" => 0,
                "arr_kill_num" => array(),
                "total_attack_num" => 0,
                "total_crticaltrike_num" => 0,
                "total_use_gold" => 0,
                "total_gain_gold" => 0
            );
            $user_info = &$this->user_info_map[$user_id];
            $ret = PaopaoController::getPaoPaoUserInfo($user_id);
            if ($ret["iRet"] == 0 && $ret["data"]) {
                $db_game_info = json_decode($ret["data"]["user_game_info"], true);
                if ($db_game_info && isset($db_game_info["last_day_time"])) {
                    $user_info["user_game_info"] = $db_game_info;
                }
            } else if ($ret["iRet"] == 0 && !$ret["data"]) {
                $user_info["user_type"] = "new";
                echo "new user $user_id" . PHP_EOL;
            }
            $user_game_info = &$user_info["user_game_info"];
            compatibleNew($user_game_info, $user_game_info_template);
            if (!isSameDay($tNow, $user_game_info["last_day_time"])) {

                $this->clearUserGameInfo($user_game_info);
            }
            dump_vars_json("login $user_id", $ret, $user_info);
        }

        $useragent = '';
        $headers = $from->httpRequest->getHeaders();
        if (isset($headers['User-Agent']) && isset($headers['User-Agent'][0])) {
            $useragent = $headers['User-Agent'][0];
        }
        $user_info["this_game_info"]["User-Agent"] = $useragent;


        //返回金币和杀怪明细
        $returnData = array("total_gold" => $total_gold);
        $arrMonistorKilled = array();
        $arrMonistorTypes = $this->m_pappaoMonistor->getMonistorTypes();
        foreach ($arrMonistorTypes as $mtype) {
            $arrMonistorKilled[$mtype] = 0;
        }
        foreach ($user_game_info["arr_kill_num"] as $monistor_type => $killed_num) {
            $arrMonistorKilled[$monistor_type] = $killed_num;
        }
        $returnData["killed"] = $arrMonistorKilled;

        /////////////////////////////////////////

        if (1 || in_array(intval(date("w")), [1, 3], true)) {

            //$CDaytask = new CDaytask();
            //$ret = $CDaytask->doTask($user_id, 4);
            //echo date("Y-m-d H:i:s") . "  do task $user_id ret=$ret" . PHP_EOL;
        }
        return $this->retClient($from, 0, '', $req_args, $returnData);
    }

    public function onActionNewMonistor(&$from, &$req_args, &$user_data) {
        $user_id = $user_data["user_id"];
        $user_info = &$this->getUserInfoFromUserId($user_id);
        if (!$user_info) {
            return $this->retClient($from, self::ERROR_PAOPAO_SYSTEM_ERROR, "getUserInfoFromUserId\t" . "系统错误，请稍后再试", $req_args);
        }
        $user_monistor_gen_factor = $this->getUserMonistorGenFactor($user_id);
        $monistor_data = array();
        my_randseed($user_id);
        $force_not_bigprize = false;
        for ($i = 0; $i < 6; $i++) {
            $monistor = $this->m_pappaoMonistor->NewMonistor($user_monistor_gen_factor, $force_not_bigprize);
            $monistor["bak_total_gold"] = $monistor["total_gold"];
            $monistor_data[] = $monistor;
            if ($monistor["big_prize"]) {
                //$force_not_bigprize = true;
            }
        }
        //echo json_encode($monistor_data).PHP_EOL;
        $this->addMonistor2UserInfo($user_id, $monistor_data);
        $ret_monistor_data = array();
        foreach ($monistor_data as $monistor) {
            $monistory_type = $monistor["type"];
            $monistor_id = $monistor["id"];
            $ret_monistor_data[] = array("id" => $monistor_id, "type" => $monistory_type);
            $this->addStatics("newm_" . $monistory_type);
        }
        return $this->retClient($from, 0, "OK", $req_args, $ret_monistor_data);
    }

    public function onActionAttackMonistor(&$from, &$req_args, &$user_data) {
        $user_id = $user_data["user_id"];

        $server = new CFrequency();
        $frequency = $server->check(CFrequency::CMD_CHECK_FUNC_GAME_PAOPAO_INFO_CALL, $user_id);
        //echo "$user_id frequency=$frequency".PHP_EOL;
        if (!$frequency) {
            $ret = array('iRet' => 403, 'sMsg' => '访问过于频繁，请稍后再试');
            return $ret;
        }
        $this->addStatics("attack_num");
        $timestamp_now = time();


        $monistor_id = @$req_args["body"]["mid"];
        $cannon_type = @intval($req_args["body"]["tid"]);

        //判断参数是否完全
        if (!isset($monistor_id) || !isset($cannon_type)) {
            return $this->retClient($from, self::ERROR_PAOPAO_ARG_INVALID, "arg invalid no mid or tid", $req_args);
        }
        //判断火炮类型是否合法
        $cannon_config = $this->m_pappaoMonistor->getCannonConfig($cannon_type);
        if (!$cannon_config) {
            return $this->retClient($from, self::ERROR_PAOPAO_ARG_INVALID, "arg invalid no cannon $cannon_type", $req_args);
        }

        //print_r($this->user_info_map);
        //用户数据不存在，可能有异常情况
        if (!isset($this->user_info_map[$user_id])) {
            dump_vars_json("怪物已不存在--用户数据不存在", $user_id);
            return $this->retClient($from, self::ERROR_PAOPAO_MONISTOR_NOTEXIST, "怪物已不存在", $req_args);
        }

        $user_info = &$this->getUserInfoFromUserId($user_id);
        $user_game_info = &$user_info["user_game_info"];
        $this_game_info = &$user_info["this_game_info"];
        //根据ID获取怪物，$timestamp_now表示当前时间，用于过滤掉超过生命周期的怪物
        $this->clearTimeoutMonistor($user_id);
        $monistor = &$this->findMonistorById($monistor_id, $this_game_info["monistors"], $timestamp_now);
        //print_r($monistor);
        if (!$monistor) {
            dump_vars_json("怪物已不存在--$user_id", $monistor_id, $user_info);
            return $this->retClient($from, self::ERROR_PAOPAO_MONISTOR_NOTEXIST, "怪物已不存在", $req_args);
        }
        //已死亡的怪物
        if ($monistor["HP"] <= 0) {
            // dump_vars_json("怪物已死亡", $monistor, $user_info);
            return $this->retClient($from, self::ERROR_PAOPAO_MONISTOR_DEAD, "怪物已死亡", $req_args);
        }

        $monistor_type = $monistor["type"];
        $monistor_config = $this->m_pappaoMonistor->getMonistorConfig($monistor_type);

        $need_score = 0;
        if (isset($cannon_config["NeedScore"])) {
            $score_cannon = $this->ScoreCannon($user_id, $monistor["total_gold"]);
            if ($score_cannon["iRet"] != 0) {
                return $this->retClient($from, $score_cannon["iRet"], $score_cannon["sMsg"], $req_args);
            }
            $need_score = $cannon_config["NeedScore"];
            $exchange_id = $score_cannon["exchange_id"];
        }
        $need_gold = $cannon_config["NeedGold"];
        ///////////////////////////////////////////////////////扣金币，添加金币扣除流水，更新收益
        ///////////////////////////////////////////////////////扣除怪物生命值
        //判断是否暴击
        $isCrticalStrike = $this->m_pappaoMonistor->isCriticalStrike($monistor_type);
        //判断怪物失掉的生命值
        if ($need_score) {
            $killHP = $score_cannon["killHP"];
        } else {
            $killHP = $need_gold;
        }

        if ($isCrticalStrike) {
            $killHP *= 2;
        }
        //判断怪物是否死亡
        $isMonistorNeedDie = false;
        if ($monistor["HP"] <= $killHP) {
            $killHP = $monistor["HP"];
            //echo date("Y-m-d H:i:s") . " " . $monistor["id"] . " die" . PHP_EOL;
            $isMonistorNeedDie = true;
        }
        //计算返还金币
        $returnGoldRatio = 0;
        $isBigPrize = $monistor["big_prize"];
        if ($isMonistorNeedDie) {
            $returnGold = $monistor["total_gold"];
            if ($isBigPrize) {
                //print_r($monistor);
                if ($this->isbigPrizeLimit($user_id, $returnGold)) {
                    $returnGold = $monistor["total_gold_normal"];
                    $isBigPrize = false;
                    echo "limit bigprize:" . PHP_EOL;
                    print_r($monistor);
                    //echo "$user_id returnGold=" . $monistor["total_gold"] . ", 10w in 10min, set returnGold=$returnGold" . PHP_EOL;
                }
            }
        } else {
            if ($monistor["big_prize"]) {
                $returnGoldRatio = $this->m_pappaoMonistor->getBigprizeHitRatio($monistor_type);
            } else {
                $lowHighSpan = $monistor_config["HitRewardHigh"] - $monistor_config["HitRewardLow"];
                if ($lowHighSpan <= 0) {
                    $returnGoldRatio = $monistor_config["HitRewardLow"];
                } else {
                    $returnGoldRatio = $monistor_config["HitRewardLow"] + (rand() % ($lowHighSpan));
                }
            }
            $returnGoldHP = intval($killHP * $returnGoldRatio / 1000);
            $returnGold = $returnGoldHP;
            /*
              $returnGold = intval($monistor["bak_total_gold"] * $returnGoldRatio / 1000);
              if ($returnGold > $need_gold) {
              $returnGold = $returnGoldHP;
              } */
        }

        if ($returnGold > $monistor["total_gold"]) {
            $returnGold = $monistor["total_gold"];
        }
        if ($returnGold <= 0) {
            $returnGold = 0;
        }

        //echo date("Y-m-d H:i:s") . " " . $monistor["id"] . " returnGold = $returnGold" . PHP_EOL;

        if ($isBigPrize) {
            $this->addbigPrizeRecord($user_id, $returnGold);
        }


        //判断金币是否足够
        $query_gold_ret = PaopaoController::querygold($user_id);
        //print_r($query_gold_ret);
        if ($query_gold_ret["iRet"] != 0) {
            return $this->retClient($from, self::ERROR_PAOPAO_SYSTEM_ERROR, " querygold" . $query_gold_ret["sMsg"] . "\t" . "系统错误，请稍后再试", $req_args);
        }
        $user_info["total_gold"] = $query_gold_ret["rest_gold"];
        if ($user_info["total_gold"] < $need_gold) {
            //print_r($query_gold_ret);
            //echo "need_gold=$need_gold" . PHP_EOL;
            return $this->retClient($from, self::ERROR_PAOPAO_NO_ENOUGH_GOLD, "金币不足", $req_args);
        }

        //echo "$need_gold $returnGold" . PHP_EOL;
        $cost_gold = $returnGold - $need_gold;
        $update_gold_ret = PaopaoController::updateGold($user_id, $cost_gold);
        //print_r($update_gold_ret);
        if ($update_gold_ret["iRet"] != 0) {
            if ($need_score > 0) {
                PaopaoController::aliPointDeduct($user_id, $exchange_id);
            }
            //print_r($update_gold_ret);
            return $this->retClient($from, self::ERROR_PAOPAO_SYSTEM_ERROR, " updateGold" . $update_gold_ret["sMsg"] . "\t" . "系统错误，请稍后再试", $req_args);
        }

        if ($need_score) {
            $this->updateScoreLog($user_id, $exchange_id, ["monistor_type" => $monistor_type, "win_gold" => $returnGold]);
        }

        $monistor["total_gold"] -= $returnGold;
        $monistor["total_gold_normal"] -= $returnGold;
        //echo date("Y-m-d H:i:s")." returngold:$returnGold monistor:".json_encode($monistor).PHP_EOL;

        $this_game_info["total_log_gain_gold"] += $returnGold;
        $this_game_info["total_log_use_gold"] += $need_gold;
        $this_game_info["total_gain_gold"] += $returnGold;
        $this_game_info["total_use_gold"] += $need_gold;


        $user_info["game_info_changed"] = true;
        $user_info["log_changed"] = true;
        $user_info["total_gold"] += $cost_gold;
        $monistor["HP"] -= $killHP;

        //////////////////////////
        $user_game_info["total_gain_gold"] += $returnGold;
        $user_game_info["total_use_gold"] += $need_gold;
        $user_game_info["total_attack_num"] ++;

        if ($isMonistorNeedDie) {
            $this->addKillRecord($user_id, $monistor);
        }


        $this->checkNeedUpdateGameInfo($user_id);

        //echo "at the end $user_id returnGold=$returnGold bigprize=$isBigPrize die=$isMonistorNeedDie" . PHP_EOL;
        //return;


        $nick_name = '';
        if ($isCrticalStrike) {
            $user_game_info["total_crticaltrike_num"] ++;
            if ($nick_name == '') {
                $nick_name = PaopaoController::getUserNickname($user_id);
            }
            //dump_vars_json("暴击", $monistor_id, $monistor, $monistor_type, "$user_id ${nick_name}对<img src=\"/img/paopaotang/monster${monistor_type}.png\" alt=\"\" />完美一次暴击！");
            $this->addToBroadcastBoard($user_id, PaopaoBroadcast::BROADCAST_TYPE_CRTICALSTRIKE, "${nick_name}对<img src=\"/img/paopaotang/monster${monistor_type}.png\" alt=\"\" />完美一次暴击！");
        }
        $cur_gold_threshold = $this->m_paopaoBroadcast->getGoldThreshold();

        $total_get_gold = $returnGold;
        if ($isMonistorNeedDie) {
            $total_get_gold = $monistor["bak_total_gold"];
            if ($isBigPrize) {
                echo "----------------------big $user_id  total_get_gold=$total_get_gold" . PHP_EOL;
                $this->addStatics("big_prize");

                if ($monistor_type == 8) {
                    TPaopaoSpecial::addSpecialRecord($user_id, ["prize_type" => TPaopaoSpecial::TYPE_MONISTER_8, "win_gold" => $total_get_gold]);
                }
            }
        }
        //echo date("Y-m-d H:i:s")." $user_id returnGold=$returnGold total_get_gold=$total_get_gold cur_gold_threshold=$cur_gold_threshold".PHP_EOL;
        $force_gold_broadcast = false;
        if ($isMonistorNeedDie && $isBigPrize) {
            $force_gold_broadcast = $this->m_paopaoBroadcast->bigprizeNeedBroadcast($monistor_type);
        }
        //if ($total_get_gold > $cur_gold_threshold || $force_gold_broadcast) {
        if ($force_gold_broadcast) {
            if ($nick_name == '') {
                $nick_name = PaopaoController::getUserNickname($user_id);
            }
            echo "----------------------big $user_id  broadcast ctotal_get_gold=$total_get_gold" . PHP_EOL;
            $this->addToBroadcastBoard($user_id, PaopaoBroadcast::BROADCAST_TYPE_MAX_GOLD, "${nick_name}击杀<img src=\"/img/paopaotang/monster${monistor_type}.png\" alt=\"\" />得到${total_get_gold}金币！", array("returnGold" => $total_get_gold), $force_gold_broadcast, [$user_id]);
        }

        if ($isCrticalStrike) {
            $this->addStatics("cs_num");
        }
        if ($isMonistorNeedDie) {
            $this->addStatics("kill_num");
        }
        $this->addStatics(array("cost_gold" => $need_gold, "return_gold" => $returnGold));
        $this->addStatics("atk_ok_num");

        //print_r($monistor);
        //
        $hall_broadcast_limit = $this->m_paopaoBroadcast->getValueFromConfig("hall_broadcast_limit");
        if ($hall_broadcast_limit >= 500 && $returnGold >= $hall_broadcast_limit) {
            if ($nick_name == '') {
                $nick_name = PaopaoController::getUserNickname($user_id);
            }
            CGameBroadcast::addBroadcast(CGameBroadcast::TYPED_GOLD, $user_id, "{$nick_name}在炮炮堂获得<em>{$returnGold}金币</em>");
        }
        /////////////公告部分判断是否连击
        $lefttime_left = self::MONISTOR_MAX_LIFETIME - (time() - $monistor["CTIME"]);
        $total_gold = $user_info["total_gold"];
        $attack_big_prize = 0;
        $attack_big_prize_msg = "";
        if ($isMonistorNeedDie & $isBigPrize) {
            $attack_big_prize = 1;
            if ($nick_name == '') {
                $nick_name = PaopaoController::getUserNickname($user_id);
            }
            $attack_big_prize_msg = "${nick_name}击杀<img src=\"/img/paopaotang/monster${monistor_type}.png\" alt=\"\" />得到${total_get_gold}金币！";
            if ($total_get_gold > 3000) {
                PaopaoController::savePaopaoBigBroadcast($this->m_global_ip, ["msg" => $attack_big_prize_msg, "user_id" => $user_id, "return_gold" => $total_get_gold]);
            }
        }
        $returnData = array("goldReturn" => $returnGold, "attack_big_prize" => $attack_big_prize, "attack_big_prize_msg" => $attack_big_prize_msg, "CrticalStrike" => $isCrticalStrike, "MonistorKilled" => $isMonistorNeedDie, "MonistorHPLost" => $killHP, "lifetime_left" => $lefttime_left, "total_gold" => $total_gold);
        return $this->retClient($from, 0, "OK", $req_args, $returnData);
    }

    public function addbigPrizeRecord($user_id, $returnGold) {
        $limit_info = $this->m_paopaoBroadcast->getBigprizeLimitType($returnGold);
        if (!$limit_info) {
            return false;
        }

        $user_info = &$this->getUserInfoFromUserId($user_id);
        $user_game_info = &$user_info["user_game_info"];
        $limit_key = "bigprize_limit_" . $limit_info["limit_type"];
        $limit_key = preg_replace('/0000$/', 'w', $limit_key);
        $user_game_info[$limit_key] = time();
        echo date("Y-m-d H:i:s") . " $user_id add $limit_key " . json_encode($limit_info, true) . PHP_EOL;
    }

    public function isbigPrizeLimit($user_id, $returnGold) {
        $limit_info = $this->m_paopaoBroadcast->getBigprizeLimitType($returnGold);
        if (!$limit_info) {
            return false;
        }

        $user_info = &$this->getUserInfoFromUserId($user_id);
        $user_game_info = &$user_info["user_game_info"];
        $limit_key = "bigprize_limit_" . $limit_info["limit_type"];
        $limit_key = preg_replace('/0000$/', 'w', $limit_key);

        if (!isset($user_game_info[$limit_key]) || time() - $user_game_info[$limit_key] > intval($limit_info["limit_value"])) {
            return false;
        }
        echo date("Y-m-d H:i:s") . " $user_id has " . json_encode($limit_info, true) . " prize:" . date("Y-m-d H:i:s", $user_game_info[$limit_key]) . PHP_EOL;
        return true;
    }

    public function reportGameTimeLen($user_id, $len) {

        //$origin = CUtil::getOrigin();
        //echo "origin = $origin".PHP_EOL;
        $user_info = &$this->getUserInfoFromUserId($user_id);
        $this_game_info = &$user_info["this_game_info"];
        $origin = $this_game_info["User-Agent"];
        //echo $origin.PHP_EOL;
        if (strpos($origin, 'iPhone') || strpos($origin, 'iPad')) {
            $origin = 1;
        } else if (strpos($origin, 'Android')) {
            $origin = 2;
        } else {
            $origin = 0;
        }

        $ret = CReportxly::insertReport(CReportxly::TYPEID_ONLINETIME, $origin, $user_id, json_encode(array("onlinetime" => $len)));
        //print_r($ret);
    }

    public function checkReportUvPv() {
        $tNow = time();
        $this->clients->rewind();
        while ($this->clients->valid()) {
            $data = $this->clients->getInfo();
            $user_id = $data["user_id"];
            $this_game_info = &$this->user_info_map[$user_id]["this_game_info"];
            if (!isset($this_game_info["last_report_uvpv_time"])) {
                $this_game_info["last_report_uvpv_time"] = 0;
            }
            if ($tNow - $this_game_info["last_report_uvpv_time"] >= 60) {
                CGameStat::addStatUVPV(CGameStat::GAME_ID_PAOPAOTANG, $user_id);
                $this_game_info["last_report_uvpv_time"] = $tNow;
            }
            $this->clients->next();
        }
    }

    public function checkBigBroackcast() {
        if (!isset($this->m_last_big_broadcast_time)) {
            $this->m_last_big_broadcast_time = time() - 50;
        }
        if (time() - $this->m_last_big_broadcast_time < 60) {
            return;
        }

        $this->m_last_big_broadcast_time = time();
        //echo date("Y-m-d H:i:s")." checkBigBroackcast".PHP_EOL;
        if (!isset($this->m_last_big_broadcast_id)) {
            $this->m_last_big_broadcast_id = 0;
        }
        $records = PaopaoController::getPaopaoBigBroadcast($this->m_global_ip, $this->m_last_big_broadcast_id);
        //print_r($records);
        for ($i = 0; $i < count($records); $i++) {
            $record = $records[$i];
            $id = intval($record["id"]);
            if ($id > $this->m_last_big_broadcast_id) {
                $this->m_last_big_broadcast_id = $id;
            }
            $des = $record["des"];
            $broadcast_msg = $des["msg"];
            $broadcast_user_id = $des["user_id"];
            $this->broadcastToClient(PaopaoBroadcast::BROADCAST_TYPE_MAX_GOLD, $broadcast_msg, $broadcast_user_id);
        }
        //echo date("Y-m-d H:i:s")." m_last_big_broadcast_id=".$this->m_last_big_broadcast_id.PHP_EOL;
    }

    public function checkDbLose() {
        if (!isset($this->reconnect_db_time)) {
            $this->reconnect_db_time = 0;
        }
        $user_id = 2088902001748191;
        for ($i = 0; $i < 10; $i++) {
            $query_gold_ret = PaopaoController::querygold($user_id);
            if ($query_gold_ret["iRet"] == 0) {
                $this->reconnect_db_time = 0;
                return true;
                break;
            }
        }
        echo date("Y-m-d H:i:s") . "  checkDbLose $user_id " . json_encode($query_gold_ret) . "  reconnect time:" . $this->reconnect_db_time . PHP_EOL;
        if ($this->reconnect_db_time > 10) {
            echo date("Y-m-d H:i:s") . " reconn too manny fail, exit,fuck" . PHP_EOL;
            exit;
        }
        PaopaoController::reConnectDb();
        $this->reconnect_db_time++;
    }

    ///////////////////////////////////////////////////////////
    public function ScoreCannon($user_id, $get_gold) {
        $score_num_ret = $this->getScoreNumToday($user_id);
        if ($score_num_ret["iRet"] != 0) {
            return $score_num_ret;
        }
        if ($score_num_ret["score_num_today"] >= self::PAOPAO_MAX_SCORE_DAY) {
            return ["iRet" => self::ERROR_PAOPAO_SCORE_LIMIT, "sMsg" => "每天使用积分次数最多为" . self::PAOPAO_MAX_SCORE_DAY . "次"];
        }

        //////////////////////////
        $user_score = PaopaoController::getAliUserScore($user_id);
        if ($user_score === false) {
            echo "getAliUserScore 没有授权" . PHP_EOL;
            return ['iRet' => CError::ERR_NOT_ACCREDITANT, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
        
        if ($user_score < self::PAOPAO_SCORE_PER_CANNON) {
            return ['iRet' => self::ERROR_PAOPAO_SCORE_NOTENOUGH, 'sMsg' => '积分余额不足'];
        }
        //扣除积分
        $benefit_id = GuessExchange::GOLD_EX_BENEFIT_ID;
        $camp_id = GuessExchange::PAOPAOTANG_ACT_ID;
        $obj_id = 8;
        $exchange_id = GuessExchange::createExId($user_id, $camp_id, $obj_id);
        $ret = PaopaoController::aliPointDeduct($user_id, $exchange_id);
        if (!$ret) {
            return array('iRet' => CError::ERR_NOT_ACCREDITANT, 'sMsg' => '网络繁忙，请稍后再试。');
        }
        $params_exchange = [];
        $params_exchange["exchange_id"] = $exchange_id;
        $params_exchange["status"] = GuessExchange::GOLD_EX_LOG_SUCGETGOLD;
        $params_exchange["camp_id"] = $camp_id;
        $params_exchange["obj_id"] = $obj_id;
        $params_exchange["use_score"] = self::PAOPAO_SCORE_PER_CANNON;
        $params_exchange["get_gold"] = $get_gold;
        $this->addExchangeLog($user_id, $params_exchange);
        
        echo "$user_id $camp_id $user_id score: $user_score $get_gold" . PHP_EOL;

        $this->addScoreLog($user_id, $exchange_id);

        return ["iRet" => 0, "sMsg" => "", "exchange_id" => $exchange_id, "killHP" => self::PAOPAO_SCORE_HP];
    }

    public function getScoreNumToday($user_id) {
        $table_name = TPaopaoScoreLog::tableName();
        $date_from = date("Y-m-d 00:00:00");
        $sql = "select count(*) as score_num_today from $table_name where user_id=$user_id and ctime>='$date_from'";
        $connection = TPaopaoScoreLog::getDb();
        $record = CLotteryUtil::getOneRecordRawSql($sql, $connection);
        if ($record === false || $record === -1) {
            return ["iRet" => self::ERROR_PAOPAO_SYSTEM_ERROR, "sMsg" => "系统繁忙，请稍后再试"];
        }
        return ["iRet" => 0, "sMsg" => "", "score_num_today" => $record["score_num_today"]];
    }

    static public function addScoreLog($user_id, $exchange_id) {
        $ret = ['iRet' => 0, 'sMsg' => 'OK'];
        try {
            $connection = TPaopaoScoreLog::getDB();
            $tableName = TPaopaoScoreLog::tableName();
            //初始化log
            $sql = "insert into $tableName (user_id, exchange_id) values "
                    . "(:user_id, :exchange_id)";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":exchange_id", $exchange_id);
            $res = $command->execute();
            if (!$res) {
                throw new \Exception("插入积分流水表失败", CError::ERR_SYSTEM);
            }
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
            return ['iRet' => 99, 'sMsg' => ' 网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    static public function updateScoreLog($user_id, $exchange_id, $params) {
        $ret = ['iRet' => 0, 'sMsg' => 'OK'];
        try {
            $connection = TPaopaoScoreLog::getDB();
            $tableName = TPaopaoScoreLog::tableName();
            //初始化log
            $sql = "update $tableName set monistor_type=:monistor_type, win_gold=:win_gold where user_id=:user_id and exchange_id=:exchange_id limit 1";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":exchange_id", $exchange_id);
            $command->bindParam(":monistor_type", $params["monistor_type"]);
            $command->bindParam(":win_gold", $params["win_gold"]);
            $res = $command->execute();
            if (!$res) {
                throw new \Exception("插入积分流水表失败", CError::ERR_SYSTEM);
            }
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
            return ['iRet' => 99, 'sMsg' => ' 网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    static public function addExchangeLog($user_id, $params) {
        $ret = ['iRet' => 0, 'sMsg' => 'OK'];

        $exchange_id = GuessExchange::createExId($user_id, $params["camp_id"], $params["obj_id"]);
        try {
            $connection_flow = TExGoldFlow::getDB();
            $tableNameExGold = GuessExchange::getTableNameExchangeGoldLog();
            //初始化log
            $sql = "insert into $tableNameExGold (exchange_id, camp_id, user_id, obj_id, use_score,get_gold, src_ip, status) values "
                    . "(:exchange_id, :camp_id, :user_id, :obj_id, :use_score, :get_gold, :src_ip, :status)";
            $command = $connection_flow->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":exchange_id", $params["exchange_id"]);
            $command->bindParam(":status", $params["status"]);
            $command->bindParam(":camp_id", $params["camp_id"]);
            $command->bindParam(":obj_id", $params["obj_id"]);

            $command->bindParam(":use_score", $params["use_score"]);
            $command->bindParam(":get_gold", $params["get_gold"]);
            $command->bindParam(":obj_id", $params["obj_id"]);
            $src_ip = CUtil::get_client_ip();
            $command->bindParam(":src_ip", $src_ip);
            $res = $command->execute();
            if (!$res) {
                throw new \Exception("插入兑换金币流水失败", CError::ERR_SYSTEM);
            }
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
            return ['iRet' => 99, 'sMsg' => ' 网络繁忙，请稍后再试。'];
        }
        return 0;
    }

}
