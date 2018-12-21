<?php
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require(__DIR__ . '/../../../../vendor/autoload.php');
require(__DIR__ . '/../../../../vendor/yiisoft/yii2/Yii.php');

if ( $_SERVER["SERVER_ADDR"] == "116.62.60.192"){
    $config = require(__DIR__ . '/../../../../config_dev/web.php');
}
else{
    $config = require(__DIR__ . '/../../../../config/web.php');
}


$application = new yii\web\Application($config);
date_default_timezone_set('Asia/Shanghai');
