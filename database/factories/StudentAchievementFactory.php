<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentAchievement>
 */
class StudentAchievementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'type' => fake()->randomElement(['prestasi', 'kegiatan']),
            'description' => fake()->paragraph(),
            'image_path' => null,
            'event_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'is_published' => true,
        ];
    }

    public function prestasi(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'prestasi']);
    }

    public function kegiatan(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'kegiatan']);
    }
}
