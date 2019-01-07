<?php

return [
    'class' => 'yii\db\Connection',
    'dsn'        => 'mysql:host=rm-t4n0y22486kqqjrmu.mysql.singapore.rds.aliyuncs.com;dbname=game_log',
    'username'   => 'game_log_user',
    'password'   => 'logdUGuessn!@#198p',
    'charset' => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => false], //长连接
];
