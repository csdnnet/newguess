<?php

Yii::setAlias('@tests', dirname(__DIR__) . '/tests/codeception');

$params = require(__DIR__ . '/params.php');

$config = [
    'id'                  => 'basic-console',
    'basePath'            => dirname(__DIR__),
    'bootstrap'           => ['log'],
    'controllerNamespace' => 'app\commands',
    'components'          => [
        'db_act'           => require(__DIR__ . '/db_act.php'),
        'db_game'          => require(__DIR__ . '/db_game.php'),
        'db_lucky'         => require(__DIR__ . '/db_lucky.php'),
        'db_luckyln'         => require(__DIR__ . '/db_luckyln.php'),
        'db_luckyminer'    => require(__DIR__ . '/db_luckyminer.php'),
        'db_luckyeosminer' => require(__DIR__ . '/db_luckyeosminer.php'),
        'db_luckygxcminer' => require(__DIR__ . '/db_luckygxcminer.php'),
        'db_luckygxcminer_data' => require(__DIR__ . '/db_luckygxcminer_data.php'),
        'db_mineraward'    => require(__DIR__ . '/db_mineraward.php'),
        'db_statis'        => require(__DIR__ . '/db_statis.php'),
        'db_log'           => require(__DIR__ . '/db_log.php'),
        'db_logcenter'     => require(__DIR__ . '/db_logcenter.php'),
        'redis'            => require(__DIR__ . '/redis.php'),
        'redis_1'          => require(__DIR__ . '/redis_1.php'),
        'cache'            => [
            'class' => 'yii\caching\FileCache',
        ],
        'redisCache'       => array(
            'class'          => 'yii\caching\FileCache',
            'directoryLevel' => '2', //缓存文件的目录深度 使用FileCache实现缓存,缓存文件存放在runtime文件夹中
        ),
//        'redisCache'       => array(
//            'class' => 'yii\redis\Cache',
//            'redis' => 'redis'
//        ),
        'log'              => [
            'traceLevel'    => YII_DEBUG ? 3 : 0,
            'flushInterval' => 10,
            'targets'       => [
                [
                    'class'  => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
                [
                    'class'          => 'app\components\CMyDbTarget',
                    'levels'         => ['error', 'warning'],
                    'db'             => 'db_logcenter',
                    'logTable'       => 'userlogs',
                    'categories'     => ["app\*"],
                    'exportInterval' => 10,
                ],
            ],
        ],
        'redis'            => require(__DIR__ . '/redis.php'),
        'redis_1'          => require(__DIR__ . '/redis_1.php'),
        'mailer'           => [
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
    ],
    'params'              => $params,
        /*
          'controllerMap' => [
          'fixture' => [ // Fixture generation command line.
          'class' => 'yii\faker\FixtureController',
          ],
          ],
         */
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][]    = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;
