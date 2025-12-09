<?php

declare(strict_types=1);

namespace backend\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\UnauthorizedHttpException;
use yii\web\BadRequestHttpException;
use common\models\User;
use backend\components\JwtService;

/**
 * @psalm-api
 */
final class AuthController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly JwtService $jwtService = new JwtService(),
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();

        // CORS PRIMEIRO
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
        ];

        // Depois CORS → vem autenticação
        unset($behaviors['authenticator']);
        $behaviors['authenticator'] = [
            'class' => \backend\components\JwtAuth::class,
            'except' => ['login', 'register', 'options'], // OPTIONS não pode ser bloqueado
        ];

        return $behaviors;
    }


    /**
     * @return array<string,mixed>
     * @throws UnauthorizedHttpException
     */
    public function actionLogin(): array
    {
        $body = Yii::$app->request->post();

        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;

        if (!$email || !$password) {
            throw new BadRequestHttpException('Email e senha são obrigatórios.');
        }

        /** @var User|null $user */
        $user = User::findOne(['email' => $email]);

        if (!$user || !Yii::$app->security->validatePassword($password, $user->password_hash)) {
            throw new UnauthorizedHttpException('Credenciais inválidas');
        }

        return [
            'token' => $this->jwtService->generateToken($user),
            'user' => [
                'id'    => $user->id,
                'name'  => $user->username,
                'email' => $user->email,
            ],
        ];
    }

    /**
     * @return array<string,string|array>
     */
    public function actionRegister(): array
    {
        $body = Yii::$app->request->post();

        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;

        if (!$email || !$password) {
            throw new BadRequestHttpException('Email e senha são obrigatórios.');
        }

        $user = new User();
        $user->email         = $email;
        $user->username      = $body['username'] ?? $email;
        $user->password_hash = Yii::$app->security->generatePasswordHash($password);
        $user->generateAuthKey();
        $user->created_at = time();
        $user->updated_at = time();

        if (!$user->save()) {
            return ['errors' => $user->errors];
        }

        return ['message' => 'Usuário registrado com sucesso'];
    }
}
