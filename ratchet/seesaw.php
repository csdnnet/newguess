<?php
//die("\nThis Version Have Stopped Running!\n\n");
require_once("InitYiiEnv.php");
require_once("SeesawWeb.php");

use React\EventLoop\Timer\Timer;
use React\EventLoop\Timer\Timers;

$g_timer_loop = React\EventLoop\Factory::create();
$g_timer_loop->addPeriodicTimer(1, function()use (&$SeesawWeb){$SeesawWeb->broadcastWorker();});

$port = 8052;
$server_name = "game.sosbtc.com";

echo date("y-m-d H:i:s")."	start server $server_name localhost:$port \n";
$app = new Ratchet\App($server_name, $port, '0.0.0.0',$g_timer_loop, 8853);

$SeesawWeb = new SeesawWeb();
$app->route('/seesaw', $SeesawWeb, array("*"));
$app->run();
