<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ShieldSeeder::class,
        ]);

        $this->call([
            LanguageSeeder::class,
            TypeSeeder::class,
            CategorySeeder::class,
            StatusSeeder::class,
            PositionSeeder::class,
        ]);
    }
}
