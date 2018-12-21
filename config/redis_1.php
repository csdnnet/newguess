<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

return [
    'class' => 'yii\redis\Connection',
    'hostname' => 'r-bp13502793b02ea4.redis.rds.aliyuncs.com',
    'port' => 6379,
    'password'=>'jAINjc13afFAKFJOjkaf143',
    'database' => 1,
    'connectionTimeout'=> 1,
    'dataTimeout'=> 5,
    'socketClientFlags'=>STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT,
];