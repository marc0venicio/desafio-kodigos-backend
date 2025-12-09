<?php

namespace tests\Feature;

use tests\TestCase;
use backend\modules\os\models\Os;
use backend\modules\os\models\ChecklistItem;
use common\models\User;
use Yii;

final class OsChecklistSyncTest extends TestCase
{
    public function test_sync_checklist(): void
    {
        $user = new User();
        $user->email = 'sync@test.com';
        $user->username = 'Sync';
        $user->password_hash = Yii::$app->security->generatePasswordHash('123456');
        $user->generateAuthKey();
        $user->save();

        $token = $this->jwtForUser($user);

        $os = new Os();
        $os->user_id = $user->id;
        $os->description = 'OS';
        $os->status = 'open';
        $os->save();

        $item1 = new ChecklistItem(['os_id' => $os->id, 'label' => 'A', 'is_done' => false]);
        $item1->save();
        $item2 = new ChecklistItem(['os_id' => $os->id, 'label' => 'B', 'is_done' => false]);
        $item2->save();

        $response = $this->put("/os/{$os->id}", [
            'description' => 'Atualizada',
            'checklist' => [
                ['id' => $item1->id, 'label' => 'A updated', 'is_done' => true],
                ['label' => 'Novo item']
            ]
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $data = $response->json('checklist');

        expect($data)->toHaveCount(2);

        // item1 atualizado
        expect($data[0]['label'])->toBe('A updated');
        expect($data[0]['is_done'])->toBe(true);
    }
}
