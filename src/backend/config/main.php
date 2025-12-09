<?php

declare(strict_types=1);

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [],

    'components' => [

        // Request handler
        'request' => [
            'csrfParam' => '_csrf-backend',
            'parsers' => [
                'application/json' => yii\web\JsonParser::class,
            ],
            'enableCsrfValidation' => false, // API → CSRF OFF
        ],

        // JWT auth (sem sessão)
        'user' => [
            'identityClass' => common\models\User::class,
            'enableSession' => false,
            'loginUrl' => null,
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                // AUTH
                'POST auth/login' => 'auth/login',
                'POST auth/register' => 'auth/register',

                // OS API
                'GET os' => 'os/index',
                'POST os' => 'os/create',
                'GET os/<id:\d+>' => 'os/view',
                'PUT os/<id:\d+>' => 'os/update',
                'DELETE os/<id:\d+>' => 'os/delete',
                'PATCH os/<id:\d+>/checklist/<itemId:\d+>' => 'os/toggle-checklist',
                'POST os/<id:\d+>/photo' => 'os/upload-photo',
            ],
        ],
        'corsFilter' => [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:5173', 'http://localhost:3000', '*'], 
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => false,
                'Access-Control-Max-Age' => 86400,
            ],
        ],

    ],


    'params' => $params,
];
