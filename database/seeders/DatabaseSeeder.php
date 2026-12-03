<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Заполнение базы данных приложением.
     */
    public function run(): void
    {
        $this->call([
            GodSeeder::class,
        ]);
    }
}
