<?php

return [
    'class' => 'yii\db\Connection',
//    'commandClass' => 'app\components\Command',
    'dsn' => 'mysql:host=rm-bp1b4h4m432p4go98.mysql.rds.aliyuncs.com;dbname=db_user',
    // 'dsn' => 'mysql:host=rm-bp10qc36o3cloovi4.mysql.rds.aliyuncs.com;dbname=db_statis',
    'username' => 'gameuser',
    'password' => 'gameuser@#!@%qa5',
    'charset' => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => false], //长连接
];
