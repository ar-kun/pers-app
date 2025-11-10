<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'photo' => $this->faker->optional()->imageUrl(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => $this->faker->optional()->phoneNumber(),
            'date_of_birth' => $this->faker->optional()->date(),
            'bio' => $this->faker->optional()->paragraphs(3, true),
            'bio_en' => $this->faker->optional()->paragraphs(3, true),
            'social_instagram' => $this->faker->optional()->userName(),
            'social_twitter' => $this->faker->optional()->userName(),
            'social_linkedin' => $this->faker->optional()->userName(),
            'position_id' => \App\Models\Position::inRandomOrder()->first()->id ?? \App\Models\Position::factory(),
            'department_id' => \App\Models\Department::inRandomOrder()->first()->id ?? \App\Models\Department::factory(),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}
