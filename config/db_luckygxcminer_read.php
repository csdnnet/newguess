<?php

return [
    'class'      => 'yii\db\Connection',
    'dsn'        => 'mysql:host=luckyinstance-ap-southeast-1a.cb5yoejwguye.ap-southeast-1.rds.amazonaws.com;dbname=luckygxcminer_main',
    'username'   => 'aws_root',//aws_root
    'password'   => 'userdUsGXCn198p',//userdUsGXCn198p
    'charset'    => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => false], //长连接
];
