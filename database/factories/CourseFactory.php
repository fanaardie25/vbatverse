<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return ['category_id' => Category::factory(), 'title' => fake()->sentence(), 'slug' => fake()->unique()->slug(), 'summary' => fake()->sentence(), 'access_type' => 'free', 'status' => 'draft'];
    }
}
