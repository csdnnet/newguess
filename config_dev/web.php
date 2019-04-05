<?php

$params = require(__DIR__ . '/params.php');

$config = [
    'id'         => 'basic',
    'language'   => 'zh-CN',
    'name'       => "",
    'basePath'   => dirname(__DIR__),
    'bootstrap'  => ['log'],
    'modules'    => require(__DIR__ . '/modules.php'),
    'components' => [
        'i18n'                  => [
            'translations' => [
                'app' => [
                    'class'    => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/messages',
                    // 'sourceLanguage' => 'en-US', 
                    'fileMap'  => [
                        'app'       => 'app.php',
                        'app/error' => 'error.php',
                    ],
                ],
            ],
        ],
        'request'               => [
            'enableCookieValidation' => false,
            'enableCsrfValidation'   => false,
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey'    => 'fgvsafad',
        ],
        'cache'                 => [
            'class' => 'yii\caching\FileCache',
        ],
        'user'                  => [
            'identityClass'   => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler'          => [
            'class'       => 'yii\web\ErrorHandler',
            'errorAction' => 'site/error',
        ],
        'assetManager'          => [
            'class'           => 'yii\web\AssetManager',
            'appendTimestamp' => true,
        ],
        'mailer'                => [
            'class'         => 'yii\swiftmailer\Mailer',
            'transport'     => [
                'class'      => 'Swift_SmtpTransport',
                'host'       => 'smtp.qq.com',
                'username'   => '546427000@qq.com',
                'password'   => 'uvnvwyrhzqytbcfh',
                'port'       => '465',
                'encryption' => 'ssl',
            ],
            'messageConfig' => [
                'charset' => 'UTF-8',
                'from'    => ['546427000@qq.com' => 'MinerAward-test']
            ],
        ],
        'log'                   => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets'    => [
                [
                    'class'  => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
                [
                    'class'      => 'app\components\CMyDbTarget',
                    'levels'     => ['error', 'warning'],
                    'db'         => 'db_logcenter',
                    'logTable'   => 'userlogs',
                    'categories' => ["app\*"],
                    'logVars'    => ['_COOKIE', '_GET', '_POST'],
                ],
            ],
        ],
        'db'                    => require(__DIR__ . '/db_log.php'),
        'db_act'                => require(__DIR__ . '/db_act.php'),
        'db_game'               => require(__DIR__ . '/db_game.php'),
        'db_lucky'              => require(__DIR__ . '/db_lucky.php'),
        'db_luckyln'            => require(__DIR__ . '/db_luckyln.php'),
        'db_luckyminer'         => require(__DIR__ . '/db_luckyminer.php'),
        'db_luckyeosminer'      => require(__DIR__ . '/db_luckyeosminer.php'),
        'db_luckygxcminer'      => require(__DIR__ . '/db_luckygxcminer.php'),
        'db_luckygxcminer_data' => require(__DIR__ . '/db_luckygxcminer_data.php'),
        'db_mineraward'         => require(__DIR__ . '/db_mineraward.php'),
        'db_statis'             => require(__DIR__ . '/db_statis.php'),
        'db_log'                => require(__DIR__ . '/db_log.php'),
        'db_logcenter'          => require(__DIR__ . '/db_logcenter.php'),
        'redis'                 => require(__DIR__ . '/redis.php'),
        'redis_1'               => require(__DIR__ . '/redis_1.php'), //db_luckyminer
        'urlManager'            => [
            'enablePrettyUrl'     => true,
            'enableStrictParsing' => false, //不启用严格解析
            'showScriptName'      => false, //隐藏index.php
            'rules'               => [
                '<module:\w+>/<controller:\w+>/<id:\d+>' => '<module>/<controller>/view',
                '<controller:\w+>/<id:\d+>'              => '<controller>/view',
            ],
        ],
        'authManager'           => [
            'class'        => 'yii\rbac\DbManager',
            'defaultRoles' => ['guest'],
        //'cache' => 'filecache'
        ],
        'filecache'             => array(
            'class'          => 'yii\caching\FileCache',
            'directoryLevel' => '2', //缓存文件的目录深度 使用FileCache实现缓存,缓存文件存放在runtime文件夹中
        ),
        'redisCache'            => array(
            'class'          => 'yii\caching\FileCache',
            'directoryLevel' => '2', //缓存文件的目录深度 使用FileCache实现缓存,缓存文件存放在runtime文件夹中
        ),
//        'redisCache'       => array(
//            'class' => 'yii\redis\Cache',
//            'redis' => 'redis'
//        ),
    ],
    'params'     => $params,
    'timeZone'   => 'Asia/Chongqing',
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    // $config['bootstrap'][]      = 'debug';
    // $config['modules']['debug'] = [
    //     'class'      => 'yii\debug\Module',
    //     'allowedIPs' => ['*']
    // ];

    $config['bootstrap'][]    = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
