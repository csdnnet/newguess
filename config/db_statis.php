<?php

return [
    'class' => 'yii\db\Connection',
//    'commandClass' => 'app\components\Command',
    'dsn' => 'mysql:host=rm-bp18y68ar6d606q8n7o.mysql.rds.aliyuncs.com;dbname=db_statis',
    // 'dsn' => 'mysql:host=rm-bp10qc36o3cloovi4.mysql.rds.aliyuncs.com;dbname=db_statis',
    'username' => 'gameuser',
    'password' => 'gameuser@#!@%qa5',
    'charset' => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => false], //长连接
];
