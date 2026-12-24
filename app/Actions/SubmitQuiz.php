<?php

namespace App\Actions;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class SubmitQuiz
{
    public function handle(User $student, QuizAttempt $attempt, array $answers): QuizAttempt
    {
        abort_unless($student->id === auth()->id(), 403);

        return app(TrackLearning::class)->withAccess($attempt->quiz->lesson_id, function (User $actor, $lesson) use ($attempt, $answers) {
            $quiz = Quiz::where('lesson_id', $lesson->id)->sharedLock()->findOrFail($attempt->quiz_id);
            $current = QuizAttempt::where('quiz_id', $quiz->id)->lockForUpdate()->findOrFail($attempt->id);
            $current->setRelation('quiz', $quiz);
            Gate::forUser($actor)->authorize('submit', $current);
            if ($current->submitted_at) {
                return $current;
            }
            $questions = $current->snapshot['questions'];
            if (count($answers) !== count($questions)) {
                throw ValidationException::withMessages(['answers' => 'Jawab semua soal sebelum mengirim.']);
            }

            $rows = [];
            $correct = 0;
            foreach ($questions as $key => $question) {
                $choice = $answers[$key] ?? null;
                if (! (is_string($choice) || is_int($choice)) || ! array_key_exists($choice, $question['options'])) {
                    throw ValidationException::withMessages(['answers' => 'Periksa kembali pilihan untuk setiap soal.']);
                }
                $right = (int) $choice === $question['correct_key'];
                $correct += (int) $right;
                $rows[] = ['question_key' => $key, 'option_key' => (int) $choice, 'is_correct' => $right];
            }
            $current->answers()->createMany($rows);
            $current->forceFill([
                'correct_count' => $correct, 'submitted_at' => now(),
                'passed' => $correct * 100 >= count($questions) * $current->snapshot['pass_percent'],
            ])->save();
            $current->rewardGranted = app(GrantReward::class)->quiz($actor, $current);

            return $current;
        });
    }
}
