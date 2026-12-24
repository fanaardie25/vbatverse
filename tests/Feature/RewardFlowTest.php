<?php

namespace Tests\Feature;

use App\Livewire\LessonTools;
use App\Livewire\QuizPlayer;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class RewardFlowTest extends TestCase
{
    use CreatesLearningCourse,DatabaseTransactions;

    public function test_reward_feedback_follows_the_actual_grant(): void
    {
        [$student,,$lesson] = $this->classroom();
        [$quiz,$answers,$wrong] = $this->quizFor($lesson);
        $this->actingAs($student);
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $lesson->id]);
        $tools->call('complete')->assertSee('+10 XP');
        $tools->call('complete')->assertDontSee('+10 XP');
        $player = Livewire::test(QuizPlayer::class, ['quizId' => $quiz->id]);
        $player->call('start')->set('answers', $wrong)->call('submit')->assertDontSee('+20 XP')->assertSee('Belum lulus');
        $player->call('start')->set('answers', $answers)->call('submit')->assertSee('+20 XP')->assertSee('+2 koin');
        $player->call('submit')->assertDontSee('+20 XP');
        $player->call('start')->set('answers', $answers)->call('submit')->assertDontSee('+20 XP')->assertSee('Hadiah kuis sudah diterima');
        $this->get('/rewards')->assertOk()->assertSee('30 XP')->assertSee('2 koin')->assertSee('1 hari')
            ->assertSee('70 XP lagi')->assertSee('Kuis pertama')->assertSee('Langkah pertama');
        $this->assertSame(2, $student->rewards()->count());
    }

    public function test_premium_access_is_checked_before_both_grants(): void
    {
        [$student,,$lesson] = $this->classroom('premium');
        [$quiz,$answers] = $this->quizFor($lesson);
        $this->actingAs($student);
        $period = Subscription::factory()->for($student)->create();
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $lesson->id]);
        $player = Livewire::test(QuizPlayer::class, ['quizId' => $quiz->id])->call('start')->set('answers', $answers);
        $this->travelTo($period->ends_at);
        $tools->call('complete')->assertForbidden();
        $player->call('submit')->assertForbidden();
        $this->assertSame(0, $student->rewards()->count());
        $this->assertSame(0, $student->activityDays()->count());
    }
}
