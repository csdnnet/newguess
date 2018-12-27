<?php

Yii::setAlias('@tests', dirname(__DIR__) . '/tests/codeception');

$params = require(__DIR__ . '/params.php');

$config = [
    'id'                  => 'basic-console',
    'basePath'            => dirname(__DIR__),
    'bootstrap'           => ['log'],
    'controllerNamespace' => 'app\commands',
    'components'          => [
        'db_act'       => require(__DIR__ . '/db_game.php'),
        'db_game'      => require(__DIR__ . '/db_guess_game.php'),
        'db_statis'    => require(__DIR__ . '/db_statis.php'),
        'db_log'       => require(__DIR__ . '/db_log.php'),
        'db_user'      => require(__DIR__ . '/db_user.php'),
        'db_logcenter' => require(__DIR__ . '/db_logcenter.php'),
        'redis'        => require(__DIR__ . '/redis.php'),
        'redis_1'      => require(__DIR__ . '/redis_1.php'),
        'cache'        => [
            'class' => 'yii\caching\FileCache',
        ],
        'log'          => [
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
                    'categories'     => ["app\\*", "asset", "gamejewel"],
                    'exportInterval' => 10,
                ],
            ],
        ],
        'redis'        => require(__DIR__ . '/redis.php'),
        'redis_1'      => require(__DIR__ . '/redis_1.php'),
        'mailer'       => [
            'class'         => 'yii\swiftmailer\Mailer',
            'viewPath'      => '@app/mail',
            'transport'     => [
                'class'      => 'Swift_SmtpTransport',
                'host'       => 'smtp.qq.com',
                'username'   => '2858449312@qq.com',
                'password'   => 'vegawrjulmxcdhaj',
                'port'       => '465',
                'encryption' => 'ssl',
//                'port' => '25',
//                'encryption' => 'tls',
            ],
            'messageConfig' => [
                'charset' => 'UTF-8',
                'from'    => ['2858449312@qq.com' => 'wangguanwen']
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
