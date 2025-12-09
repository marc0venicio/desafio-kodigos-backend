<?php

declare(strict_types=1);

namespace backend\seeds;

final class DatabaseSeeder
{
    public static function run(): void
    {
        UserSeeder::run();
        OsSeeder::run();
    }
}
