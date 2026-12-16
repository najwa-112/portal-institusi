<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $title = fake()->unique()->sentence(6);
        $type = fake()->randomElement(['berita', 'pengumuman']);
        $isPublished = fake()->boolean(70);

        return [
            'user_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'type' => $type,
            'category' => $type === 'pengumuman' ? 'Pengumuman' : fake()->randomElement(['Akademik', 'Kemahasiswaan', 'Kemitraan', 'Kampus']),
            'excerpt' => fake()->paragraph(),
            'body' => fake()->paragraphs(3, true),
            'image_path' => null,
            'status' => $isPublished ? 'published' : 'draft',
            'published_at' => $isPublished ? fake()->dateTimeBetween('-2 months', 'now') : null,
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'berita',
            'category' => fake()->randomElement(['Akademik', 'Kemahasiswaan', 'Kemitraan', 'Kampus']),
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'pengumuman',
            'category' => 'Pengumuman',
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
