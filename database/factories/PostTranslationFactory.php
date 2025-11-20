<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PostTranslation>
 */
class PostTranslationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'post_id' => \App\Models\Post::whereDoesntHave('postTranslations')->inRandomOrder()->first()?->id ?? \App\Models\Post::factory(),
            'language_id' => \App\Models\Language::where('code', \App\Models\Language::INDONESIAN)->first()->id ?? \App\Models\Language::factory(),
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(3, true),
            'created_by' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
            'updated_by' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
        ];
    }
}
