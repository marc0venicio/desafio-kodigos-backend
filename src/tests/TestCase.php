<?php

declare(strict_types=1);

namespace tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use Yii;

abstract class TestCase extends BaseTestCase
{
    protected function post(string $url, array $data = [], array $headers = [])
    {
        return $this->jsonRequest('POST', $url, $data, $headers);
    }

    protected function get(string $url, array $headers = [])
    {
        return $this->jsonRequest('GET', $url, [], $headers);
    }

    protected function put(string $url, array $data = [], array $headers = [])
    {
        return $this->jsonRequest('PUT', $url, $data, $headers);
    }

    protected function patch(string $url, array $data = [], array $headers = [])
    {
        return $this->jsonRequest('PATCH', $url, $data, $headers);
    }

    protected function delete(string $url, array $headers = [])
    {
        return $this->jsonRequest('DELETE', $url, [], $headers);
    }

    protected function jsonRequest(string $method, string $url, array $data = [], array $headers = [])
    {
        $_SERVER['REQUEST_METHOD'] = $method;
        $_SERVER['REQUEST_URI'] = $url;

        foreach ($headers as $key => $value) {
            $_SERVER['HTTP_' . strtoupper(str_replace('-', '_', $key))] = $value;
        }

        $body = json_encode($data);
        Yii::$app->request->setRawBody($body);

        $response = Yii::$app->runAction(ltrim($url, '/'), $data);

        return new class($response) {
            public function __construct(private $response) {}

            public function json(?string $key = null)
            {
                $data = $this->response;
                return $key ? ($data[$key] ?? null) : $data;
            }
        };
    }

    protected function jwtForUser(\common\models\User $user): string
    {
        $jwtService = new \backend\components\JwtService();
        return $jwtService->generateToken($user);
    }
}
