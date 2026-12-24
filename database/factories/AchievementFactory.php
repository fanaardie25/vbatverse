<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AchievementFactory extends Factory
{
    public function definition(): array
    {
        return ['code' => fake()->unique()->lexify('example_??????'), 'name' => 'Contoh lencana', 'description' => 'Contoh untuk pengujian'];
    }
}
