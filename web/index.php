<?php

// comment out the following two lines when deployed to production
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');
defined('YII_DEBUG_SERVER_ADDR') or define('YII_DEBUG_SERVER_ADDR', '172.16.216.222');

require(__DIR__ . '/../vendor/autoload.php');
require(__DIR__ . '/../vendor/yiisoft/yii2/Yii.php');

date_default_timezone_set('Asia/Shanghai');
//测试服 外网IP:116.62.173.110  内网IP:172.16.141.95 由svn提交文件 且是直接连外网数据
//开发服 外网IP:116.62.60.192   内网IP:172.16.79.20  直接拖拽文件到 /usr/local/web 目录下验证新开发的功能
//验证新开发的功能时 注意切换自己电脑的host文件配置
if (YII_ENV_DEV) {
    $config = require(__DIR__ . '/../config_dev/web.php');
} else {
    $config = require(__DIR__ . '/../config/web.php');
}

(new yii\web\Application($config))->run();
