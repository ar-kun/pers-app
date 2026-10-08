<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\RequiresDevelopmentEnvironment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    use RequiresDevelopmentEnvironment;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->requireDevelopmentEnvironment();

        DB::table('departments')->insert([
            [
                'id' => 1,
                'name' => 'Badan Pembina Harian',
                'name_en' => 'Daily Supervisory Board',
                'slug' => 'daily-supervisory-board',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Artistik',
                'name_en' => 'Artistic',
                'slug' => 'artistic',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 3,
                'name' => 'Editor',
                'name_en' => 'Editor',
                'slug' => 'editor',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 4,
                'name' => 'Redaksi',
                'name_en' => 'Editorial',
                'slug' => 'editorial',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 5,
                'name' => 'Sumber Daya Manusia',
                'name_en' => 'Human Resources',
                'slug' => 'human-resources',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
        ]);
    }
}
