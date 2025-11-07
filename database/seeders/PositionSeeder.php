<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'name' => 'Ketua',
                'name_en' => 'Chairperson',
                'level' => 1,
            ],
            [
                'name' => 'Wakil Ketua',
                'name_en' => 'Vice Chairperson',
                'level' => 2,
            ],
            [
                'name' => 'Sekretaris',
                'name_en' => 'Secretary',
                'level' => 3,
            ],
            [
                'name' => 'Bendahara',
                'name_en' => 'Treasurer',
                'level' => 4,
            ],
            [
                'name' => 'Ketua Departemen',
                'name_en' => 'Department Head',
                'level' => 5,
            ],
            [
                'name' => 'Anggota',
                'name_en' => 'Member',
                'level' => 6,
            ],
        ]);
    }
}
