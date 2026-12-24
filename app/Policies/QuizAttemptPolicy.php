<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;

class QuizAttemptPolicy
{
    public function submit(User $student, QuizAttempt $attempt): bool
    {
        return $student->id === $attempt->user_id && $student->can('takeQuiz', $attempt->quiz);
    }
}
