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

        // Resolve an unused post/language after each insert, not all factory states up front.
        for ($i = 0; $i < 20; $i++) {
            \App\Models\PostTranslation::factory()->create();
        }
    }
}
