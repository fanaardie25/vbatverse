<?php

namespace App\Actions;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class StartQuiz
{
    public function handle(User $student, Quiz $quiz): QuizAttempt
    {
        abort_unless($student->id === auth()->id(), 403);

        return app(TrackLearning::class)->withAccess($quiz->lesson_id, function (User $actor, $lesson) use ($quiz) {
            $quiz = Quiz::where('lesson_id', $lesson->id)->sharedLock()->findOrFail($quiz->id);
            Gate::forUser($actor)->authorize('takeQuiz', $quiz);
            $active = QuizAttempt::where('user_id', $actor->id)->where('quiz_id', $quiz->id)->whereNull('submitted_at')->lockForUpdate()->first();
            if ($active) {
                return $active;
            }

            $questions = [];
            foreach ($quiz->questions()->sharedLock()->with(['options' => fn ($q) => $q->sharedLock()])->get() as $question) {
                $keys = $question->options->where('is_correct', true);
                if ($keys->count() !== 1 || $question->options->count() < 2) {
                    throw ValidationException::withMessages(['quiz' => 'Soal belum siap. Hubungi pengajar.']);
                }
                $questions[$question->id] = [
                    'prompt' => $question->prompt,
                    'options' => $question->options->pluck('label', 'id')->all(),
                    'correct_key' => $keys->first()->id,
                ];
            }
            if (! $questions) {
                throw ValidationException::withMessages(['quiz' => 'Kuis belum memiliki soal.']);
            }

            return QuizAttempt::create([
                'user_id' => $actor->id, 'quiz_id' => $quiz->id, 'started_at' => now(), 'question_count' => count($questions),
                'snapshot' => ['title' => $quiz->title, 'pass_percent' => $quiz->pass_percent, 'questions' => $questions],
            ]);
        });
    }
}
