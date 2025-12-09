<?php

namespace tests\Feature;

use tests\TestCase;
use common\models\User;
use backend\modules\os\models\Os;
use Yii;

final class OsListTest extends TestCase
{
    public function test_list_with_pagination(): void
    {
        $user = new User();
        $user->email = 'list@test.com';
        $user->username = 'Lister';
        $user->password_hash = Yii::$app->security->generatePasswordHash('123456');
        $user->generateAuthKey();
        $user->save();

        $token = $this->jwtForUser($user);

        // criar várias OS
        foreach (range(1, 20) as $i) {
            $os = new Os();
            $os->user_id = $user->id;
            $os->description = "OS $i";
            $os->status = 'open';
            $os->save();
        }

        $response = $this->get("/os?page=2&per_page=5", [
            "Authorization" => "Bearer $token"
        ]);

        expect($response->json('meta')['page'])->toBe(2);
        expect($response->json('data'))->toHaveCount(5);
    }
}
