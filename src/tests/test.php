<?php

$config = require __DIR__ . '/main.php';

$config['id'] = 'app-backend-tests';

$config['components']['db']['dsn'] = 'pgsql:host=pgsql;port=5432;dbname=yii_test';

$config['components']['request'] = [
    'parsers' => ['application/json' => 'yii\web\JsonParser'],
    'enableCsrfValidation' => false,
];

return $config;
