<?php

namespace tests\Feature;

use tests\TestCase;
use common\models\User;
use Yii;

final class OsCreateTest extends TestCase
{
    public function test_create_os(): void
    {
        $user = new User();
        $user->email = 'os@test.com';
        $user->username = 'Creator';
        $user->password_hash = Yii::$app->security->generatePasswordHash('123456');
        $user->generateAuthKey();
        $user->save();

        $token = $this->jwtForUser($user);

        $res = $this->post('/os', [
            'description' => 'Teste de OS',
            'checklist' => [
                ['label' => 'Item 1'],
                ['label' => 'Item 2']
            ]
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $this->assertEquals('Teste de OS', $res->json('description'));
        $this->assertCount(2, $res->json('checklist'));
    }
}
