<?php

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use React\EventLoop\Timer\Timer;
use React\EventLoop\Timer\Timers;
use app\models\CUtil;
use app\components\CSession;
use app\models\CSeesaw;
use app\models\CGameStat;

require __DIR__ . '/vendor/autoload.php';

class SeesawWeb implements MessageComponentInterface {

    const ACTION_HEARTBEAT   = 8;
    const ACTION_LOGIN       = 1000;
    const ACTION_USER_INFO   = 1001;
    const ERROR_ARG_INVALID  = 1001;
    const ERROR_NOT_LOGIN    = 1002;
    const ERROR_SYSTEM_ERROR = 1003;

    protected $clients;

    public function __construct() {
        $this->clients           = new \SplObjectStorage;
        $this->round_info        = $this->gameRetClientRoundInfo();
        $this->server_start_time = time();
        echo date("Y-m-d H:i:s") . " server start start start ++++++++++++++++++++++++++++++++++++++++++++++++++" . PHP_EOL;
    }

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
        if (isset($req_args["body"]["userid"])) {
            //echo date("y-m-d H:i:s") . "	ret " . json_encode($arr_ret) . PHP_EOL;
        }
        $client->send(json_encode($arr_ret));
        return 0;
    }

    static public function isLogined($user_id, $session_id) {
        // 校验参数
        if (!preg_match('/^\d{1,16}$/', $user_id) ||
                !preg_match('/^[0-9a-zA-Z]{32}$/', $session_id)) {
            return false;
        }

        $session = new CSession();
        if (!$session->checkSessionid($user_id, $session_id)) {
            return false;
        }

        return true;
    }

    public function onOpen(ConnectionInterface $conn) {
        echo "onOPen".PHP_EOL;
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        echo "onMessage".PHP_EOL;
        $req_args = @json_decode($msg, true);
        if (!isset($req_args) || !$req_args || !isset($req_args["op"])) {
            return $this->retClient($from, 20001, "arg invalid", $req_args);
        }
        if (!isset($req_args["body"])) {
            return $this->retClient($from, self::ERROR_ARG_INVALID, "arg invalid", $req_args);
        }
        $op         = @intval($req_args["op"]);
        $req_body   = $req_args["body"];
        $user_id    = @$req_body["userid"];
        $session_id = @$req_body["sessionid"];

        if (!isset($user_id) || !isset($session_id) || !isset($op)) {
            return $this->retClient($from, self::ERROR_ARG_INVALID, "arg invalid", $req_args);
        }
        if (!$this->isLogined($user_id, $session_id)) {
            return $this->retClient($from, self::ERROR_NOT_LOGIN, "need login", $req_args);
        }
        if ($op == self::ACTION_LOGIN) {
            //$this->closeClient($user_id);
            $client_data = array("user_id" => $user_id, "session_id" => $session_id, "time" => date("Y-m-d H:i:s"));

            $this->clients->attach($from, $client_data);
            $round_info = $this->gameRetClientRoundInfo($user_id);
            CGameStat::addStatUVPV(CGameStat::GAME_ID_QIAOQIAO, $user_id);
            return $this->retClient($from, 0, "ok", $req_args, $round_info);
        }
        if ($op == self::ACTION_USER_INFO) {
            $data    = $this->getDataInfoFromClient($from);
            $user_id = 0;
            if ($data) {
                $user_id = $data["user_id"];
            }
            $round_info = $this->gameRetClientRoundInfo($user_id);
            CGameStat::addStatUVPV(CGameStat::GAME_ID_QIAOQIAO, $user_id);
            return $this->retClient($from, 0, "ok", $req_args, $round_info);
        }
        return $this->retClient($from, 0, '', $req_args);
    }

    public function gameRetClientRoundInfo($user_id = 0, $round_info = null) {
        $round_info = CSeesaw::gameRetClientRoundInfo($user_id, $round_info);
        if (!$round_info) {
            return false;
        }
        for ($i = 0; $i < count($round_info["game_info"]["pets_left"]); $i++) {
            $round_info["game_info"]["pets_left"][$i]["weight"]  = CSeesaw::formatPetWeight($round_info["game_info"]["pets_left"][$i]["weight"]);
            $round_info["game_info"]["pets_right"][$i]["weight"] = CSeesaw::formatPetWeight($round_info["game_info"]["pets_right"][$i]["weight"]);
        }
        CSeesaw::retClientChangeSomeInfo($round_info);
        return $round_info;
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

    public function onClose(ConnectionInterface $conn) {
        echo "onClose".PHP_EOL;
        $this->clients->detach($conn);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo '	onError Message: ' . $e->getMessage() . "\t" . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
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
        }
    }

    public function broadcastWorker() {
        $this->checkDbLose();
        $round_info = $this->gameRetClientRoundInfo();
        if (!$round_info) {
            return;
        }

        $this->round_info = $round_info;

        foreach ($this->clients as $client) {
            $this->retClient($client, 0, 'OK', array("body" => array()), $this->round_info);
        }
        if ($round_info["game_info"]["current_step"] == 10 && time() - $this->server_start_time >= 6000) {
            $hour = date("H");
            if ($hour == "06") {
                echo date("Y-m-d H:i:s") . " server restart restart restart ++++++++++++++++++++++++++++++++++++++++++++++++++" . PHP_EOL;
                exit;
            }
            //echo date("Y-m-d H:i:s")." server restart restart restart ++++++++++++++++++++++++++++++++++++++++++++++++++".PHP_EOL;
            //exit;
        }
    }

    public function reConnectDb() {
        if (php_sapi_name() === 'cli') {
            echo date("Y-m-d H:i:s") . "  reConnectDb" . PHP_EOL;
        }
        try {
            if (self::$m_db_paopao)
                self::$m_db_paopao->close();
        } catch (Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
        }
        try {
            $db_paopao_config  = require(__DIR__ . '/../config/db_paopao.php');
            unset($db_paopao_config["class"]);
            print_r($db_paopao_config);
            self::$m_db_paopao = new \yii\db\Connection($db_paopao_config);
            self::$m_db_paopao->open();
        } catch (Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg  = $ex->getMessage();
            $sMsg    = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
        }
    }

    public function checkDbLose() {
        if (!isset($this->reconnect_db_time)) {
            $this->reconnect_db_time = 0;
        }
        $user_id = 2088902001748191;
        for ($i = 0; $i < 10; $i++) {
            $query_gold = CSeesaw::queryUserGold($user_id);
            if ($query_gold >= 0) {
                $this->reconnect_db_time = 0;
                return true;
            }
        }
        echo date("Y-m-d H:i:s") . "  checkDbLose $user_id $query_gold  reconnect time:" . $this->reconnect_db_time . PHP_EOL;
        if ($this->reconnect_db_time > 3) {
            echo date("Y-m-d H:i:s") . " reconn too manny fail, exit,fuck" . PHP_EOL;
            exit;
        }
        $this->reconnect_db_time++;
    }

}
