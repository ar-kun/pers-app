<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mission>
 */
class MissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::inRandomOrder()->first()->id ?? \App\Models\Company::factory(),
            'content' => $this->faker->text(),
            'language_id' => \App\Models\Language::where('code', \App\Models\Language::INDONESIAN)->first()->id ?? \App\Models\Language::factory(),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
