<?php

$main = require __DIR__ . '/main.php';

$main['id'] = 'app-backend-tests';

// Sobrescreve SOMENTE o componente db corretamente
$main['components']['db'] = [
    'class' => yii\db\Connection::class,
    'dsn' => 'pgsql:host=pgsql;port=5432;dbname=os_test',
    'username' => 'postgres',
    'password' => 'postgres',
    'charset' => 'utf8',
];

// Request sem CSRF
$main['components']['request'] = [
    'enableCsrfValidation' => false,
    'parsers' => [
        'application/json' => 'yii\web\JsonParser',
    ],
];

return $main;
