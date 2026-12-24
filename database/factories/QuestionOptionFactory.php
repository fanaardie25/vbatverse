<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionOptionFactory extends Factory
{
    public function definition(): array
    {
        return ['question_id' => Question::factory(), 'label' => fake()->sentence(), 'is_correct' => false, 'position' => fake()->unique()->numberBetween(1, 999999)];
    }
}
