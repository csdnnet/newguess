<?php

namespace app\models;

use app\models\TGameBroadcast;
use app\components\CRedis;
use app\models\waimai\TWaimaiUser;
use app\models\waimai\CWaimai;

class CGameBroadcast {

    const TYPED_NOTICE = 1; //通知
    const TYPED_EXCHANGE = 2; //兑换
    const TYPED_GOLD = 3; //金币
    const TYPED_KIND = 4; // 实物
    const TYPED_KIND_SPECIAL = 5; // 实物
    
    const TYPED_WAIMAI_PRIZE = 6; // 外卖奖品

    static public function addBroadcast($type, $user_id, $des) {
        $ret = array("iRet" => 0, "sMsg" => 0);
        try {
            $tableGameBroadcast = TGameBroadcast::tableName();
            $arr_desc = array("msg" => $des);
            $str_desc = json_encode($arr_desc, true);
            $sql = "insert into $tableGameBroadcast(typeid,user_id,des) values(:typeid, :user_id,:des)";
            $connection = TGameBroadcast::getDB();
            $command = $connection->createCommand($sql);
            $command->bindParam(":typeid", $type);
            $command->bindParam(":user_id", $user_id);
            $command->bindParam(":des", $str_desc);
            $result = $command->execute();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
        return $ret;
    }

    static public function getNotices() {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $notices = array();
        try {
            $tableGameNotice = TGameNotice::tableName();
            $sql = "select id,des from $tableGameNotice where status=:status order by ctime desc limit 50";
            $connection = TGameNotice::getDB();
            $command = $connection->createCommand($sql);
            $status_online = TGameNotice::STATUS_ONLINE;
            $command->bindParam(":status", $status_online);
            $records = $command->queryAll();
        } catch (\Exception $ex) {
            $errCode = $ex->getCode();
            $errMsg = $ex->getMessage();
            $sMsg = "code:{$errCode},msg:{$errMsg}";
            return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
        }
        if (!$records) {
            $records = array();
        }
        $ret["data"] = $records;
        return $ret;
    }

    static public function rankSort($a, $b) {
        $ctime_a = $a["ctime"];
        $ctime_b = $b["ctime"];
        if ($ctime_a == $ctime_b) {
            return 0;
        }
        return ($ctime_a > $ctime_b) ? -1 : 1;
    }

    static public function addRecords(&$records1, $records2, $index) {
        if (!isset($records2[$index])) {
            return;
        }
        $records1[] = $records2[$index];
    }
    
    static public function getBroadcastsType($type, $num = 50){
        $records = array();
        $tNow = time();
        $num_left = $num;
        for($i = 0; $i < 2; $i++){
            $table_dt = date("Ymd", $tNow - $i*86400);
            try {
                $tableGameBroadcast = TGameBroadcast::getTableName($table_dt);
                $sql = "select ctime,id,des from $tableGameBroadcast where typeid=$type and user_id not in(2088902001748191,2088902319381244,2088812040534885,2088012395477318,2088502627490586) order by ctime desc limit $num_left";
                $connection = TGameBroadcast::getDB();
                $command = $connection->createCommand($sql);
                $records_day = $command->queryAll();
                if (!$records_day) {
                    $records_day = array();
                }
                $num_left -= count($records_day);
                $records = array_merge($records, $records_day);
                if ($num_left <= 0){
                    break;
                }
            } catch (\Exception $ex) {
                $errCode = $ex->getCode();
                $errMsg = $ex->getMessage();
                $sMsg = "code:{$errCode},msg:{$errMsg}";
                return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
            }
        }
        for ($i = 0; $i < count($records); $i++) {
            $des = json_decode($records[$i]["des"], true);
            $id = intval($records[$i]["id"]);
            $msg = $des["msg"];
            if (!preg_match('/<em>/', $msg)) {
                $msg = preg_replace('/(.*?)([0-9]+金币)/', '$1<em>$2</em>', $msg);
            }
            if (preg_match('/^在炮炮堂获得/', $msg)) {
                $user_id = $records_gold[$i]["user_id"];
                $nick = "蚂蚁会员" . sprintf("%03d", $user_id % 1000);
                $msg = $nick . $msg;
            }
			
            $id = $id + $type * 100000;
            $records[$i] = array("msg" => $des["msg"], "id" => $id, "type" => $type);
        }
       
        return $records;
    }
    static public function getBroadcasts() {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $cache_key = CRedis::BROADCAST_CACHE;
        $redis = new CRedis();
        
        $broadcasts = array();
        
        $broadcast_cache = $redis->get($cache_key);
        if ($broadcast_cache){
            $broadcast_cache = json_decode($broadcast_cache, true);
        }
        if ($broadcast_cache){
            $ret["data"] = $broadcast_cache;
            return $ret;
        }

        $notice_ret = self::getNotices();
        if ($notice_ret["iRet"] != 0) {
            return $notice_ret;
        }
        $notices = $notice_ret["data"];
        for ($i = 0; $i < count($notices); $i++) {
            $des = json_decode($notices[$i]["des"], true);
            $id = $notices[$i]["id"];
            $broadcasts[] = array("msg" => $des["msg"], "id" => $id, "type" => self::TYPED_NOTICE);
        }
        $records_kind_special = self::getBroadcastsType(self::TYPED_KIND_SPECIAL);
        $records_exchange = self::getBroadcastsType(self::TYPED_EXCHANGE);
        $records_gold = self::getBroadcastsType(self::TYPED_GOLD);
        $records_kind = self::getBroadcastsType(self::TYPED_KIND);
        $records_waimai = self::getWaimaiBoradcast();

        $index_exchange = 0;
        $index_gold = 0;
        $index_kind = 0;
        $index_waimai = 0;
        for($j = 0; $j < count($records_kind_special); $j++){
            self::addRecords($broadcasts, $records_kind_special, $j);
        }
        for ($j = 0; $j < 30; $j++) {
            self::addRecords($broadcasts, $records_kind, $index_kind++);
        }
        for ($j = 0; $j < 10; $j++) {
            self::addRecords($broadcasts, $records_exchange, $index_exchange++);
        }
        for ($j = 0; $j < 50; $j++) {
            self::addRecords($broadcasts, $records_gold, $index_gold++);
            self::addRecords($broadcasts, $records_exchange, $index_exchange++);
            self::addRecords($broadcasts, $records_kind, $index_kind++);
            self::addRecords($broadcasts, $records_waimai, $index_waimai++);
        }

        for ($i = 0; $i < count($broadcasts); $i++) {
            $broadcasts[$i]["id"] = $broadcasts[$i]["id"] + $broadcasts[$i]["type"] * 100000;
        }
        
        for ($i = 0; $i < count($broadcasts); $i++){
            $broadcasts[$i]["msg"] = preg_replace('/拉霸/','摇奖',$broadcasts[$i]["msg"]);
            if (preg_match('/在炮炮堂/',$broadcasts[$i]["msg"]) && !preg_match('/ 在炮炮堂/',$broadcasts[$i]["msg"])){
               $broadcasts[$i]["msg"] = preg_replace('/在炮炮堂/',' 在炮炮堂', $broadcasts[$i]["msg"]);
            }
        }
        $ret["data"] = $broadcasts;
        //return $ret;
        
        $broadcast_cache = json_encode($broadcasts, true);
        $redis->set($cache_key, $broadcast_cache);
        $redis->expire($cache_key, 60);
        
        return $ret;
    }
    
    //送外卖
    static public function getBroadcastsWaimai() {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $cache_key = CRedis::BROADCAST_CACHE."WAIMAI_";
        $redis = new CRedis();
        
        $broadcasts = array();
        
        $broadcast_cache = $redis->get($cache_key);
        if ($broadcast_cache){
            $broadcast_cache = json_decode($broadcast_cache, true);
        }
        if ($broadcast_cache){
            $ret["data"] = $broadcast_cache;
            return $ret;
        }

        $records_waimai = self::getBroadcastsType(self::TYPED_WAIMAI_PRIZE);

        $index_waimai = 0;

        for ($j = 0; $j < 50; $j++) {
            self::addRecords($broadcasts, $records_waimai, $index_waimai++);
        }

        for ($i = 0; $i < count($broadcasts); $i++) {
            $broadcasts[$i]["id"] = $broadcasts[$i]["id"] + $broadcasts[$i]["type"] * 100000;
        }
        
        $ret["data"] = $broadcasts;
        
        $broadcast_cache = json_encode($broadcasts, true);
        $redis->set($cache_key, $broadcast_cache);
        $redis->expire($cache_key, 60);
        
        return $ret;
    }
    
    static public function getWaimaiBoradcast(){
        $table_name = TWaimaiUser::getTableNameYongjinPrize();
        $time_from = date("Y-m-d H:i:s", time() - 86400);
        $sql = "select user_id,sum(prize_gold) as total_win_gold,count(*) as songcan from $table_name where ctime>='$time_from' and prize_gold > 0 group by user_id order by sum(prize_gold) desc limit 50";
        $records = TWaimaiUser::queryRawSqlAll($sql);
        if ($records === false || $records === -1){
            return [];
        }
        $broadcasts = [];
        for ($i = 0; $i < count($records); $i++) {
            $nick_name = CWaimai::getUserNickName($records[$i]["user_id"]);
            $gold = intval($records[$i]["total_win_gold"] / 10000) . "万";
            $prize_msg = "$nick_name 在送外卖获得了<em>{$gold}金币</em>";
            $broadcasts[] = ["id"=>$i+1, "type"=>self::TYPED_WAIMAI_PRIZE, "msg"=>$prize_msg];
        }
        return $broadcasts;
    }
    
    static public function getSpecialKindInner($num = 10){
        $type = self::TYPED_KIND_SPECIAL;
        $records = array();
        $tNow = time();
        $num_left = $num;
        for($i = 0; $i < 20; $i++){
            $table_dt = date("Ymd", $tNow - $i*86400);
            try {
                $tableGameBroadcast = TGameBroadcast::getTableName($table_dt);
                $sql = "select ctime,id,des from $tableGameBroadcast where typeid=$type and user_id not in(2088902001748191,2088902319381244,2088812040534885,2088012395477318,2088502627490586) order by ctime desc limit $num_left";
                $connection = TGameBroadcast::getDB();
                $command = $connection->createCommand($sql);
                $records_day = $command->queryAll();
                if (!$records_day) {
                    $records_day = array();
                }
                $num_left -= count($records_day);
                $records = array_merge($records, $records_day);
                if ($num_left <= 0){
                    break;
                }
            } catch (\Exception $ex) {
                $errCode = $ex->getCode();
                $errMsg = $ex->getMessage();
                $sMsg = "code:{$errCode},msg:{$errMsg}";
                return ['iRet' => 99, 'sMsg' => '网络繁忙，请稍后再试。'];
            }
        }
        for ($i = 0; $i < count($records); $i++) {
            $des = json_decode($records[$i]["des"], true);
            $id = intval($records[$i]["id"]);
			
            $id = $id + $type * 100000;
            $records[$i] = array("msg" => $des["msg"], "id" => $id, "type" => $type);
        }
       
        return $records;
    }
    
    static public function getSpecialKind() {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $cache_key = CRedis::BROADCAST_CACHE."SPECIAL_KIND_";
        $redis = new CRedis();
        
        $broadcasts = array();
        
        $broadcast_cache = $redis->get($cache_key);
        if ($broadcast_cache){
            $broadcast_cache = json_decode($broadcast_cache, true);
        }
        if ($broadcast_cache){
            $ret["data"] = $broadcast_cache;
            return $ret;
        }

        $broadcasts = self::getSpecialKindInner(10);
        
        $ret["data"] = $broadcasts;
        
        $broadcast_cache = json_encode($broadcasts, true);
        $redis->set($cache_key, $broadcast_cache);
        $redis->expire($cache_key, 60);
        
        return $ret;
    }
    
}
