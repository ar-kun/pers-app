<?php

namespace Database\Seeders;

use App\Models\User;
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

        $pers = User::factory()->create([
            'name' => 'UPM UMMI',
            'email' => 'pers@ummi.ac.id',
            'password' => \Illuminate\Support\Facades\Hash::make('UPM@UMMI2025!'),
        ]);
        $pers->assignRole('super_admin');

        $this->call([
            LanguageSeeder::class,
            TypeSeeder::class,
            CategorySeeder::class,
            StatusSeeder::class,
            PositionSeeder::class,
        ]);
    }
}
