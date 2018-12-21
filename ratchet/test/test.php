<?php

require_once("../InitYiiEnv.php");
require_once("../PaopaoController.php");
require_once("../PaopaoMonistor.php");
require_once("../PaopaoConfig.php");
require_once("../public_func.php");
require_once("../PaopaoBroadcast.php");
require_once("../PaopaoWeb.php");

use app\controllers\PaopaoController;
use app\components\CRedis;
use app\components\CRedis_1;
use app\models\CUtil;
use app\models\CError;
use app\models\CGameRank;
use app\models\CAccount;
use app\models\CAccount_1;
use app\models\CGameBroadcast;
use app\models\TGameBroadcast;
use app\models\CGameMobile;
use app\models\CDrawPrize;
use app\models\CGameStat;
use app\models\CGameGoldMsg;
use app\models\CSigninDaily;
use app\models\CLuckyDrawPrize;
use app\models\lottery\CComeDataReport;
use app\models\CSeesaw;
use app\commands\GoldRank2Controller;
use app\models\TLotteryScrollBanner;
use app\models\lottery\CComeBroadcast;
use app\models\lottery\CLotteryUtil;
use app\models\lottery\CComeDrawPrize;
use app\models\admin\RemoteCommand;
use app\models\admin\TRemoteCommand;
use app\models\admin\MonitorWarning;
use app\models\daytask\CDaytask;
use app\models\waimai\TWaimaiUser;
use app\models\waimai\CWaimai;
use app\models\paopaotang\TPaopaoSpecial;
use app\models\TGuessExchange;
use app\models\GuessExchange;
use app\models\admin\GameWarning;
use app\models\lottery\TComeExchange;
use app\models\admin\TReportCache;
use app\models\lottery\TComeNotice;
use app\models\choujiang\CAliDrawPrize;
use app\models\choujiang\CDrawPrize2;

function getUserCount($start_timestamp, $end_timestamp) {
    $new_user_count = 0;
    $game_user_count = 0;

    for ($i = 0; $i < 10; $i++) {
        $sql = "select count(user_id) as new_user_count  from t_paopao_user_info0{$i} where ctime >='$start_timestamp' and ctime <'$end_timestamp'";
        $command = Yii::$app->db_paopao->createCommand($sql);
        $result = $command->queryOne();
        if (!$result) {
            return false;
        }
        $new_user_count += intval($result["new_user_count"]);
        usleep(1000 * 10);
    }

    for ($i = 0; $i < 100; $i++) {
        $table_name = sprintf("t_paopao_attack_log%02d", $i);
        $sql = "select count(user_id) as game_user_count  from $table_name where ctime >='$start_timestamp' and ctime <'$end_timestamp'";
        $command = Yii::$app->db_paopao->createCommand($sql);
        $result = $command->queryOne();
        if (!$result) {
            return false;
        }
        $game_user_count += intval($result["game_user_count"]);
        usleep(1000 * 10);
    }

    /*
      $old_game_user_count = 0;
      for($i = 0; $i < 10; $i++){
      $sql = "select count(user_id) as old_game_user_count  from t_paopao_user_info0{$i} where ctime <'$start_timestamp' and utime >='$start_timestamp' and utime <'$end_timestamp'";
      $command = Yii::$app->db_paopao->createCommand($sql);
      $result = $command->queryOne();
      if (!$result){
      return false;
      }
      $old_game_user_count += intval($result["old_game_user_count"]);
      usleep(1000*10);
      } */

    return array("new_user_count" => $new_user_count, "game_user_count" => $game_user_count);
}

function testBCP() {
    $paopaoBroadcast = new PaopaoBroadcast("1.1.1.1");
    for ($i = 0; $i < 10000; $i++) {
        $ret = $paopaoBroadcast->needBoradcast(3);
        echo $ret ? "1" : "0";
        echo PHP_EOL;
    }
}

function testProfitLoss() {
    //php tools.php --action setProfitLoss --user_id=2088902001748191 --profit_loss=10000
    $user_id = 2088902001748191;
    $paopaoWeb = new PaoPaoWeb("1.1.1.1");
    $paopaoWeb->user_info_map[$user_id] = array("profit_loss_factor_time" => 0);
    $ret = $paopaoWeb->updateProfitLossFactor($user_id);
    print_r($paopaoWeb->user_info_map[$user_id]);
}

function testSpecialGold() {
    //use app\models\CSigninDaily;

    $user_id = 2088902001748191;
    $ret = CSigninDaily::getSpecialDaysGold($user_id, 15);
    print_r($ret);
}

function testBigPrize() {
    $PaopaoMonistor = new PaopaoMonistor();
    for ($i = 0; $i < 10000; $i++) {
        $r = $PaopaoMonistor->isBigPrize(8);
        echo $r . PHP_EOL;
    }
}

function testCriticalStrike() {
    $PaopaoMonistor = new PaopaoMonistor();
    for ($i = 0; $i < 10000; $i++) {
        $r = $PaopaoMonistor->isCriticalStrike(1);
        echo $r . PHP_EOL;
    }
}

function testGoldRank($key) {
    $fileCache = Yii::$app->cache;
    $value = $fileCache->get($key);
    if ($value) {
        $json_gold_rank = json_decode($value, true);
        return array("iRet" => 0, "sMsg" => "OK", "data" => $json_gold_rank);
    }

    $redis = new CRedis();
    $gold_rank = $redis->get($key);
    if (!$gold_rank) {
        return array("iRet" => 0, "sMsg" => "OK", "data" => array());
    }
    $json_gold_rank = json_decode($gold_rank, true);

    $fileCache->set($key, $gold_rank, 1 * 60);
    return array("iRet" => 0, "sMsg" => "OK", "data" => $json_gold_rank);
}

function testGoldRankLike($user_id, $act_id) {
    return CGameRank::getRankLikedList($user_id, $act_id);
}

function test_rand() {
    for ($i = 0; $i < 10000; $i++) {
        $r = my_rand();
        echo $r . PHP_EOL;
    }
}

function testGen() {

    $paopaoMonistor = new PaopaoMonistor();

    my_randseed();
    for ($j = 0; $j < 1000; $j++) {
        for ($i = 0; $i < 6; $i++) {
            $monistor = $paopaoMonistor->NewMonistor(40000);
        }
    }
}

/*
  $user_id=2088902001748191;
  $user_id=2088812040534885;
  $act_id=2;
  $rank_user_id=2088812040534885;

  $rank_user_id =2088502692063773;$ret = CGameRank::isOnRank($rank_user_id);echo "$user_id  ".json_encode($ret).PHP_EOL;
  $rank_user_id =2088902001748191;$ret = CGameRank::isOnRank($rank_user_id);echo "$user_id  ".json_encode($ret).PHP_EOL;
 */

function testDb() {
    $user_id = 2088902001748191;
    $act_id = 10000;
    $rank_user_id = 2088812040534886;
    for ($i = 0; $i < 100; $i++) {
        $ret = CGameRank::goldRankLike($user_id, $act_id, $i);
        print_r($ret);
    }
}

function getNextRefresh($t) {
    $arrPoint = array(0, 22);
    $tNow = time();
    $tNow = strtotime($t);
    $tCurDate = date("Y-m-d H:i:s", $tNow);
    $hour = date("H", $tNow);
    $refesh_point = -1;
    foreach ($arrPoint as $point) {
        if ($point > $hour) {
            $refesh_point = $point;
            break;
        }
    }
    $next_refresh_date = '';
    if ($refesh_point >= 0) {
        $next_refresh_date = date("Y-m-d ", $tNow) . sprintf("%02d", $refesh_point) . ":00:00";
    } else {
        $next_refresh_date = date("Y-m-d ", $tNow + 86400) . sprintf("%02d", $arrPoint[0]) . ":00:00";
    }
    echo "now $tCurDate next $next_refresh_date" . PHP_EOL;
    $tNextTime = strtotime($next_refresh_date);
    $time_diff = $tNextTime - $tNow;
    if ($time_diff < 3) {
        $time_diff = 3;
    }
    echo "$tNow $tNextTime $time_diff" . PHP_EOL;
    return $time_diff;
}

function testBigprizeLimit() {
    $PaopaoBroadcast = new PaopaoBroadcast("1.1.1.1");
    $ret = $PaopaoBroadcast->getBigprizeLimitType(120000);
    print_r($ret);
    $ret = $PaopaoBroadcast->getBigprizeLimitType(100000);
    print_r($ret);
    $ret = $PaopaoBroadcast->getBigprizeLimitType(60000);
    print_r($ret);
    $ret = $PaopaoBroadcast->getBigprizeLimitType(50000);
    print_r($ret);
    $ret = $PaopaoBroadcast->getBigprizeLimitType(10000);
    print_r($ret);
    $ret = $PaopaoBroadcast->getBigprizeLimitType(1000);
    print_r($ret);
    $ret = $PaopaoBroadcast->getBigprizeLimitType(-1);
    print_r($ret);
}

function testBigprizeWeb() {
    $user_id = 2088902001748191;
    $returnGold = 134000;
    $user_data = array("user_id" => $user_id);

    $from = 1;
    $req_args["body"]["tid"] = 3;

    $paopaoWeb = new PaoPaoWeb("1.1.1.1");
    $monistor_id = $paopaoWeb->m_pappaoMonistor->getUniqueId(1);
    $monistor_id2 = $paopaoWeb->m_pappaoMonistor->getUniqueId(2);
    $req_args["body"]["mid"] = $monistor_id;
    $tNow = time();
    $monistor = array("type" => 8, "id" => $monistor_id, "total_gold" => 10000, "bak_total_gold" => 20000, "total_gold_normal" => 3000, "big_prize" => 1, "HP" => 1, "CTIME" => $tNow);
    $monistor2 = array("type" => 8, "id" => $monistor_id2, "total_gold" => 11000, "bak_total_gold" => 20002, "total_gold_normal" => 2000, "big_prize" => 1, "HP" => 1, "CTIME" => $tNow);
    $paopaoWeb->user_info_map[$user_id] = array(
        "profit_loss_factor" => 0,
        "profit_loss_factor_time" => 0,
        "total_gold" => 12333,
        "last_updatedb_time" => $tNow,
        "last_updategoldlog_time" => $tNow,
        "game_info_changed" => false,
        "log_changed" => false,
        "user_game_info" => array(
            "last_day_time" => $tNow,
            "arr_kill_num" => array(),
            "total_attack_num" => 0,
            "total_crticaltrike_num" => 0,
            "total_use_gold" => 0,
            "total_gain_gold" => 0
        ),
        "this_game_info" => array(
            "game_id" => "aaaaa",
            "start_time" => $tNow,
            "total_log_use_gold" => 0,
            "total_log_gain_gold" => 0,
            "total_use_gold" => 0,
            "total_gain_gold" => 0,
            "monistors" => array(
                "$tNow" => array($monistor, $monistor2)
            ), //怪物生成记录
            "arr_kill_num" => array(//本局游戏中的杀怪记录
            ),
        )
    );
    //print_r($paopaoWeb->user_info_map);
    //return;

    $ret = $paopaoWeb->onActionAttackMonistor($from, $req_args, $user_data);
    print_r($ret);
    $req_args["body"]["mid"] = $monistor_id2;
    $ret = $paopaoWeb->onActionAttackMonistor($from, $req_args, $user_data);
    print_r($ret);
}

function testHallBroadcast() {
    $ret = CGameBroadcast::getBroadcasts();
    print_r($ret);
}

function testNick() {
    $user_id = 2088512838159648;
    $ret = PaopaoController::getUserNickname($user_id);
    print_r($ret);
}

function testMobile() {
    $user_id = 2088902001748191;
    $mobile = "13717114918";
    $package = 1;
    //$ret = CGameMobile::recharge($user_id, $mobile, $package);
    //print_r($ret);
    //$ret = CGameMobile::getorderinfo("20889020017481911509464024");
    //print_r($ret);
    print_r(CGameMobile::getResult(false));
    print_r(CGameMobile::getResult(["code" => 1]));
    print_r(CGameMobile::getResult(["code" => 2001]));
    print_r(CGameMobile::getResult(["code" => 2002]));
    print_r(CGameMobile::getResult(["code" => 2003]));
    print_r(CGameMobile::getResult(["code" => 0]));
    print_r(CGameMobile::getResult(["code" => 4001]));
    print_r(CGameMobile::getResult(["code" => 1015]));
    print_r(CGameMobile::getResult(["code" => 3001]));
    print_r(CGameMobile::getResult(["code" => 1001]));
}

function testRechargeLog($user_id, $order_id, $mobile, $package, $ret_remote) {
    $ret = CGameMobile::getResult($ret_remote);
    $req_para = array(
        "user_id" => $user_id,
        "order_id" => $order_id,
        "mobile" => $mobile,
        "package" => $package
    );
    CGameMobile::saveRechargeLog($req_para, $ret_remote, $ret);
}

function test_getNonCompleteOrder() {
    $ret = CGameMobile::processRechargeOrder();
    print_r($ret);
}

function testRecharege() {
    $user_id = 2088902001748191;
    $mobile = "13717114918";
    $package = 1;
    $orderid = sprintf("%d-%d", time(), rand(1111, 9999));
    $ret = CGameMobile::recharge($user_id, $orderid, $mobile, $package);
    print_r($ret);
}

function testPushOrder() {
    $user_id = 2088902001748191;
    $mobile = "13717114918";
    $package = 1;
    $order_id = 1005;

    $record = array(
        "user_id" => $user_id,
        "order_id" => $order_id,
        "mobile" => $mobile,
        "package" => $package
    );
    $ret = CGameMobile::updateExchangeLog($record, false);
    print_r($ret);
}

function testAddPrizeLog() {
    $user_id = 2088902001748191;
    $draw_type = CDrawPrize::DRAW_PRIZE_TYPE_FREE;
    $prize_type = "1元话费";
    $benefit_id = CDrawPrize::SIGNIN_EX_BENEFIT_ID;
    $camp_id = 1;
    $obj_id = 1;
    $exchange_id = CDrawPrize::createExId($user_id, $camp_id, $obj_id);
    $status = 2;
    $needscore = 10;
    $ret = CDrawPrize::addDrawPrizeLog($user_id, $draw_type, $prize_type, $status, $needscore, $exchange_id);
    print_r($ret);
}

function testGetPrizeLog() {
    $user_id = 2088902001748191;
    $draw_type = CDrawPrize::DRAW_PRIZE_TYPE_FREE;
    $ret = CDrawPrize::getDrawPrizeLog($user_id, $draw_type);
    print_r($ret);
}

function testRecharege2() {
    $user_id = 2088902001748191;
    $exchange_id = 23572;
    $recv_name = "chaos";
    $recv_email = "99918210@qq.com";
    $recv_phone = "13717114918";
    $ret = CDrawPrize::recharge($user_id, $exchange_id, $recv_name, $recv_email, $recv_phone);
    print_r($ret);
}

function getTodayDrawprizeNum() {
    $redis = new CRedis();
    $key = "game_draw_num_" . date("Ymd");
    $game_draw_num = $redis->get($key);
    if (!$game_draw_num) {
        return 0;
    }
    return intval($game_draw_num);
}

function addTodayDrawprizeNum() {
    $redis = new CRedis();
    $key = "game_draw_num_" . date("Ymd");
    $redis->incr($key);
}

function testGoldMsgAdd() {
    $user_id = 2088902001748191;
    $title = "问题反馈";
    $content = "问题反馈获得金币5000";
    $ret = CGameGoldMsg::addMsg($user_id, $title, $content);
    print_r($ret);
}

function testGetUnreadMsg() {
    $user_id = 2088902001748191;
    $ret = CGameGoldMsg::getUnreadMsg($user_id);
    print_r($ret);
}

function testSetMsgRead() {
    $user_id = 2088902001748191;
    $id = 2;
    $ret = CGameGoldMsg::setMsgRead($user_id, $id);
    print_r($ret);
}

function testDrawPlus() {
    $user_id = 2088812040534885;
    $ret = CDrawPrize::getDrawNumToday($user_id);
    //print_r($ret);
    //$ret = CDrawPrize::addFreePlus($user_id, 4);
    //print_r($ret);
    //$ret = CDrawPrize::getFreePlusNum($user_id);
    //print_r($ret);
    //$ret = CDrawPrize::drawPrize($user_id);
    print_r($ret);
}

function drawAPrize() {
    $user_id = 2088902001748191;
    $draw_type = CDrawPrize::DRAW_PRIZE_TYPE_SCORE;
    $ret = CDrawPrize::drawPrize($user_id, $draw_type);
    print_r($ret);
}

function testKind() {
    $user_id = 2088902001748191;
    $exchange_id = 32662;
    $recv_name = "chaos";
    $recv_email = "99918210@qq.com";
    $recv_phone = "13717114918";
    $address = "地幔";
    $ret = CDrawPrize::getKindPrize($user_id, $exchange_id, $recv_name, $recv_email, $recv_phone, $address);
    print_r($ret);
}

function testaddStat() {
    $user_id = 2088902001748191;
    $ret = CGameStat::addStatUVPV(CGameStat::GAME_ID_SIGNIN, $user_id);
    print_r($ret);
}

function testParseStat() {
    $ret = CGameStat::saveLogfile2Db();
    print_r($ret);
}

function testSigninDaily() {
    $user_id = 2088012395477318;
    $user_id = 2088902001748191;
    $ret = CSigninDaily::SigninStatus($user_id);
    print_r($ret);
}

function testLuckyDrawPrize() {
    $user_id = 2088902001748191;
    /* $exchange_id = 34606;
      $recv_name="chaos";
      $recv_email="99918210@qq.com";
      $recv_phone = "13717114918";
      $recv_address = "地幔";
      $ret = CLuckyDrawPrize::getKindPrize($user_id, $exchange_id, $recv_name, $recv_email, $recv_phone, $recv_address);
      print_r($ret);
      return; */
    $ret = CLuckyDrawPrize::querygold($user_id);
    print_r($ret);
    $ret = CLuckyDrawPrize::drawPrize($user_id);
    print_r($ret);
    $ret = CLuckyDrawPrize::querygold($user_id);
    print_r($ret);
}

function testSavePaopaoBigBroadcast() {
    $total_get_gold = 80000;
    $user_id = 2088902001748191;
    $attack_big_prize_msg = "chaos2life击杀<img src=\"/img/paopaotang/monster8.png\" alt=\"\" />得到${total_get_gold}金币！";
    $ret = PaopaoController::savePaopaoBigBroadcast("1.1.1.1", ["msg" => $attack_big_prize_msg, "user_id" => $user_id, "return_gold" => $total_get_gold]);
    print_r($ret);
}

function testGetPaopaoBigBroadcast() {
    $ret = PaopaoController::getPaopaoBigBroadcast("1.1.1.21", 1);
    print_r($ret);
}

function testReg() {
    $a = '{"f":"actionGameguess","r":"0","rd":"{"iRet":0,"sMsg":"ok","userid":"2088712009888700,2088712009888701"}","t":0.052519798278809}';

    for ($i = 0; $i < 2000000; $i++) {
        //$user_ids = preg_replace('/.*userid":"([^"]+).*/','$1',$a);
        preg_match_all('/.*?userid\":\"(.*?)\".*?/', $a, $m);
    }
}

function testCreateTableUser() {
    for ($i = 0; $i < 100; $i++) {
        $sql_create = "CREATE TABLE  IF NOT EXISTS `t_user" . sprintf("%02d", $i) . "` (";
        $sql_create .= <<<EOT
  `user_id` bigint(20) NOT NULL COMMENT '用户uid',
  `nickname` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL COMMENT '用户昵称',
  `avatar` varchar(400) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL COMMENT '用户头像',
  `user_type` varchar(2) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `user_status` varchar(2) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `is_certified` varchar(1) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `province` varchar(20) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL COMMENT '省份',
  `city` varchar(20) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL COMMENT '城市',
  `is_student_certified` varchar(1) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL COMMENT '是否学生',
  `gender` varchar(10) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL COMMENT '性别',
  `is_check_user` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '是否授权查看用户信息',
  `is_check_ant` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT '是否授权查看用户积分',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '记录生成时刻',
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '记录更新时刻',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COMMENT='用户信息表';
EOT;
        echo $sql_create . PHP_EOL;
    }
}

function testInsertIntoUser() {
    for ($i = 0; $i < 100; $i++) {
        $sql_insert = sprintf("replace into `t_user%02d` select * from t_user where user_id%%100=%d;", $i, $i);
        echo $sql_insert . PHP_EOL;
    }
}

function testCreateUsercount() {
    for ($i = 0; $i < 100; $i++) {
        $sql_create = "CREATE TABLE  IF NOT EXISTS `t_user_account_new" . sprintf("%02d", $i) . "` (";
        $sql_create .= <<<EOT
  `user_id` bigint(20) NOT NULL,
  `gold` int(11) unsigned NOT NULL DEFAULT '0',
  `ctime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `utime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=latin1;
EOT;
        echo $sql_create . PHP_EOL;
    }
}

function testInsertIntoUsercount() {
    for ($i = 0; $i < 100; $i++) {
        for ($j = 0; $j < 10; $j++) {
            $sql_insert = sprintf("replace into `t_user_account_new%02d` select * from t_user_account%02d where user_id%%100=%d;", $i, $j, $i);
            echo $sql_insert . PHP_EOL;
        }
    }
}

function testSeesawBet() {
    $user_id = 2088902001748191;

    $ret = CSeesaw::actionGetGameStatus($user_id);


    $round_id = $ret["data"]["game_info"]["round_id"];
    $bet_step = $ret["data"]["game_info"]["bet_step"];
    $bet_gold = 100;
    echo "$round_id  $bet_step" . PHP_EOL;
    $ret = CSeesaw::actionUserBet($user_id, $round_id, $bet_step, "left", $bet_gold);
    $ret = CSeesaw::actionUserBet($user_id, $round_id, $bet_step, "right", $bet_gold);
    print_r($ret);
}

function testSeesawFeed() {
    $user_id = 2088902001748191;
    $round_id = 23;
    $bet_side = "left";
    $ret = CSeesaw::actionUserFeedPet($user_id, $round_id, $bet_side);
    $bet_side = "right";
    $ret = CSeesaw::actionUserFeedPet($user_id, $round_id, $bet_side);
    print_r($ret);
}

function testSeesawSendPrize() {
    $ret = CSeesaw::gameEndRound();
    print_r($ret);
}

function testRoundEnd() {
    $game_round_info = CSeesaw::dbGetNeedPrizeRound();
    if ($game_round_info === false) {
        return false;
    }
    if (!$game_round_info) {
        return true;
    }
    $ret = CSeesaw::gameEndRound($game_round_info);
    print_r($ret);
}

function testRoundLong() {
    $i = 0;
    print $i . ",";
    $i += 1;
    print $i . ",";
    $i += 10;
    print $i . ",";
    $i += 5;
    print $i . ",";
    $i += 10;
    print $i . ",";
    $i += 5;
    print $i . ",";
    $i += 10;
    print $i . ",";
    $i += 5;
    print $i . ",";
    $i += 15;
    print $i . ",";
    $i += 10;
    print $i . ",";
    $i += 0;
}

function testSeesaw() {
    $user_id = 2088902001748191;
    for ($i = 0; $i < 1000; $i++) {
        //$ret = CSeesaw::dbGetRoundInfo();
        $ret = CSeesaw::actionGetGameStatus($user_id);
        echo json_encode($ret["data"]["game_info"], true) . PHP_EOL;
        sleep(1);
        continue;

        $round_id = $ret["data"]["game_info"]["round_id"];
        $cur_step = $ret["data"]["game_info"]["current_step"];
        $bet_step = $ret["data"]["game_info"]["bet_step"];
        $pets_left = $ret["data"]["game_info"]["pets_left"];
        $left_time = $ret["data"]["game_info"]["left_time"];

        echo "round_id=$round_id  cur_step=$cur_step bet_step=$bet_step left_time=$left_time " . json_encode($pets_left) . PHP_EOL;
        if (0 && in_array($cur_step, [8])) {
            //$ret = CSeesaw::actionUserBet($user_id, $round_id, $bet_step, "left", 100);
            $ret = CSeesaw::actionUserFeedPet($user_id, $round_id, "left");
            echo "feed  " . $ret["iRet"] . "  " . $ret["sMsg"] . PHP_EOL;
            $ret = CSeesaw::actionUserFeedPet($user_id, $round_id, "right");
            echo "feed  " . $ret["iRet"] . "  " . $ret["sMsg"] . PHP_EOL;
        }
        sleep(1);
    }
}

function testWinnerSide() {
    $round_id = 1764;
    $round_info = CSeesaw::dbGetRoundInfo($round_id);

    $pets_info = CSeesaw::gameCalcPetWeight($round_info);
    print_r($pets_info);
    $winner_side = CSeesaw::gameGetWinnerSide($round_info, $pets_info);
    echo $winner_side . PHP_EOL;
}

function testFeedNum() {
    $round_info = [
        "feed_left_1" => 900,
        "feed_left_2" => 1000,
        "feed_left_3" => 600,
    ];
    for ($i = 0; $i < 1000; $i++) {
        $pet_id = CSeesaw::getPetId($round_info, "left");
        $round_info["feed_left_{$pet_id}"] ++;
        echo ($i + 1) . "\t" . $round_info["feed_left_1"] . "\t" . $round_info["feed_left_2"] . "\t" . $round_info["feed_left_3"] . PHP_EOL;
    }
}

function testNewRound() {
    $round_id = 2812;
    $round_info = CSeesaw::dbGetRoundInfo($round_id);
    print_r($round_info);
    //$ret = CSeesaw::gameEndRound($round_info);
//print_r($ret);
    exit;
    $round_info = CSeesaw::gameRetClientRoundInfo(0, $round_info);
    print_r($round_info);
    return;
    $ret = CSeesaw::gameCalcPetWeight($round_info);
    print_r($ret);
    exit;

    CSeesaw::gameUpdateNextRoundConfig($round_info);
    $next_round_info = CSeesaw::dbGetRoundInfo($round_id + 1);
    print_r($next_round_info);
}

function testNeedRound() {
    for ($i = 0; $i < 1000; $i++) {
        $round_info = CSeesaw::dbGetNeedPrizeRound();
        if (!$round_info) {
            sleep(1);
            continue;
        }
        $ret = CSeesaw::gameRetClientRoundInfo(0, $round_info);
        $round_id = $ret["game_info"]["round_id"];
        $cur_step = $ret["game_info"]["current_step"];
        $bet_step = $ret["game_info"]["bet_step"];
        $pets_left = $ret["game_info"]["pets_left"];
        $left_time = $ret["game_info"]["left_time"];
        $winner_side = $ret["game_info"]["winner_side"];

        echo "round_id=$round_id  cur_step=$cur_step bet_step=$bet_step left_time=$left_time winner_side=$winner_side" . json_encode($pets_left) . PHP_EOL;
        sleep(1);
    }
}

function testComeDrawPrize2($type = 1) {
    for ($i = 0; $i < 10000; $i++) {
        $ret = CComeDrawPrize::drawAPrize($type);
        if (!$ret) {
            echo "0" . PHP_EOL;
        } else {
            echo json_encode($ret) . PHP_EOL;
        }
    }
}

function dbGetAllBetUsers($round_info) {
    $round_id = $round_info["round_id"];
    $round_start_time = $round_info["round_start_time"];
    try {
        $table_name = CSeesaw::dbGetUserBetLogTableName($round_start_time);
        $sql = "select * from $table_name where round_id=:round_id";
        $connection = CSeesaw::dbGetDb();
        $command = $connection->createCommand($sql);
        $command->bindParam(":round_id", $round_id);
        $records = $command->queryAll();
        return $records;
    } catch (\Exception $ex) {
        $errCode = $ex->getCode();
        $errMsg = $ex->getMessage();
        $sMsg = "code:{$errCode},msg:{$errMsg}";
        echo $sMsg . PHP_EOL;
        return false;
    }
}

function testUserWinGold($round_id) {
    $round_info = CSeesaw::dbGetRoundInfo($round_id);

    $bet_users = dbGetAllBetUsers($round_info);
    for ($i = 0; $i < count($bet_users); $i++) {
        $user_id = $bet_users[$i]["user_id"];
        $ret = CSeesaw::gameRetClientRoundInfo($user_id, $round_info);
        echo "$user_id {$ret["user_info"]["win_total_gold"]}  {$bet_users[$i]["win_gold"]}" . PHP_EOL;
    }
}

function testGoldRank2($user_id, $act_id) {
    return CGameRank::getGoldRank($act_id, $user_id);
}

function testGenPets() {
    for ($i = 0; $i < 1000; $i++) {
        $pets = CSeesaw::gameGenRoundPets();
        $left_1 = $pets["pets_left"][0];
        $left_2 = $pets["pets_left"][1];
        $left_3 = $pets["pets_left"][2];
        $right_1 = $pets["pets_right"][0];
        $right_2 = $pets["pets_right"][1];
        $right_3 = $pets["pets_right"][2];
        echo "$left_1 $left_2 $left_3      $right_1 $right_2 $right_3 \t" . ($left_1 + $left_2) . "\t" . ($right_1 + $right_2) . "\t" . ($left_1 + $left_2 + $left_3) . "\t" . ($right_1 + $right_2 + $right_3) . PHP_EOL;
    }
}

function testComeReport2() {
    $t = strtotime("2018-01-01 00:00:00");
    while ($t < time()) {
        $ret = CComeDataReport::genDatReport($t);
        $t += 86400;
        print_r($ret);
    }
}

function testComeLiucun() {
    CComeDataReport::updateLiucun(time() - 86400);
}

function testReplaceNick($nick) {
    $origin_nick = $nick;
    $len = mb_strlen($nick);
    if ($len <= 0) {
        return "";
    }
    if ($len == 1) {
        $nick .= "**";
    } else if ($len == 2) {
        $nick = mb_substr($nick, 0, 1) . "**";
    } else if ($len == 3) {
        $nick = mb_substr($nick, 0, 1) . "**" . mb_substr($nick, 2, 1);
    } else {
        $left_len = intval($len / 2) - 1;
        $nick = mb_substr($nick, 0, $left_len) . "**" . mb_substr($nick, $left_len + 2);
    }
    echo $nick . "  " . $origin_nick . PHP_EOL;
}

function testNewRedis() {
    $key = "test_chaos";
    $redis = new CRedis_1();
    $redis->set($key, 100);
    $redis->incr($key);
    echo $redis->get($key);
}

function testGenBroadcast() {
    //CComeBroadcast::command_genBroadcasts();return;
    $ret = CComeBroadcast::action_getBroadcasts();
    print_r($ret);
}

function testRedis() {
    $redis = new CRedis_1();
    $redis_queue_name = CLotteryUtil::getRedisKey("888_prize");
    $redis->del($redis_queue_name);
    return;

    $user_id = 2088902001748191;
    while (1) {
        CLotteryUtil::pushRedisQueue("broadcast", ["user_id" => $user_id, "prize_id" => 45021, "time" => date("Y-m-d H:i:s")], 50);
        $values = CLotteryUtil::getQueueValues("broadcast", 0, 1);
        print_r($values);
        sleep(1);
    }
    //print_r($values);
}

function moveAccountCount() {
    for ($i = 0; $i < 100; $i++) {
        $sql_get = sprintf("select user_id from t_user_account_new%02d where ctime>='2018-01-27'", $i);
        $user_ids = CLotteryUtil::getRecordsRawSql($sql_get, Yii::$app->db_act);
        //echo $sql_get.PHP_EOL;
        //echo count($user_ids).PHP_EOL;

        if (count($user_ids) <= 0) {
            continue;
        }
        $ids = [];
        for ($k = 0; $k < count($user_ids); $k++) {
            $ids[] = $user_ids[$k]["user_id"];
        }
        $sql_insert = sprintf("insert ignore into t_user_account_new%02d(user_id) values(%s)", $i, join("),(", $ids));
        echo $sql_insert . ";" . PHP_EOL;
    }
}

function testRedisPop() {
    $queue_name = CComeDataReport::UVPV_QUEUE_NAME;
    for ($i = 1; $i <= 10; $i++) {
        CComeDataReport::addPv($i);
    }
    $pops = CLotteryUtil::popMuiltiRedisQuueuValues($queue_name, 5);
    print_r($pops);
    $pops = CLotteryUtil::popMuiltiRedisQuueuValues($queue_name, 5);
    print_r($pops);
    $pops = CLotteryUtil::popMuiltiRedisQuueuValues($queue_name, 5);
    print_r($pops);
}

function testRedisSave() {
    $queue_name = CComeDataReport::UVPV_QUEUE_NAME;
    for ($i = 1; $i <= 1000; $i++) {
        CComeDataReport::addPv($i);
    }
    CComeDataReport::savePvDataToFile();
}

function testLotteryNew() {
    $user_id = 2088902001748191;
    //CComeDrawPrize::addPrizeHistory($user_id,45019);
    //echo "aaa".PHP_EOL;
    //CComeDrawPrize::addPrizeHistory($user_id,45020);
    //echo "bbb".PHP_EOL;
    $ret = CComeDrawPrize::getUserPrizeHistory($user_id);
    print_r($ret);
}

function testRemoteCommand() {
    //TRemoteCommand::addCommandResult(["command"=>"ls -lth", "server_ip"=>"*", "ctime"=>"2018-01-29 23:47:30","result"=>["116.62.173.110"=>["aaaa","bbbbb","cccc"],"116.62.173.111"=>["fff","bbbaaabb","ccctrarc"]]]);
    //$records = TRemoteCommand::queryCommands(["start_tm"=>"2018-01-29 00:00:00","end_tm"=>"2018-01-30 23:00:00"]);
    //print_r($records);
    $ret = RemoteCommand::action_execRemoteCommand("172.16.79.20,172.16.79.18", "ls -lth");
    print_r($ret);
}

function testWarning() {
    $MonitorWarning = new MonitorWarning();
    $MonitorWarning->checkWarning();
}

function testComeDrawPrize() {
    for ($i = 0; $i < 10000; $i++) {
        $user_id = 10000 + $i;
        if (rand() % 5 < 3) {
            continue;
        }
        $ret = CComeDrawPrize::action_userDrawPrize($user_id);
        print_r($ret);
    }
}

function testDatareprotPv($date) {
    for ($i = 0; $i < 10000; $i++) {
        $user_id = 10000 + $i;
        if (rand() % 5 < 3) {
            continue;
        }
        $rand = rand(1, 5);
        for ($j = 0; $j < $rand; $j++) {
            echo $user_id . " " . (strtotime($date) + rand(10, 86400 - 1)) . PHP_EOL;
        }
    }
}

function testDatareprotLiucun() {
    CComeDataReport::getPrizeLiucunAll();
}

function testDayTask() {
    $user_id = 2088902001748191;
    $task = new CDaytask();
    $taskid = 4;
    $ret = $task->getTask($user_id, $taskid);
    print_r($ret);

    $ret = $task->doTask($user_id, $taskid);
    print_r($ret);

    $ret = $task->getTaskaward($user_id, $taskid);
    print_r($ret);
}

function testDatareprot($date) {
    $time = strtotime($date . " 00:00:00");
    CComeDataReport::genDayReport($time);
}

function testWaimai() {
    $user_id = 2088902001748191;
    $ret = CWaimai::action_LingquBattery($user_id);
    print_r($ret);
    return;
    $ret = CWaimai::action_UseBattery($user_id, ["perfect" => 1]);
    print_r($ret);

    //$ret = CWaimai::action_ScoreBattery($user_id);
    //print_r($ret);
    //$ret = CWaimai::action_DrawPrize($user_id);
    //print_r($ret);
    //$ret = CWaimai::action_ReportStatus($user_id, 5);
    //print_r($ret);
    //$ret = CGameBroadcast::getBroadcastsWaimai();
    //print_r($ret);
}

function testPaopaoSpecial() {
    $user_id = 2088902001748190;
    //$ret = TPaopaoSpecial::addSpecialRecord($user_id, ["prize_type"=>TPaopaoSpecial::TYPE_MONISTER_8, "win_gold"=>rand(1000,3000)]);
    $ret = TPaopaoSpecial::getSpecialPrize(true);
    print_r($ret);
}

function testWaimaiReport() {
    $ret = TWaimaiUser::genWaimaiTongji();
    $ret = TWaimaiUser::getWaimaiTongji(20180312);
    print_r($ret);
}

function testYongjinPrize() {
    $user_id = 2088902001748191;
    //$ret = CWaimai::action_DrawPrize($user_id);
    $ret = CWaimai::getWaimaiYongjinPrizes(true);
    print_r($ret);
}

function testWaimaiDrawPrize($type = 1) {
    for ($i = 0; $i < 100 * 10000; $i++) {
        $ret = CWaimai::drawAPrize($type);
        if (!$ret) {
            echo "0" . PHP_EOL;
        } else {
            echo json_encode($ret) . PHP_EOL;
        }
    }
}

function testGenRoundPets() {
    $result = [];
    for ($i = 0; $i < 10000; $i++) {
        $pets = CSeesaw::gameGenRoundPets();
        $left = $pets["pets_left"][0] + $pets["pets_left"][1] + $pets["pets_left"][2];
        $right = $pets["pets_right"][0] + $pets["pets_right"][1] + $pets["pets_right"][2];
        if ($left > $right) {
            $res = 1;
        } else {
            $res = -1;
        }
        $result[$res] ++;
    }
    print_r($result);
}

function actionGetroundpet() {
    $result = [];
    $total_left_weight3 = 0;
    $total_right_weight3 = 0;
    for ($i = 0; $i < 100000; $i++) {
        $petsArr = CSeesaw::gameGenRoundPets();
        $leftpets = $petsArr['pets_left'];
        $rightpets = $petsArr['pets_right'];
        for ($j = 0; $j < 3; $j++) {
            $total_left_weight3 += $leftpets[$j];
            $total_right_weight3 += $rightpets[$j];
        }
        if ($total_left_weight3 > $total_right_weight3) {
            $res = 1;
        } else {
            $res = -1;
        }
        $result[$res] ++;
    }
    print_r($result);
}

function randSplit($num, $split_num) {
    $pets = [1, 1, 1];
    $num -= 3;
    while ($num > 0) {
        for ($i = 0; $i < count($pets); $i++) {
            if ($pets[$i] >= 6) {
                continue;
            }
            $rand = rand(0, 1);
            if ($rand <= 0) {
                continue;
            }
            $pets[$i] += $rand;
            $num -= $rand;
            if ($num <= 0) {
                break;
            }
        }
    }
    return $pets;
}

function genSeesawPets() {
    $total_num = rand(6, 12);
    $split_num = 3;
    $pets[0] = randSplit($total_num, $split_num);
    $pets[1] = randSplit($total_num, $split_num);
    $win_side = rand(0, 9999) % 2;
    for ($i = count($pets[$win_side]) - 1; $i >= 0; $i--) {
        if ($pets[$win_side][$i] < 6) {
            $pets[$win_side][$i] += rand(1, 6 - $pets[$win_side][$i]);
            break;
        }
    }
    return ["pets_left" => $pets[0], "pets_right" => $pets[1]];
}

function testGenSeesawPets() {
    for ($i = 0; $i < 1000; $i++) {
        $ret = genSeesawPets();
        printf("%s      %s\n", join(",", $ret["pets_left"]), join(",", $ret["pets_right"]));
    }
}

function testCreateGuessTable() {
    for ($i = 0; $i < TGuessExchange::GUESS_EXCHANGE_TABLE_NUM; $i++) {
        TGuessExchange::getTableName($i);
    }
}

function insertNewGuessExchange() {
    for ($i = 0; $i < TGuessExchange::GUESS_EXCHANGE_TABLE_NUM; $i++) {
        $table = TGuessExchange::getTableName($i);
        echo "replace into $table select * from t_guess_exchange_log where user_id%100=$i;\n";
    }
}

function testAddNewUser() {
    for ($i = 1; $i <= 2000; $i++) {
        $sql = sprintf("replace into t_user_account_new%02d(user_id, gold) values(%d, %d);", $i % 100, $i + 1000000000000000, 1000000);
        echo $sql . PHP_EOL;
    }
}

function testDrawPrize($type = 1, $num = 1000000) {
    for ($i = 0; $i < $num; $i++) {
        $ret = CDrawPrize::drawAPrize($type);
        if (!$ret) {
            echo "0" . PHP_EOL;
        } else {
            echo json_encode($ret) . PHP_EOL;
        }
    }
}

function testLuckyDrawAPrize($num = 1000000) {
    for ($i = 0; $i < $num; $i++) {
        $ret = CLuckyDrawPrize::drawAPrize();
        if (!$ret) {
            echo "0" . PHP_EOL;
        } else {
            echo json_encode($ret) . PHP_EOL;
        }
    }
}

function testyj() {
    $today_yongjin_prize = 0;
    $ratio = CWaimai::PRIZE_YONGJIN_RATIO;

    $ratio *= 100000;
    $prize_num = mt_rand(1, 10000000);
    //echo "ratio=$ratio prize_num=$prize_num".PHP_EOL;
    if ($ratio < $prize_num) {
        return 0;
    }
    $prize_gold = rand(CWaimai::PRIZE_YONGJIN_GOLD_LOWLIMIT, CWaimai::PRIZE_YONGJIN_GOLD_HIGHLIMIT) * 10000;
    if ($today_yongjin_prize + $prize_gold > CWaimai::PRIZE_YONGJIN_GOLD_DAILY_MAX) {
        $prize_gold = CWaimai::PRIZE_YONGJIN_GOLD_DAILY_MAX - $today_yongjin_prize;
        if ($prize_gold < 0) {
            $prize_gold = 0;
        }
    }
    return $prize_gold;
}

function returnFailChangeTime() {
    $user_ids = [
    ];
    $redis = new CRedis();
    for ($i = 0; $i < count($user_ids); $i++) {
        $user_id = $user_ids[$i];
        $key = "monthexchange_phone_" . $user_id;
        $val = $redis->get($key);
        if ($val <= 0)
            continue;
        echo "$user_id $key $val" . PHP_EOL;
        $redis->decr($key);
        $val = $redis->get($key);
        echo "$user_id $key $val" . PHP_EOL;
    }
}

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

function send25RedisErrorUserGoldInner($user_info) {
    $user_id = $user_info["user_id"];
    $sql = "update t_waimai_25_redis_error_send set status=1 where user_id=" . $user_info["user_id"];
    $result = CLotteryUtil::execRawSql(Yii::$app->db_log, $sql);
    if ($result === false || $result <= 0) {
        return false;
    }
    $send_gold = $user_info["game"] * 1000;
    echo $user_info["user_id"] . "  " . $user_info["game"] . "  " . $send_gold . PHP_EOL;
    $title = "获得{$send_gold}金币";
    $ret = addGoldAndMsg($user_id, $title, "幸运送外卖成功奖励", $send_gold);
    echo "$user_id addGoldAndMsg $ret" . PHP_EOL;
}

function send25RedisErrorUserGold() {
    $sql_get = "select user_id,game from t_waimai_25_redis_error_send where status=0";
    $user_infos = CLotteryUtil::getRecordsRawSql($sql_get, Yii::$app->db_log);
    print_r($user_infos);
    for ($i = 0; $i < count($user_infos); $i++) {
        send25RedisErrorUserGoldInner($user_infos[$i]);
    }
}

function testGameWarning() {
    $game_warning = new GameWarning();
    $game_warning->checkWarning();
}

function clearLotteryDrawNum() {
    $user_ids = [2088812040534885, 2088902001748191, 2088902319381244, 2088012395477318, 2088722639229347, 2088902180166980, 2088502627490586, 2088702882514764, 2088902893315071,
        2088002096293610, 2088502627490586, 2088802751507393];
    //$user_ids = [2088902001748191];
    $redis = new CRedis_1();
    for ($i = 0; $i < count($user_ids); $i++) {
        $user_id = $user_ids[$i];
        $key = CComeDrawPrize::getDrawNumRedisKey($user_id, time());
        echo "$user_id  " . $redis->get($key) . PHP_EOL;
        $redis->set($key, 0);
    }
}

function getLotteryDrawNum() {
    $user_ids = [2088812040534885, 2088902001748191, 2088902319381244, 2088012395477318, 2088722639229347, 2088902180166980,
        2088502627490586, 2088702882514764, 2088902893315071, 2088002096293610, 2088502627490586, 2088002100571484, 2088802751507393];
    $redis = new CRedis_1();
    for ($i = 0; $i < count($user_ids); $i++) {
        $user_id = $user_ids[$i];
        $ret = CComeDrawPrize::getUserDrawNumToday($user_id);
        echo "$user_id :" . PHP_EOL;
        print_r($ret);
    }
}

function clearLotteryBoradcast() {
    $prizes = CLotteryUtil::getQueueValues(CComeBroadcast::BROADCAST_QUEUE_NAME, 0, CComeBroadcast::MAX_BROADCAST_QUEUE_LEN - 1);
    print_r($prizes);
    if (count($prizes) > 0) {
        CLotteryUtil::popMuiltiRedisQuueuValues(CComeBroadcast::BROADCAST_QUEUE_NAME, count($prizes));
    }
    $prizes = CLotteryUtil::getQueueValues(CComeBroadcast::BROADCAST_QUEUE_NAME, 0, CComeBroadcast::MAX_BROADCAST_QUEUE_LEN - 1);
    print_r($prizes);
}

function getLotteryDrawPrizeNum() {
    $time = time();
    $date = date("Y-m-d", $time);
    for ($i = 0; $i < TComeExchange::TABLE_NUM; $i++) {
        $table_name = TComeExchange::getTableName($i, time());
        $sql = sprintf("select user_id,prize_id from %s where ctime>='%s 00:00:00'", $table_name, $date);
        $records = CLotteryUtil::getRecordsRawSql($sql);
        for ($j = 0; $j < count($records); $j++) {
            $record = $records[$j];
            $user_id = $record["user_id"];
            $prize_id = $record["prize_id"];
            echo "$user_id $prize_id" . PHP_EOL;
        }
    }
    $sql = sprintf("select * from t_come_user_kind_prize where ctime>='%s 00:00:00'", $date);
    $records = CLotteryUtil::getRecordsRawSql($sql);
    for ($j = 0; $j < count($records); $j++) {
        $record = $records[$j];
        $user_id = $record["user_id"];
        $prize_id = $record["prize_id"];
        echo "$user_id $prize_id" . PHP_EOL;
    }
}

function testComeReport() {
    $time = time();
    $ret = CComeDataReport::genDayReport($time);
    print_r($ret);
    $records = CComeDataReport::getStatisticAll();
    print_r($records);
}

function testGetFailMobileLog() {
    $date_from = "2018-04-01";
    for ($i = 0; $i < 100; $i++) {
        $sql = sprintf("select * from t_guess_exchange_log_%02d where obj_id=24 and status=103 and ctime>='%s'", $i, $date_from);
        $records = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_act);
        for ($t = 0; $t < count($records); $t++) {
            printf("%d %s %s %d %s\n", $records[$t]["user_id"], $records[$t]["recv_name"], $records[$t]["recv_phone"], $records[$t]["exchange_id"], $records[$t]["ctime"]);
        }
    }
}

function updateGold($user_id, $cost) {
    return "$user_id, $cost" . PHP_EOL;
    $account = new CAccount();
    $actid = GuessExchange::ADMIN_ACT_ID;
    $type = GuessExchange::GOLD_TYPE_LOG_ADMIN_ADD;
    //$update_gold_ret = $account->updateGold($user_id, $actid, $cost, $type);
    return $update_gold_ret;
}

function checkBackFailMobile($date_from) {
    $date_end = date("Y-m-d H:i:s", time() - 86400);
    $sql = "select * from t_mobile_recharge_push where ctime>='$date_from'";
    $records_push = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_log);
    $push_states = [];
    for ($i = 0; $i < count($records_push); $i++) {
        $record_push = $records_push[$i];
        $record_push["order"] = json_decode($record_push["order"], true);
        $exchange_id = $record_push["order"]["orderid"];
        $mobile = $record_push["order"]["mobile"];
        $push_states["{$mobile}_{$exchange_id}"] = $record_push["order"]["state"];
    }
    unset($records_push);

    $sql = "select * from t_mobile_recharge_log where ctime>='$date_from' and ctime<'$date_end'";
    $records_log = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_log);
    $fail_records = [];
    for ($i = 0; $i < count($records_log); $i++) {
        $record_log = $records_log[$i];
        $exchange_id = $record_log["order_id"];
        $mobile = $record_log["mobile"];
        $key = "{$mobile}_{$exchange_id}";
        if (isset($push_states[$key]) && $push_states[$key] == 1) {
            continue;
        }
        $fail_records[] = $record_log;
    }
    //unset($push_states);
    unset($records_log);
    $records_exchange_state = [];
    for ($i = 0; $i < 100; $i++) {
        $sql = "select exchange_id, user_id,status from t_guess_exchange_log_" . sprintf("%02d", $i) . " where (obj_cost=200000 or obj_cost=100000) and status=2";
        $records_exchange = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_act);
        for ($e = 0; $e < count($records_exchange); $e++) {
            $user_id = $records_exchange[$e]["user_id"];
            $exchange_id = $records_exchange[$e]["exchange_id"];
            $key = "{$exchange_id}_{$user_id}";
            $records_exchange_state[$key] = 1;
        }
    }
    unset($records_exchange);
    $need_return_records = [];
    for ($i = 0; $i < count($fail_records); $i++) {
        $record_log = $fail_records[$i];
        $user_id = $record_log["user_id"];
        $exchange_id = $record_log["order_id"];
        $key = "{$exchange_id}_{$user_id}";
        if (!isset($records_exchange_state[$key])) {
            continue;
        }
        $mobile = $record_log["mobile"];
        $key = "{$mobile}_{$exchange_id}";
        $ps = "no";
        if (isset($push_states[$key])) {
            $ps = $push_states[$key];
        }
        $order_info = CGameMobile::getorderinfo($exchange_id);
        if ($order_info && $order_info["status"] != 3) {
            continue;
        }
        print_r($record_log);
        print_r($order_info);
        sleep(1);
        $need_return_records[] = $record_log;
    }
}

function addExchangeLog($user_id, $obj_id, $obj_cost) {
    $status = GuessExchange::GOLD_PAY_LOG_STATUS_WAIT_USER;
    $active_id = 3;
    try {
        $tableExchangeLog = GuessExchange::getTableNameExchangeLog($user_id);
        $sql = "insert into {$tableExchangeLog} (user_id,obj_id,obj_cost,src_ip,status,active_id) "
                . "values(:user_id,:obj_id,:obj_cost,:src_ip,:status,:active_id)";
        $connection = GuessExchange::getDB();
        $command = $connection->createCommand($sql);
        $command->bindParam(":user_id", $user_id);
        $command->bindParam(":obj_id", $obj_id);
        $command->bindParam(":obj_cost", $obj_cost);
        $src_ip = "1.1.1.1";
        $command->bindParam(":src_ip", $src_ip);
        $command->bindParam(":status", $status);
        $command->bindParam(":active_id", $active_id);
        $res = $command->execute();
        $ret["exchange_id"] = $connection->getLastInsertId();

        if (!$res) {
            return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
        }
    } catch (\Exception $ex) {
        $errCode = $ex->getCode();
        $errMsg = $ex->getMessage();
        $sMsg = "code:{$errCode},msg:{$errMsg}";
        return ['iRet' => 99, 'sMsg' => $sMsg . '网络繁忙，请稍后再试。'];
    }
    return $ret;
}

function testRechargeMobile() {
    /* CGameMobile::processPushOrder();
      return;
      $record = CLotteryUtil::getOneRecordRawSql("select * from t_mobile_recharge_log where order_id='2088902001748191-1725615'", Yii::$app->db_log);
      print_r($record);
      $ret = CGameMobile::processAOrder($record);
      print_r($ret);
      return; */
    $user_id = 2088902001748191;
    $ret = addExchangeLog($user_id, 24, 100000);
    print_r($ret);
    //return;
    $exchange_id = $ret["exchange_id"];
    $recv_phone = "13717114918";
    $package = "10";

    $ret = CGameMobile::recharge($user_id, $exchange_id, $recv_phone, $package);
    print_r($ret);
}

function getUserGoldLogs($user_id, $date) {
    $day = date("Ymd", strtotime($date . " 00:00:00"));
    for ($i = 0; $i < 7; $i++) {
        $sql = "select * from t_flow_gold_{$day}_{$i} where user_id=$user_id and type=4";
        $records_t = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_log);
        for ($r = 0; $r < count($records_t); $r++) {
            $record = $records_t[$r];
            echo $record["user_id"] . "\t" . $record["type"] . "\t" . $record["gold"] . "\t" . $record["ctime"] . PHP_EOL;
        }
    }
    $table_exchange = sprintf("t_guess_exchange_log_%02d", $user_id % 100);
    $sql = "select * from $table_exchange where user_id=$user_id and ctime >='$date 00:00:00' and ctime<='$date 23:59:59' and obj_cost in(100000,200000)";
    $records_e = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_act);
    echo "t_mobile_recharge_log:" . PHP_EOL;
    print_r($records_e);
    $sql = "select * from t_mobile_recharge_log where user_id=$user_id and ctime >='$date 00:00:00' and ctime<='$date 23:59:59'";
    $records_log = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_log);
    echo "recharge_logs:" . PHP_EOL;
    print_r($records_log);
}

function checkNoMobileExchange() {
    $sql = "select * from t_mobile_recharge_log";
    $records_log = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_log);
    $mobile_records = [];
    for ($i = 0; $i < count($records_log); $i++) {
        $record_log = $records_log[$i];
        $exchange_id = preg_replace('/.*\-/', '', $record_log["order_id"]);
        $user_id = $record_log["user_id"];
        $key = "{$user_id}_{$exchange_id}";
        $mobile_records[$key] = $record_log;
    }
    //unset($push_states);
    unset($records_log);
    for ($i = 0; $i < 100; $i++) {
        $sql = "select exchange_id, user_id,status from t_guess_exchange_log_" . sprintf("%02d", $i) . " where (obj_cost=200000 or obj_cost=100000) and status=2";
        $records_exchange = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_act);
        for ($e = 0; $e < count($records_exchange); $e++) {
            $user_id = $records_exchange[$e]["user_id"];
            $exchange_id = $records_exchange[$e]["exchange_id"];
            $key = "{$user_id}_{$exchange_id}";
            if (!isset($mobile_records[$key])) {
                $tablename = GuessExchange::getTableNameExchangeLog($user_id);
                $sql = "update {$tablename} set status=102 where exchange_id=$exchange_id and status=2";
                echo $sql . PHP_EOL;
                $ret = CLotteryUtil::execRawSql(Yii::$app->db_act, $sql);
                echo $ret . PHP_EOL;
            }
        }
    }
}

function updateExchngeLogBackGold($user_id, $exchange_id) {
    $tablename = GuessExchange::getTableNameExchangeLog($user_id);
    $sql = "update {$tablename} set status=102 where exchange_id=$exchange_id and status=2";
    echo $sql . PHP_EOL;
    $ret = CLotteryUtil::execRawSql(Yii::$app->db_act, $sql);
    echo $ret . PHP_EOL;
}

function testWaimaiPv() {
    $file = TWaimaiUser::getWaimaiPvFile(strtotime("2018-04-16 00:00:00"));
    echo $file . PHP_EOL;
}

function testGenPvFile() {
    $time = strtotime("2018-04-15");
    for ($i = 30; $i < 60; $i++) {
        $t = $time - $i * 86400;
        $date = date("Y-m-d", $t);
        $pv_file = TWaimaiUser::UVPV_FILE_PATH . "/pv_" . date("Ymd", $t);
        $table = "t_waimai_active_" . date("Ym", $t);
        $sql = "select user_id,type from $table where ctime>='$date 00:00:00' and ctime <='$date 23:59:59'";
        $cmd = TWaimaiUser::DB_LOG_CONNECT . " -e \"$sql\" |grep -v \"user_id\" > $pv_file";
        TWaimaiUser::execShellCmd($cmd);
        echo $cmd . PHP_EOL;
    }
}

function checkMobileNeedBackGold($user_id, $exchange_id) {
    $sql = "select * from t_mobile_recharge_log where user_id=$user_id and (order_id='$exchange_id' or order_id='$user_id-$exchange_id')";
    $record_log = CLotteryUtil::getOneRecordRawSql($sql, Yii::$app->db_log);
    if (!$record_log) {
        echo "$user_id, $exchange_id  no_mobile_log" . PHP_EOL;
        return;
    }
    $mobile = $record_log["mobile"];
    $ctime = $record_log["ctime"];


    $sql_push = "select * from t_mobile_recharge_push where `order` like '%{$exchange_id}%{$mobile}%'";
    $record_push = CLotteryUtil::getOneRecordRawSql($sql_push, Yii::$app->db_log);
    if (!$record_push) {

        $ret = CGameMobile::getorderinfo($exchange_id);
        if ($ret["iRet"] == 0 && $ret["mobile"] == $mobile) {
            return;
        }
        echo "$user_id $exchange_id $mobile no_mobile_push" . PHP_EOL;
        print_r($ret);
        return;
    }
    $push_order = json_decode($record_push["order"], true);
    $state = $push_order["state"];

    //echo "$user_id $exchange_id $mobile state=$state $ctime".PHP_EOL;
    //exit;
}

function checkMobileFromExchange() {
    for ($i = 0; $i < 100; $i++) {
        $sql = "select exchange_id, user_id,status from t_guess_exchange_log_" . sprintf("%02d", $i) . " where (obj_id=24 or obj_id=25) and status=2";
        $records_exchange = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_act);
        for ($e = 0; $e < count($records_exchange); $e++) {
            $user_id = $records_exchange[$e]["user_id"];
            $exchange_id = $records_exchange[$e]["exchange_id"];
            checkMobileNeedBackGold($user_id, $exchange_id);
        }
    }
}

function sendBackGold() {
    $user_ids = [
        [2088002294518801, 1725315],
        [2088722269890210, 1725453],
        [2088912840439011, 1725328],
        [2088612833328512, 1725649],
        [2088822096123924, 1725315],
        [2088312592291024, 1725457],
        [2088922780500830, 1725312],
        [2088612110376036, 1718839],
        [2088722471147342, 1725642],
        [2088002347344542, 1725739],
        [2088302164121750, 1725321],
        [2088602198237550, 1725322],
        [2088032333311056, 1719646],
        [2088702882514764, 1725309],
        [2088512528072664, 1725310],
        [2088702998119464, 1725311],
        [2088702443307864, 1725312],
        [2088802844965671, 1725340],
        [2088712250351574, 1725390],
        [2088902404382280, 1725084],
        [2088512527392882, 1725762],
        [2088502999365286, 1719433],
        [2088512665430392, 1725477],
        [2088602107842994, 1725287],
        [2088302584918695, 1725453],
        [2088922341959796, 1718944],
    ];

    for ($i = 0; $i < count($user_ids); $i++) {
        $user_id = $user_ids[$i][0];
        $exchange_id = $user_ids[$i][1];
        $tablename = GuessExchange::getTableNameExchangeLog($user_id);
        $sql = "update {$tablename} set status=102 where exchange_id=$exchange_id and status=2";
        echo $sql . PHP_EOL;
        //continue;

        $ret = CLotteryUtil::execRawSql(Yii::$app->db_act, $sql);
        echo $ret . PHP_EOL;
    }
}

function testReportCache() {
    $ret = TReportCache::setReportCaches(["r_20180416"=>["活跃总人数"=>"222"],"r_20180417"=>["活跃总人数"=>"33333"]]);
    print_r($ret);
    $ret = TReportCache::getReportCaches(["r_20180416","r_20180417"]);
    print_r($ret);
}

function getWaimai(){
	$sql = "select * from t_waimai_report order by day desc";
	$records_waimai = CLotteryUtil::getRecordsRawSql($sql, Yii::$app->db_log);
	
	for ($i = 0; $i < count($records_waimai); $i++){
		$record = [
			"日期" => "",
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
		$record_waimai = $records_waimai[$i];
		$waimai_data = json_decode($record_waimai["report_day"], true);
		foreach ($record as $key => $value) {
			if (isset($waimai_data[$key])) {
				$record[$key] = $waimai_data[$key];
			}
		}
		if (!isset($waimai_data["电池消耗数"]))
			continue;
		if (empty($record["游戏人次"])) {
			$record["游戏人次"] = $waimai_data["电池消耗数"];
		}

		$record["次日留存"] = $record_waimai["liucun_1"] . "%";
		$record["七日留存"] = $record_waimai["liucun_7"] . "%";
		if ($record["次日留存"] == "0%" || $record["次日留存"] == "") {
			$record["次日留存"] = "";
		}
		if ($record["七日留存"] == "0%" || $record["七日留存"] == "") {
			$record["七日留存"] = "";
		}
		$record["日期"] = $record_waimai["day"];
		if($i == 0){
			$keys = array_keys($record);
			echo join(",", $keys).PHP_EOL;
		}
		$values = array_values($record);
		echo join(",", $values).PHP_EOL;
	}
}

function addLotteryNotice($des) {
	$ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
	//$des["msg"] = rawurldecode($des["msg"]);
	//$des = json_encode($des, true);
	try {
		$tableGameNotice = TComeNotice::tableName();
		$sql = "insert into $tableGameNotice(des,status) values (:des,2)";
		$connection = TComeNotice::getDB();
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

function getLotteryNotices($status) {
        $ret = array("iRet" => 0, "sMsg" => 0, "data" => array());
        $table_name = TComeNotice::tableName();
        $sql = "select id,des from $table_name where status=" . TComeNotice::STATUS_ONLINE . " order by ctime desc limit 50";
        $notices = CLotteryUtil::getRecordsRawSql($sql);
        if ($notices === false) {
            return $ret;
        }

        for ($i = 0; $i < count($notices); $i++) {
			if (is_array($notices[$i]["des"])){
				$des = json_decode($notices[$i]["des"], true);
				$msg = $des["msg"];
			}
			else{
				$msg = $notices[$i]["des"];
			}
            
			
            $id = $notices[$i]["id"];
            $ret["data"][] = array("msg" => $msg, "id" => $id);
        }
        return $ret;
}


function testWaimaiTongji() {
    $time = time();
    for ($i = 1; $i < 30; $i++) {
        TWaimaiUser::updateLiucun($time - 86400 * $i);
    }
}

function testAliDrawPrize(){
	$user_ids = [
	2088502627490586,
	2088722639229347,
	2088812040534885,
	2088012395477318,
	2088802751507393,
	];
	for ($i = 0; $i < count($user_ids); $i++){
		$user_id = $user_ids[$i];
		echo "+++++++++++++++++++++++{$user_id}++++++++++++++++++++++++++++\n";
		for ($j = 0; $j < 5; $j++){
			echo "$j:\n";
			CAliDrawPrize::action_userDrawPrize($user_id);
		}
		
	}
	
}

function testNoScore(){
	$user_id = 2088812040534885;
	$ali_ret = CAliDrawPrize::action_userDrawPrize($user_id);
	print_r($ali_ret);
}


testWaimaiTongji();

