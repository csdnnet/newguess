<?php

return [
    'class'        => 'yii\db\Connection',
    'charset'      => 'utf8',
    'tablePrefix'  => 'test_',
    'masters'      => [//主库列表  配置单项
        ['dsn' => 'mysql:host=127.0.0.1;dbname=luckygxcminer_main',],
    ],
    'masterConfig' => [//主库通用配置
        'username'   => 'root',
        'password'   => 'PdUsern!@#198p',
        'attributes' => [PDO::ATTR_PERSISTENT => false]
    ],
    'slaves'       => [//从库列表  配置单项
        ['dsn' => 'mysql:host=127.0.0.1;dbname=luckygxcminer_main',],
    ],
    'slaveConfig'  => [//从库通用配置
        'username'   => 'root',
        'password'   => 'PdUsern!@#198p',
        'attributes' => [PDO::ATTR_PERSISTENT => false]
    ],
];
