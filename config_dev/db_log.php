<?php

date_default_timezone_set('Asia/Shanghai');

return [
    'class'      => 'yii\db\Connection',
//    'commandClass' => 'app\components\Command',
    'dsn'        => 'mysql:host=127.0.0.1;dbname=guess_game_gxc_test',
    // 'dsn' => 'mysql:host=rm-bp10qc36o3cloovi4.mysql.rds.aliyuncs.com;dbname=db_game',
    'username'   => 'root',
    'password'   => 'PdUsern!@#198p',
    'charset'    => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => false], //长连接
];
