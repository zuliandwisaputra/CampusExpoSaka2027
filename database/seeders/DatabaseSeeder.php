<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PanitiaSeeder::class,
            KontenAwalSeeder::class,
            RundownSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
