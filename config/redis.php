<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

return [
    'class' => 'yii\redis\Connection',
    'hostname' => "127.0.0.1",//'r-wz9ad09e0c62e924.redis.rds.aliyuncs.com',
    'port' => 6379,
    //'password'=>'sosbtc#asd*WQ921',
    'database' => 1,
    'connectionTimeout'=> 1,
    'dataTimeout'=> 5,
    'socketClientFlags'=>STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT,
];