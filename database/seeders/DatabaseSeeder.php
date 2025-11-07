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
            'email' => 'persummi@ummi.ac.id',
        ]);
        $pers->assignRole('super_admin');

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@ummi.ac.id',
        ]);

        $user->assignRole('user');

        $this->call([
            LanguageSeeder::class,
        ]);
    }
}
