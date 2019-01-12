<?php

// comment out the following two lines when deployed to production
defined('YII_DEBUG') or define('YII_DEBUG', false);
defined('YII_ENV') or define('YII_ENV', 'pro');
defined('YII_DEBUG_SERVER_ADDR') or define('YII_DEBUG_SERVER_ADDR', '172.16.216.222');
defined('YII_DOMAIN') or define('YII_DOMAIN', 'https://luckyminer.one');

require(__DIR__ . '/../vendor/autoload.php');
require(__DIR__ . '/../vendor/yiisoft/yii2/Yii.php');

date_default_timezone_set('Asia/Shanghai');
//验证新开发的功能时 注意切换自己电脑的host文件配置
if (YII_ENV_DEV) {
    $config = require(__DIR__ . '/../config_dev/web.php');
} else {
    $config = require(__DIR__ . '/../config/web.php');
}

(new yii\web\Application($config))->run();
