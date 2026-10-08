<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'Internal',
                'name_en' => 'Internal',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 2,
                'name' => 'Mitra Media',
                'name_en' => 'Media Partner',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 3,
                'name' => 'Organisasi',
                'name_en' => 'Organization',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 4,
                'name' => 'Universitas',
                'name_en' => 'University',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 5,
                'name' => 'Karya Tulis',
                'name_en' => 'Written Work',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
        ]);
    }
}
