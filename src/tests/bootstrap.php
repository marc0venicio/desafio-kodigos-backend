<?php

declare(strict_types=1);

echo "BOOTSTRAP OK\n";

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = yii\helpers\ArrayHelper::merge(
    require __DIR__ . '/../common/config/main.php',
    require __DIR__ . '/../backend/config/main.php',
    [
        'components' => [
            'db' => require __DIR__ . '/config/db.php',
            // impedir sessões nos testes
            'session' => [
                'class' => yii\web\Session::class,
                'timeout' => 1,
            ],
            'request' => [
                'cookieValidationKey' => 'test',
                'parsers' => [
                    'application/json' => 'yii\web\JsonParser',
                ],
            ],
        ],
    ]
);

$config['components']['db'] = [
    'class' => yii\db\Connection::class,
    'dsn' => 'pgsql:host=postgres;port=5432;dbname=yii_test',
    'username' => 'yii',
    'password' => 'yii',
    'charset' => 'utf8',
];

new yii\web\Application($config);
