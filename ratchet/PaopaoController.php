<?php

namespace app\controllers;

use Yii;
use app\components\CMyController;
use app\models\CUtil;
use app\models\CError;
use app\models\GuessGame;
use app\models\GuessExchange;
use app\models\CAccount;
use app\models\CAlipayLive;
use app\models\CSigninDaily;
use app\models\Guesstask;
use app\models\TGuesstask;
use app\models\Guessnewbie;
use app\components\CSession;
use app\models\TPaopaoGoldFlow;
use app\components\CRedis;
use app\models\TPaopaoAttack;
use app\models\TPaopaoBroadcast;
use app\models\TPaopaoBigBroadcast;
use app\models\CPower;

class PaopaoController extends CMyController {

    public static $m_db_paopao = null;

    public static function getDb($master = FALSE) {
        if (!self::$m_db_paopao) {
            return Yii::$app->db_paopao;
        }
        return self::$m_db_paopao;
    }

    static public function getTablePaoPaoUserTableName($user_id) {
        $table_name = sprintf("t_paopao_user_info%02d", $user_id % 10);
        return $table_name;
    }

    static public function getTablePaoPaoAttackTableName($user_id) {
        $table_name = sprintf("t_paopao_attack_log%02d", $user_id % 100);
        //$table_name = TPaopaoAttack::tableName();
        return $table_name;
    }

    static public function getTablePaoPaoConfigTableName() {
        return "t_paopao_config";
    }

    static public function getTablePaoPaoBroadcastTableName($user_id) {
        //$table_name = sprintf("t_paopao_broadcast_log%02d", $user_id % 10);
        $table_name = TPaopaoBroadcast::tableName();
        echo "getTablePaoPaoBroadcastTableName $table_name" . PHP_EOL;
        return $table_name;
    }

    static public function getTableProfitLossTableName($user_id) {
        $table_name = sprintf("t_user_profit_loss%02d", $user_id % 10);
        return $table_name;
    }

    static public function getTableServerStat() {
        return "t_paopao_server_stat";
    }

    static public function isTestUser($user_id) {
        if ($user_id <= 1000000000000000 + 2000) {
            return true;
        }
    }

    static public function updateUserInfo2Db($user_id, &$user_info) {
        $start = microtime(TRUE);
        $time = time();
        $func = __FUNCTION__;
        $tablePaoPaoUserInfo = self::getTablePaoPaoUserTableName($user_id);
        $json_user_game_info = json_encode($user_info["user_game_info"]);
        try {
            //$sql = "replace into {$tablePaoPaoUserInfo} (user_id, user_game_info) values (:user_id,:user_game_info)";
            $sql = "insert into {$tablePaoPaoUserInfo} (user_id, user_game_info) values (:user_id,:user_game_info) ON DUPLICATE KEY UPDATE user_game_info=:user_game_info";

            //echo $sql.PHP_EOL;
            $connection = self::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":user_game_info", $json_user_game_info);
            $command->execute();
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_DB, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            //return ['iRet' => 99, 'sMsg' => $sMsg.'网络繁忙，请稍后再试。'];
            return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
        return ['iRet' => 0, 'sMsg' => 'OK'];
    }

    static public function getPaoPaoUserInfo($user_id) {
        $start = microtime(TRUE);
        $time = time();
        $func = __FUNCTION__;

        $tablePaoPaoUserInfo = self::getTablePaoPaoUserTableName($user_id);
        try {
            $connection = self::getDB();

            $sql = "select * from $tablePaoPaoUserInfo where user_id = :user_id";
            //echo $sql . PHP_EOL;
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $record = $command->queryOne();
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_DB, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
        return ['iRet' => 0, 'sMsg' => 'OK', "data" => $record];
    }

    static public function isLogined($user_id, $session_id) {
        if (self::isTestUser($user_id)) {
            return true;
        }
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

    static public function querygold($user_id) {
        $account = new CAccount();
        for ($i = 0; $i < 3; $i++) {
            $query_gold_ret = $account->querygold($user_id);
            if ($query_gold_ret["iRet"] == 0) {
                break;
            }
        }
        return $query_gold_ret;
    }

    static public function updateGold($user_id, $cost) {
        if ($cost == 0) {
            return array("iRet" => 0, "sMsg" => "");
        }
        //echo "updateGold $user_id, $cost " . PHP_EOL;
        $account = new CAccount();
        $actid = GuessExchange::PAOPAOTANG_ACT_ID;
        $type = GuessExchange::GOLD_TYPE_LOG_PAOPAOTANG;
        $update_gold_ret = $account->updateGold($user_id, $actid, $cost, $type);

        if ($cost > 0) {
            $power = new CPower();
            $power->updatePower($user_id, CPower::POWER_PAOPAO, $cost);
        }
        return $update_gold_ret;
    }

    static public function getUserNickname($user_id) {
        if (self::isTestUser($user_id)) {
            return "test" . ($user_id % 100000);
        }
        $account = new CAccount();
        $nickname = $account->getNicknameFromCache($user_id);
        //echo $nickname.PHP_EOL;
        if ($nickname == "蚂蚁会员" || $nickname == "") {
            $nickname = "蚂蚁会员" . sprintf("%03d", $user_id % 1000);
            //echo $nickname.PHP_EOL;
        }
        return $nickname;
    }

    static public function createOrderId($uid, $game_id) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $time = date('YmdHis');
        $uid = sprintf('%08s', $uid);
        $actid = sprintf('%04s', GuessExchange::PAOPAOTANG_ACT_ID);
        $random = sprintf('%06s', rand(10000, 99999));
        return $time . "_" . $uid . "_" . $actid . "_" . $game_id . "_" . $random;
    }

    static public function saveGoldFlow($user_id, $game_id, $cost) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = TPaopaoGoldFlow::getDB();
            $tableGoldFlow = TPaopaoGoldFlow::tableName();
            $actid = GuessExchange::PAOPAOTANG_ACT_ID;
            $type = GuessExchange::GOLD_TYPE_LOG_PAOPAOTANG;

            $sql = "insert into {$tableGoldFlow} (order_id,user_id,src_id,type,gold,src_ip) "
                    . "values (:order_id,:user_id,:src_id,:type,:gold,:src_ip)";
            $command = $connection->createCommand($sql);
            $orderid = self::createOrderId($user_id, $game_id);
            $command->bindParam(":order_id", $orderid);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":src_id", $actid);
            $command->bindParam(":type", $type);
            $command->bindParam(":gold", $cost);
            $src_ip = '';
            if (method_exists(Yii::$app->request, 'getUserIP')) {
                $src_ip = Yii::$app->request->getUserIP();
            }

            $command->bindParam(":src_ip", $src_ip);
            //echo "saveGoldFlow:" . $command->getSql() . PHP_EOL;
            $command->execute();

            return ['iRet' => 0, 'sMsg' => '更新成功', 'sOrder_id' => $orderid];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg, 'sOrder_id' => $orderid];
        }
        return $ret;
    }

    static public function saveGameFlow($user_id, $game_data, $game_day) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tablePaoPaoAttack = self::getTablePaoPaoAttackTableName($user_id);
            $use_gold = $game_data["use_gold"];
            $gain_gold = $game_data["gain_gold"];
            $critical_strike = $game_data["critical_strike"];
            $attack_num = $game_data["attack_num"];
            $monester_killed = $game_data["monester_killed"];
            $sql = "replace into $tablePaoPaoAttack(user_id, ctime, use_gold, gain_gold, critical_strike, attack_num, monester_killed) values(:user_id, :ctime, :use_gold, :gain_gold, :critical_strike, :attack_num, :monester_killed)";
            $command = $connection->createCommand($sql);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":ctime", $game_day);
            $command->bindParam(":use_gold", $use_gold);
            $command->bindParam(":gain_gold", $gain_gold);
            $command->bindParam(":critical_strike", $critical_strike);
            $command->bindParam(":attack_num", $attack_num);
            $command->bindParam(":monester_killed", $monester_killed);
            //echo "saveGameFlow:".$command->getSql().PHP_EOL;
            $command->execute();
            return ['iRet' => 0, 'sMsg' => '更新成功'];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function updatePaopaoConfig($config_type, $version, $config) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tablePaoPaoConfig = self::getTablePaoPaoConfigTableName();
            $sql = "replace into $tablePaoPaoConfig(config_type, version, config) values($config_type, $version, '$config')";
            $command = $connection->createCommand($sql);
            //echo "getPaopaoConfig:".$command->getSql().PHP_EOL;
            $command->execute();
            //print_r($records);
            return ['iRet' => 0, 'sMsg' => 'OK'];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function getPaopaoConfig($config_type = 0, $version = 0) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tablePaoPaoConfig = self::getTablePaoPaoConfigTableName();
            $sql = "select * from $tablePaoPaoConfig";
            if ($config_type != "") {
                $sql .= " where config_type=$config_type";
                if (\PaopaoConfig::CONFIG_TYPE_BROADCAST_GOLDTHRESHOLD != $config_type) {
                    if ($version == 0) {
                        $version = \PaopaoConfig::CONFIG_CURRENT_VERSION;
                    }
                    if ($version > 0) {
                        $sql .= " and version=" . $version;
                    }
                }
            }
            $command = $connection->createCommand($sql);
            //echo "getPaopaoConfig:".$command->getSql().PHP_EOL;
            $records = $command->queryAll();
            //print_r($records);
            return ['iRet' => 0, 'sMsg' => 'OK', "records" => $records];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function updateGoldThresholdConfig($config_type, $config, $where = '') {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tablePaoPaoConfig = self::getTablePaoPaoConfigTableName();
            $sql = "update $tablePaoPaoConfig set config='$config' where config_type=$config_type";
            if ($where != "") {
                $sql .= " and $where";
            }
            $command = $connection->createCommand($sql);
            $execute_ret = $command->execute();
            //echo date("Y-m-d H:i:s"). " updateGoldThresholdConfig:" . $command->getSql() . "  ret=$execute_ret".PHP_EOL;
            return ['iRet' => 0, 'sMsg' => '更新成功'];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function savePaopaoBroadcast($user_id, $msg_type, $msg, $data = array()) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tablePaoPaoBroadcast = self::getTablePaoPaoBroadcastTableName($user_id);
            $msg_json = json_encode(array($msg));
            $sql = "insert into $tablePaoPaoBroadcast(user_id, msg_type, msg,data) values(:user_id, :msg_type, :msg,:data)";
            $command = $connection->createCommand($sql);
            $sData = json_encode($data);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":msg_type", $msg_type);
            $command->bindParam(":msg", $msg_json);
            $command->bindParam(":data", $sData);
            //echo "savePaopaoBroadcast:" . $command->getSql() . PHP_EOL;
            $command->execute();
            return ['iRet' => 0, 'sMsg' => '更新成功'];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function saveServerStat($server_id, $timestamp, $stat) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tableServerStat = self::getTableServerStat();
            $stat_str = json_encode($stat, true);
            $sql = "replace into $tableServerStat(server_id, ctime, stat) values('$server_id', $timestamp, '$stat_str')";
            $command = $connection->createCommand($sql);
            $command->execute();
            return ['iRet' => 0, 'sMsg' => '保存成功'];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function queryServerStat($server_id, $start_timestamp, $end_timestamp) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = self::getDB();
            $tableServerStat = self::getTableServerStat();
            if ($server_id != "") {
                $sql = "select * from $tableServerStat where server_id='$server_id' and ctime>=$start_timestamp and ctime < $end_timestamp";
            } else {
                $sql = "select * from $tableServerStat where ctime>=$start_timestamp and ctime < $end_timestamp";
            }
            $command = $connection->createCommand($sql);
            $records = $command->queryAll();
            return ['iRet' => 0, 'sMsg' => '保存成功', "records" => $records];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function queryLifeNumber($user_id) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $table_name = TGuesstask::getTableName($user_id);
        $sql = "SELECT user_id FROM {$table_name}  where `user_id` = {$user_id} and `taskid` = 1 limit 1";
        try {
            $command = Yii::$app->db_log->createCommand($sql);
            $result = $command->queryAll();
            return array('iRet' => 0, 'sMsg' => "OK", 'records' => $result);
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
    }

    static public function sendLifeMsg($user_id, $title, $msg, $gold) {
        $redis = new CRedis();
        if (!$redis->hget(CRedis::H_LIVEATTENT_LIST, $user_id)) {
            $ret = self::queryLifeNumber($user_id);
            if ($ret["iRet"] != 0) {
                return array("iRet" => 99, "sMsg" => "get db error");
            }
            if (!isset($ret["records"][0])) {
                echo_var(" sendLifeMsg $user_id not life number ");
                return array("iRet" => 0, "sMsg" => "not life number");
            }
            $redis->hset(CRedis::H_LIVEATTENT_LIST, $user_id, 1);
        }

        $ret = CAlipayLive::messageSingleSendPaopao($user_id, $title, $msg, $gold);
        echo_var(" sendLifeMsg $user_id, $title, $msg, 获利：$gold ret:$ret");
    }

    static public function getProfitLossFactor($user_id) {
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $table_name = self::getTableProfitLossTableName($user_id);
        $sql = "SELECT profit_loss FROM {$table_name}  where `user_id` = {$user_id} limit 1";
        try {
            $command = Yii::$app->db_log->createCommand($sql);
            $records = $command->queryAll();
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        if (!$records || !isset($records[0])) {
            $record = false;
        } else {
            $record = $records[0];
        }
        return array("iRet" => 0, "sMsg" => "ok", "record" => $record);
    }

    static public function updateProfitLoss($user_id, $profit_loss) {
        return ['iRet' => 0, 'sMsg' => 'OK'];
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $table_name = self::getTableProfitLossTableName($user_id);
        if ($profit_loss > 30000) {
            $profit_loss = 30000;
        }

        try {
            $sql = "SELECT profit_loss FROM {$table_name}  where `user_id` = {$user_id} limit 1";
            $command = Yii::$app->db_log->createCommand($sql);
            $records = $command->queryAll();
            if (!$records || !isset($records[0])) {
                $sql = "insert into {$table_name}(user_id,profit_loss) values($user_id, $profit_loss)";
            } else {
                $old_profit_loss = intval($records[0]["profit_loss"]);
                if ($old_profit_loss >= 30000 && $profit_loss > 0) {
                    return array("iRet" => 0, "sMsg" => "ok", "result" => 1);
                }
                $profit_loss += $old_profit_loss;
                if ($profit_loss > 30000) {
                    //$profit_loss = 30000;
                }
                $sql = "update {$table_name} set profit_loss=$profit_loss  where `user_id` = {$user_id} limit 1";
            }

            //echo $sql.PHP_EOL;
            $command = Yii::$app->db_log->createCommand($sql);
            $ret = $command->execute();
            return array("iRet" => 0, "sMsg" => "ok", "result" => $ret);
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            CUtil::writeLog($func, CError::ERR_SYSTEM, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
    }

    static public function savePaopaoBigBroadcast($server_id, $msg) {
        $ret = array('iRet' => 0, 'sMsg' => 'ok');
        try {
            $connection = TPaopaoBigBroadcast::getDB();
            $table_name = TPaopaoBigBroadcast::tableName();
            $sql = "insert into $table_name(server_id, des) values(:server_id, :des)";
            $command = $connection->createCommand($sql);
            $command->bindParam(":server_id", $server_id);
            $msg_json = json_encode($msg, true);
            $command->bindParam(":des", $msg_json);
            $command->execute();
            return ['iRet' => 0, 'sMsg' => '更新成功'];
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => $sMsg];
        }
        return $ret;
    }

    static public function getPaopaoBigBroadcast($server_id, $id_from = 0) {
        try {
            $connection = TPaopaoBigBroadcast::getDB();
            $table_name = TPaopaoBigBroadcast::tableName();
            $sql = "select * from $table_name where id>:id_from and ctime>=:ctime_from and server_id != :server_id";
            $command = $connection->createCommand($sql);
            $command->bindParam(":server_id", $server_id);
            $command->bindParam(":id_from", $id_from);
            $ctime_from = date("Y-m-d H:i:s", time() - 70);
            $command->bindParam(":ctime_from", $ctime_from);
            $records = $command->queryAll();
            if (!$records) {
                $records = array();
            }
            for ($i = 0; $i < count($records); $i++) {
                $records[$i]["des"] = json_decode($records[$i]["des"], true);
            }
        } catch (\Exception $ex) {
            //error
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return array();
        }
        return $records;
    }

    static public function reConnectDb() {
        if (php_sapi_name() === 'cli') {
            echo date("Y-m-d H:i:s") . "  reConnectDb" . PHP_EOL;
        }
        try {
            if (self::$m_db_paopao)
                self::$m_db_paopao->close();
        } catch (Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
        }
        try {
            $db_paopao_config = require(__DIR__ . '/../config/db_paopao.php');
            unset($db_paopao_config["class"]);
            print_r($db_paopao_config);
            self::$m_db_paopao = new \yii\db\Connection($db_paopao_config);
            self::$m_db_paopao->open();
        } catch (Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
        }
    }

    ////////////////////////////////////////////////////////
    /////////////////////////////////////////////////////////////////////////////////////////////
    static public function getAliUserScore($user_id) {
        //return 100;
        try {
            $user_score = CAccount::getAlipayuserscore('', $user_id);
        } catch (Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            echo $sMsg . PHP_EOL;
            return false;
        }
        return $user_score;
    }

    static public function aliPointDeduct($user_id, $exchange_id) {
        //return 1;
        $reduceScore = CAccount::aliPointDeduct(GuessExchange::GOLD_EX_BENEFIT_ID_10, $exchange_id, GuessExchange::GOLD_EX_BIZTYPE, GuessExchange::GOLD_EX_SUBBIZTYPE, '', $user_id); //扣积分操作
        //echo "aliPointDeduct $exchange_id".PHP_EOL;
        return $reduceScore;
    }

    static public function aliRefundPointDeduct($user_id, $exchange_id) {
        $refundScore = 0;
        $refundScore = CAccount::aliPointRefund($user_id, $exchange_id, GuessExchange::GOLD_EX_BIZTYPE, GuessExchange::GOLD_EX_SUBBIZTYPE);
        //echo "refundScore $user_id, $exchange_id".PHP_EOL;
        $start = microtime(TRUE);
        $func = __FUNCTION__;
        $time = time();
        $tNow = date("Y-m-d H:i:s", $time);
        $sMsg = "$user_id, $exchange_id add battery fail";
        CUtil::writeLog($func, CError::ERR_DB, $sMsg, microtime(TRUE) - $start, 'error', __METHOD__);
        //self::updateExchangeLogStatus($exchange_id, GuessExchange::GOLD_PAY_LOG_STATUS_OBJ_FAIL,$user_id);
        return $refundScore;
    }

}
