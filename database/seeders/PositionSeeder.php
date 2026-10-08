<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('positions')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'Ketua',
                'name_en' => 'Chairperson',
                'level' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 2,
                'name' => 'Wakil Ketua',
                'name_en' => 'Vice Chairperson',
                'level' => 2,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 3,
                'name' => 'Sekretaris',
                'name_en' => 'Secretary',
                'level' => 3,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 4,
                'name' => 'Bendahara',
                'name_en' => 'Treasurer',
                'level' => 4,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 5,
                'name' => 'Ketua Departemen',
                'name_en' => 'Department Head',
                'level' => 5,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 6,
                'name' => 'Anggota',
                'name_en' => 'Member',
                'level' => 6,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
        ]);
    }
}
