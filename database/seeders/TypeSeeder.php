<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('types')->insert([
            [
                'id' => \App\Models\Type::NEWS,
                'name' => 'Berita',
                'name_en' => 'News',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => \App\Models\Type::ANNOUNCEMENT,
                'name' => 'Pengumuman',
                'name_en' => 'Announcement',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => \App\Models\Type::WRITTEN_WORK,
                'name' => 'Karya Tulis',
                'name_en' => 'Written Work',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
        ]);
    }
}
