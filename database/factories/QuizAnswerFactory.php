<?php

namespace Database\Factories;

use App\Models\QuizAttempt;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizAnswerFactory extends Factory
{
    public function definition(): array
    {
        return ['quiz_attempt_id' => QuizAttempt::factory(), 'question_key' => 1, 'option_key' => 1, 'is_correct' => true];
    }
}
