<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DevelopmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CompanySeeder::class,
            VisionSeeder::class,
            MissionSeeder::class,
        ]);
    }
}
