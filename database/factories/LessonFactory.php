<?php

namespace Database\Factories;

use App\Models\Chapter;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    public function definition(): array
    {
        return ['chapter_id' => Chapter::factory(), 'title' => fake()->sentence(), 'position' => fake()->unique()->numberBetween(1, 99999), 'status' => 'draft', 'kind' => 'text', 'body' => fake()->paragraph()];
    }
}
