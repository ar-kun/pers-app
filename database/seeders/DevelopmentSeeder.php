<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Concerns\RequiresDevelopmentEnvironment;
use Illuminate\Database\Seeder;

class DevelopmentSeeder extends Seeder
{
    use RequiresDevelopmentEnvironment;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->requireDevelopmentEnvironment();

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

            PostSeeder::class,
            PostTranslationSeeder::class,
            WrittenSeeder::class,

            DepartmentSeeder::class,
            MemberSeeder::class,
        ]);
    }
}
