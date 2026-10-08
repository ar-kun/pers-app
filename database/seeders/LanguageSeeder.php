<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('languages')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'English',
                'code' => 'en',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
            [
                'id' => 2,
                'name' => 'Indonesian',
                'code' => 'id',
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => null,
                'updated_by' => null,
            ],
        ]);
    }
}
