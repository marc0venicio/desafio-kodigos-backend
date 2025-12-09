<?php

namespace tests\Feature;

use tests\TestCase;
use common\models\User;
use Yii;

final class AuthTest extends TestCase
{
    public function test_login_success(): void
    {
        $user = new User();
        $user->email = 'login@test.com';
        $user->username = 'Tester';
        $user->password_hash = Yii::$app->security->generatePasswordHash('123456');
        $user->generateAuthKey();
        $user->save(false);

        $response = $this->post('/auth/login', [
            'email' => 'login@test.com',
            'password' => '123456',
        ], [
            'CONTENT_TYPE' => 'application/json',
        ]);

        $this->assertNotEmpty($response->json('token'));
        $this->assertEquals($user->email, $response->json('user')['email']);
    }
}
