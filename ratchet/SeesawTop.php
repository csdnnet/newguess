<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/3/12
 * Time: 14:20
 */
require_once("InitYiiEnv.php");
require_once("SeesawTopWeb.php");

$g_timer_loop = React\EventLoop\Factory::create();
$g_timer_loop->addPeriodicTimer(1, function()use (&$SeesawWeb){$SeesawWeb->broadcastWorker();});

$port = 8052;
$server_name = "ws.linchain.com";

echo date("y-m-d H:i:s")."	start server $server_name localhost:$port \n";
$app = new Ratchet\App($server_name, $port, '0.0.0.0',$g_timer_loop, 8853);

$SeesawWeb = new SeesawTopWeb();
$app->route('/seesaw', $SeesawWeb, array("*"));
$app->run();