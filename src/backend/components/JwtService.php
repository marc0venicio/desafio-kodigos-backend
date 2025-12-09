<?php

namespace backend\components;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    private string $key = 'SUA_CHAVE_SECRETA_AQUI_32+_CHAR';
    private string $alg = 'HS256';
    private int $ttl = 3600; // 1h

    public function generateToken($user)
    {
        $payload = [
            'iss' => 'yii-os-api',
            'sub' => $user->id,
            'email' => $user->email,
            'iat' => time(),
            'exp' => time() + $this->ttl
        ];

        return JWT::encode($payload, $this->key, $this->alg);
    }

    public function validateToken($token)
    {
        return JWT::decode($token, new Key($this->key, $this->alg));
    }
}
