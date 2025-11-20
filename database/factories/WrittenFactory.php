<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Written>
 */
class WrittenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(5, true),
            'featured_image' => $this->faker->optional()->imageUrl(),
            'published_at' => $this->faker->optional()->date(),
            'status_id' => \App\Models\Status::inRandomOrder()->first()->id ?? \App\Models\Status::factory(),
            'created_by' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
            'updated_by' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
        ];
    }
}
