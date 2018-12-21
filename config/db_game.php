<?php

return [
    'class' => 'yii\db\Connection',
//    'commandClass' => 'app\components\Command',
    'dsn' => 'mysql:host=rm-bp18y68ar6d606q8n.mysql.rds.aliyuncs.com;dbname=db_game',
    // 'dsn' => 'mysql:host=rm-bp10qc36o3cloovi4.mysql.rds.aliyuncs.com;dbname=db_game',
    'username' => 'gameuser',
    'password' => 'gameuser@#!@%qa5',
    'charset' => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => false], //长连接
];
