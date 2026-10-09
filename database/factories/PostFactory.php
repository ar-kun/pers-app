<?php

namespace Database\Factories;

use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = Status::whereIn('id', [Status::APPROVED, Status::PUBLISHED, Status::ARCHIVED, Status::PENDING])->inRandomOrder()->first()?->id ?? Status::factory();

        return [
            'slug' => $this->faker->unique()->slug(),
            'published_at' => in_array($status, [Status::PUBLISHED, Status::ARCHIVED], true) ? $this->faker->date() : null,
            'image' => $this->faker->optional()->imageUrl(),
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id ?? \App\Models\Category::factory(),
            'type_id' => \App\Models\Type::inRandomOrder()->first()->id ?? \App\Models\Type::factory(),
            'status_id' => $status,
            'created_by' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
            'updated_by' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
        ];
    }
}
