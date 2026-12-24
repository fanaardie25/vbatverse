<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizAttemptFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'quiz_id' => Quiz::factory(), 'started_at' => now(), 'question_count' => 1,
            'snapshot' => ['title' => 'Contoh', 'pass_percent' => 70, 'questions' => [1 => ['prompt' => 'Pilih A', 'options' => [1 => 'A', 2 => 'B'], 'correct_key' => 1]]]];
    }
}
