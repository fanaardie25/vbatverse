<?php

namespace Tests\Feature;

use App\Actions\StartQuiz;
use App\Actions\SubmitQuiz;
use App\Livewire\LessonTools;
use App\Models\Achievement;
use App\Models\RewardGrant;
use App\Models\Subscription;
use App\Models\UserAchievement;
use Database\Seeders\AchievementSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class RewardGrantTest extends TestCase
{
    use CreatesLearningCourse,DatabaseTransactions;

    public function test_completion_and_pass_pay_once(): void
    {
        $this->travelTo('2026-12-24 16:59:59');
        [$student,,$lesson] = $this->classroom();
        [$quiz,$answers,$wrong] = $this->quizFor($lesson);
        $this->actingAs($student);
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $lesson->id]);
        $tools->call('complete')->call('complete');
        $this->assertSame(10, (int) $student->rewards()->sum('xp'));
        $this->assertSame(0, (int) $student->rewards()->sum('coins'));
        $submit = app(SubmitQuiz::class);
        $start = app(StartQuiz::class);
        $attempt = $start->handle($student, $quiz);
        $submit->handle($student, $attempt, $answers);
        $this->assertSame(1, $student->activityDays()->count());
        $this->travelTo('2026-12-24 17:00:00');
        $tools->call('complete');
        $submit->handle($student, $attempt, $answers);
        $submit->handle($student, $start->handle($student, $quiz), $wrong);
        $this->assertSame(1, $student->activityDays()->count());
        $submit->handle($student, $start->handle($student, $quiz), $answers);
        $this->assertSame(['2026-12-24', '2026-12-25'], $student->activityDays()->orderBy('activity_date')->pluck('activity_date')->all());
        $this->assertSame(30, (int) $student->rewards()->sum('xp'));
        $this->assertSame(2, (int) $student->rewards()->sum('coins'));
        $this->assertSame(2, $student->achievements()->count());
        $this->assertSame($quiz->id, $student->rewards()->where('event_type', 'quiz_passed')->sole()->source_id);
        $this->assertSame(2, $student->rewards()->count());
        $copy = $student->rewards()->first()->replicate();
        $this->assertThrows(fn () => $copy->save(), UniqueConstraintViolationException::class);
    }

    public function test_migration_never_backfills_old_progress_and_expiry_denies_new_rewards(): void
    {
        [$student,,$lesson] = $this->classroom('premium');
        $period = Subscription::factory()->for($student)->create();
        $student->progress()->create(['lesson_id' => $lesson->id, 'completed_at' => now()->subMonth()]);
        $this->actingAs($student);
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $lesson->id])->call('complete');
        $this->travelTo($period->ends_at);
        $tools->call('complete')->assertForbidden();
        $this->assertSame(0, $student->rewards()->count());
        $this->assertSame(0, $student->activityDays()->count());
        $this->assertSame(0, $student->achievements()->count());
    }

    public function test_badge_write_failure_rolls_back_quiz_answers_grant_and_day(): void
    {
        [$student,,$lesson] = $this->classroom();
        [$quiz,$answers] = $this->quizFor($lesson);
        $this->actingAs($student);
        $attempt = app(StartQuiz::class)->handle($student, $quiz);
        Event::listen('eloquent.creating: '.UserAchievement::class, fn () => throw new \RuntimeException('Uji rollback'));
        $this->assertThrows(fn () => app(SubmitQuiz::class)->handle($student, $attempt, $answers), \RuntimeException::class);
        $this->assertNull($attempt->refresh()->submitted_at);
        $this->assertSame(0, $attempt->answers()->count());
        $this->assertSame(0, $student->rewards()->count());
        $this->assertSame(0, $student->activityDays()->count());
    }

    public function test_definitions_are_repeatable_and_never_create_balances(): void
    {
        $this->seed(AchievementSeeder::class);
        $this->seed(AchievementSeeder::class);
        $this->assertSame(2, Achievement::whereIn('code', ['first_lesson', 'first_quiz'])->count());
        $this->assertSame(0, RewardGrant::count());
    }
}
