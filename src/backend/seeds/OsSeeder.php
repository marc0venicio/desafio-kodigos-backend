<?php

declare(strict_types=1);

namespace backend\seeds;

use backend\modules\os\models\Os;
use backend\modules\os\models\ChecklistItem;
use backend\modules\os\models\OsPhoto;
use common\models\User;

final class OsSeeder
{
    public static function run(int $osPerUser = 5): void
    {
        $faker = \Faker\Factory::create();

        // Busca TODOS os usuários existentes
        $users = User::find()->all();

        if (!$users) {
            echo "Nenhum usuário encontrado. Rode UserSeeder primeiro.\n";
            return;
        }

        foreach ($users as $user) {
            for ($i = 0; $i < $osPerUser; $i++) {

                $os = new Os();
                $os->user_id = $user->id;  // ← AQUI FICA CERTO
                $os->description = $faker->sentence(6);
                $os->status = $faker->randomElement(['open', 'closed']);
                $os->created_at = date('c');
                $os->updated_at = date('c');

                if (!$os->save()) {
                    var_dump($os->errors);
                    throw new \RuntimeException('Falha ao criar OS.');
                }

                // Checklist
                foreach (range(1, rand(2, 5)) as $x) {
                    $item = new ChecklistItem();
                    $item->os_id = $os->id;
                    $item->label = $faker->sentence(3);
                    $item->is_done = $faker->boolean();
                    $item->save();
                }

                // Fotos fake
                if ($faker->boolean(40)) {
                    $photo = new OsPhoto();
                    $photo->os_id = $os->id;
                    $photo->path = "/uploads/os/example_" . uniqid() . ".jpg";
                    $photo->created_at = date('c');
                    $photo->save();
                }
            }
        }
    }
}
