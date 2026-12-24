<?php

namespace App\Actions;

use App\Models\Achievement;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\RewardGrant;
use App\Models\User;
use App\Models\UserAchievement;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use LogicException;

final class GrantReward
{
    // TrackLearning holds the student row lock throughout both result and reward writes.
    public function lesson(User $student, LessonProgress $progress): bool
    {
        if (! $progress->wasRecentlyCreated) {
            return false;
        }
        $this->checkTransaction($student, $progress->user_id);

        return $this->record($student, RewardGrant::LESSON, $progress->lesson_id, $progress->completed_at);
    }

    public function quiz(User $student, QuizAttempt $attempt): bool
    {
        if (! $attempt->passed || ! $attempt->wasChanged('submitted_at')) {
            return false;
        }
        $this->checkTransaction($student, $attempt->user_id);

        return $this->record($student, RewardGrant::QUIZ, $attempt->quiz_id, $attempt->submitted_at);
    }

    private function checkTransaction(User $student, int $owner): void
    {
        if (DB::transactionLevel() < 1) {
            throw new LogicException('A reward requires the active learning transaction.');
        }
        abort_unless($student->id === $owner && auth()->id() === $owner && $student->is_active && $student->role === 'student', 403);
    }

    private function record(User $student, string $type, int $source, CarbonInterface $at): bool
    {
        [$xp,$coins,$badge] = match ($type) {
            RewardGrant::LESSON => [10, 0, 'first_lesson'],
            RewardGrant::QUIZ => [20, 2, 'first_quiz'],
        };
        $grant = $student->rewards()->firstOrCreate(
            ['event_type' => $type, 'source_id' => $source],
            ['xp' => $xp, 'coins' => $coins, 'granted_at' => $at]
        );
        $student->activityDays()->firstOrCreate(['activity_date' => $at->copy()->setTimezone('Asia/Jakarta')->toDateString()]);
        $definition = Achievement::where('code', $badge)->sole();
        UserAchievement::firstOrCreate(['user_id' => $student->id, 'achievement_id' => $definition->id], ['earned_at' => $at]);

        return $grant->wasRecentlyCreated;
    }
}
