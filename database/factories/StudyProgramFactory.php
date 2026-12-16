<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Program Studi '.fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'code' => strtoupper(fake()->bothify('??-###')),
            'level' => fake()->randomElement(['Diploma III', 'Sarjana Terapan']),
            'department' => fake()->randomElement(['Teknik Sipil & Kebumian', 'Teknik Mesin & Elektro', 'Akuntansi & Administrasi Bisnis']),
            'department_description' => fake()->sentence(),
            'accreditation' => fake()->randomElement(['Baik', 'Baik Sekali', 'Unggul']),
            'description' => fake()->paragraph(),
            'image_path' => null,
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
