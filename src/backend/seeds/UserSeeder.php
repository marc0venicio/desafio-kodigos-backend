<?php

declare(strict_types=1);

namespace backend\seeds;

use common\models\User;
use Yii;

final class UserSeeder
{
    public static function run(): void
    {
        if (User::find()->count() > 0) {
            return;
        }

        $users = [
            ['Admin', 'admin@test.com'],
            ['Marco', 'marco@test.com'],
            ['Teste', 'teste@test.com'],
        ];

        foreach ($users as [$name, $email]) {
            $user = new User();
            $user->username = $name;
            $user->email = $email;
            $user->password_hash = Yii::$app->security->generatePasswordHash('123456');
            $user->generateAuthKey();
            $user->save();
        }
    }
}
