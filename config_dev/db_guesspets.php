<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=127.0.0.1;dbname=db_guesspets',
    'username' => 'root',
    'password' => 'root',
    'charset' => 'utf8',
    'attributes' => [PDO::ATTR_PERSISTENT => TRUE], //长连接
];
