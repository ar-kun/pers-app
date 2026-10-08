<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\RequiresDevelopmentEnvironment;
use Illuminate\Database\Seeder;

class PostTranslationSeeder extends Seeder
{
    use RequiresDevelopmentEnvironment;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->requireDevelopmentEnvironment();

        \App\Models\PostTranslation::factory()->count(20)->create();
    }
}
