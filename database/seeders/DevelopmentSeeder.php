<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DevelopmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $admin = User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@ummi.ac.id',
        ]);
        $admin->assignRole('admin');

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@ummi.ac.id',
        ]);

        $user->assignRole('user');

        $this->call([
            CompanySeeder::class,
            VisionSeeder::class,
            MissionSeeder::class,

            CategorySeeder::class,
            PostSeeder::class,
            PostTranslationSeeder::class,
            WrittenSeeder::class,

            DepartmentSeeder::class,
            MemberSeeder::class,
        ]);
    }
}
