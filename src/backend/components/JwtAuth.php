<?php

namespace backend\components;

use Yii;
use yii\filters\auth\AuthMethod;
use yii\web\UnauthorizedHttpException;

class JwtAuth extends AuthMethod
{
    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return null;
        }

        $token = trim(str_replace('Bearer', '', $authHeader));

        try {
            $jwtService = new JwtService();
            $data = $jwtService->validateToken($token);
        } catch (\Exception $e) {
            throw new UnauthorizedHttpException('Token inválido ou expirado.');
        }

        $identity = $user->loginByAccessToken($token);

        if ($identity === null) {
            throw new UnauthorizedHttpException('Usuário não encontrado.');
        }

        return $identity;
    }
}
