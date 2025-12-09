<?php

declare(strict_types=1);

namespace backend\commands;

use yii\console\Controller;
use backend\seeds\DatabaseSeeder;

final class SeedController extends Controller
{
    public function actionRun(): void
    {
        DatabaseSeeder::run();
        echo "Seeders executados com sucesso.\n";
    }
}
