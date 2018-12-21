<?php
require_once("InitYiiEnv.php");
require_once("PaopaoWeb.php");
require_once("public_func.php");

use React\EventLoop\Timer\Timer;
use React\EventLoop\Timer\Timers;

ini_set('memory_limit', '256M');

/*use app\controllers\PaopaoController;
PaopaoController::sendLifeMsg(2088902001748191,"hello","fasjdfa;djf",1000);
//PaopaoController::sendLifeMsg(2088902319381244,"hello2","fasjdfa;d222jf",1000);
exit;*/

$g_timer_loop = React\EventLoop\Factory::create();
$g_timer_loop->addPeriodicTimer(2, function()use (&$paopaoWeb){$paopaoWeb->checkSaveDbWorker();});
$g_timer_loop->addPeriodicTimer(2, function()use (&$paopaoWeb){$paopaoWeb->checkBroadcastBoardWorker();});

$global_ip = getLocalIp();
$port = 8042;
$server_name = "127.0.0.1";
//$server_name = "$global_ip";
echo date("y-m-d H:i:s")."	start server $server_name $global_ip:$port ";
$app = new Ratchet\App($server_name, $port, '0.0.0.0',$g_timer_loop);

$paopaoWeb = new PaoPaoWeb($global_ip);
$app->route('/paopao', $paopaoWeb, array("*"));
$app->run();
