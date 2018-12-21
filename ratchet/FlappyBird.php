<?php
/**
 * Created by PhpStorm.
 * User: Kevin
 * Date: 2018/4/17
 * Time: 14:26
 */
require_once("InitYiiEnv.php");
require_once("FlappyBirdWeb.php");

ini_set('memory_limit', '256M');
$g_timer_loop = React\EventLoop\Factory::create();
//定时器发金币
$g_timer_loop->addPeriodicTimer(2, function() use (&$WebSocketModel){
    $WebSocketModel->timeTicker(1);
});

//定时器生成圈圈
$g_timer_loop->addPeriodicTimer(1, function() use (&$WebSocketModel){
    $WebSocketModel->timeTicker(2);
});

//定时器维持redis 长连接
$g_timer_loop->addPeriodicTimer(5, function() use (&$WebSocketModel){
    $WebSocketModel->ping();
});

$port        = 8503;
$server_name = "127.0.0.1";
$app         = new Ratchet\App($server_name, $port, '0.0.0.0',$g_timer_loop,8510);

echo date("Y-m-d H:i:s")."	start server $server_name localhost:$port \n";

$WebSocketModel = new FlappyBirdWeb();
$app->route('/flappybird', $WebSocketModel, array("*"));
$app->run();
