<?php

require_once("../InitYiiEnv.php");
use app\components\CRedis;
use app\models\CUtil;
use app\models\CError;
use app\models\choujiang\CAliDrawPrize;
use app\models\choujiang\CDrawPrize2;
use app\models\CAccount;
use app\models\CAccount_1;
use app\models\lottery\CComeDrawPrize;
use app\models\lottery\TComeEnergy;

function testDrawPrize2(){
    $user_id = 2088902001748191;
    $ret = CDrawPrize2::drawPrize($user_id);
    print_r($ret);
}

function testDrawPrize($type = 1, $num = 1000000) {
    for ($i = 0; $i < $num; $i++) {
        $ret = CDrawPrize2::drawAPrize($type);
        if (!$ret) {
            echo "0" . PHP_EOL;
        } else {
            echo json_encode($ret) . PHP_EOL;
        }
    }
}

function testNewAliLottery(){
    $user_ids = [
		//2088812040534885,
		2088902319381244,
	];
	
	for ($u = 0; $u < count($user_ids); $u++){
		$user_id = $user_ids[$u];
		for($i = 0; $i < 5; $i++){
			$ret = CAccount_1::aliExchange($user_id, 72614,"");
			echo date("Y-m-d H:i:s")."  $user_id";
			if (isset($ret["data"]["prize_id"])){
				echo $ret["data"]["prize_id"]."  ".$ret["data"]["prize_name"];
			}
			echo PHP_EOL;
			print_r($ret);
		}
	}
}

function testLotteryConfig(){
	$game_id = CComeDrawPrize::getCurrentCampId();
	echo "current game_id: $game_id".PHP_EOL;
	$prize_config = CComeDrawPrize::getAliPrizeConfig();
	//print_r($prize_config);
	$id_maps = CComeDrawPrize::getAllAliPrizeConfig();
	foreach($id_maps as $camp_id => $prize_maps){
		foreach($prize_maps as $prize_id => $prize){
			//echo "$prize_id\t".$prize["prize_name"]."\tisKindPrize\t".CComeDrawPrize::isKindPrize($prize_id).PHP_EOL;
		}
	}
	$game_prize = CComeDrawPrize::aliPrizeId2GameId(48261);
	print_r($game_prize);
	$game_prize = CComeDrawPrize::aliPrizeId2GameId(49172);
	print_r($game_prize);

	
}

function testEnergy(){
	$user_id = 2088902001748191;
	$ret = TComeEnergy::getEnergyNum($user_id);
	print_r($ret);

	$ret = TComeEnergy::addEnergy($user_id);
	print_r($ret);
	$ret = TComeEnergy::getEnergyNum($user_id);
	print_r($ret);
}

function testEnergyAdd($user_id, $energy = 23){
	$tableName = TComeEnergy::tableName($user_id);
	$connection = TComeEnergy::getDb();
	$sql = "replace into $tableName(user_id,energy) values(:user_id,:energy)";
	$day = date("Ymd");
	$energy = [
		"20180511"=>$energy,
	];
	$energy = json_encode($energy, true);
	$command = $connection->createCommand($sql);
	$command->bindParam(":user_id", $user_id);
	$command->bindParam(":energy", $energy);
	$result = $command->execute();
}
//testEnergyAdd(2088812040534885);
//testEnergyAdd(2088102007729365);
//testEnergyAdd(2088502627490586);
testEnergyAdd(2088802751507393, 25);
