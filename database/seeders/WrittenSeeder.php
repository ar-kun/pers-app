<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\RequiresDevelopmentEnvironment;
use Illuminate\Database\Seeder;

class WrittenSeeder extends Seeder
{
    use RequiresDevelopmentEnvironment;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->requireDevelopmentEnvironment();

        \App\Models\Written::factory()->count(5)->create();
    }
}
