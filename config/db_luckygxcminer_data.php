<?php

return [
    'class'        => 'yii\db\Connection',
    'charset'      => 'utf8',
    'masters'      => [//主库列表  配置单项
        [
        ['dsn' => 'mysql:host=luckyinstance-ap-southeast-1a.cb5yoejwguye.ap-southeast-1.rds.amazonaws.com;dbname=luckyminer_gxc',],
        ],
    ],
    'masterConfig' => [//主库通用配置
        'username'   => 'aws_root',
        'password'   => 'userdUsGXCn198p',
        'attributes' => [PDO::ATTR_PERSISTENT => false]
    ],
    'slaves'       => [//从库列表  配置单项
        ['dsn' => 'mysql:host=luckyinstance-ap-southeast-1a.cb5yoejwguye.ap-southeast-1.rds.amazonaws.com;dbname=luckyminer_gxc',],
    ],
    'slaveConfig'  => [//从库通用配置
        'username'   => 'aws_root',
        'password'   => 'userdUsGXCn198p',
        'attributes' => [PDO::ATTR_PERSISTENT => false]
    ],
];