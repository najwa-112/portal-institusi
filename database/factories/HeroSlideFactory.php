<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge' => 'Portal Resmi',
            'title' => fake()->sentence(6),
            'subtitle' => fake()->paragraph(),
            'cta_label' => 'Selengkapnya',
            'cta_url' => '/profil',
            'secondary_label' => 'Lihat Berita',
            'secondary_url' => '/berita',
            'image_path' => null,
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
