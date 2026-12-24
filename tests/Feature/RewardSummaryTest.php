<?php

namespace Tests\Feature;

use App\Livewire\LessonTools;
use App\Models\RewardGrant;
use App\Models\Subscription;
use App\Models\User;
use App\Support\RewardSummary;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class RewardSummaryTest extends TestCase
{
    use CreatesLearningCourse,DatabaseTransactions;

    public function test_level_and_streak_across_jakarta_midnight_and_full_gap(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student);
        $this->travelTo('2026-12-24 16:59:59');
        $empty = RewardSummary::forStudent($student);
        $this->assertSame([0, 0, 1, 0], [$empty['xp'], $empty['coins'], $empty['level'], $empty['streak']]);
        RewardGrant::factory()->count(9)->for($student)->create();
        $this->assertSame(1, RewardSummary::forStudent($student)['level']);
        RewardGrant::factory()->for($student)->create();
        foreach (['2026-12-20', '2026-12-23', '2026-12-24'] as $date) {
            $student->activityDays()->create(['activity_date' => $date]);
        }
        $summary = RewardSummary::forStudent($student);
        $this->assertSame(2, $summary['level']);
        $this->assertSame(100, $summary['xp']);
        $this->assertSame(2, $summary['streak']);
        $this->travelTo('2026-12-24 17:00:00');
        $this->assertSame(2, RewardSummary::forStudent($student)['streak']);
        $this->travelTo('2026-12-25 17:00:00');
        $this->assertSame(0, RewardSummary::forStudent($student)['streak']);
    }

    public function test_public_top_ten_excludes_inactive_admin_and_zero_xp_without_exposing_identity(): void
    {
        $this->get('/leaderboard')->assertOk()->assertSee('Belum ada siswa');
        $zero = User::factory()->create();
        $students = User::factory()->count(11)->create();
        foreach ($students as $student) {
            RewardGrant::factory()->for($student)->create();
        }
        $winner = $students->last();
        RewardGrant::factory()->for($winner)->create();
        foreach ([User::factory()->admin()->create(), User::factory()->create(['is_active' => false])] as $excluded) {
            RewardGrant::factory()->count(3)->for($excluded)->create();
        }
        $leaders = RewardSummary::leaders();
        $this->assertCount(10, $leaders);
        $this->assertSame(20, $leaders->first()['xp']);
        $this->assertSame(RewardSummary::alias($winner->id), $leaders->first()['alias']);
        $this->assertSame(RewardSummary::alias($students->first()->id), $leaders[1]['alias']);
        $this->assertSame(RewardSummary::alias($students[8]->id), $leaders->last()['alias']);
        $this->get('/leaderboard')->assertOk()->assertSee($leaders[0]['alias'])->assertDontSee($winner->email)
            ->assertDontSee($winner->name)->assertDontSee(RewardSummary::alias($zero->id));
    }

    public function test_student_history_is_private_and_remains_available_after_expiry(): void
    {
        [$student,,$lesson] = $this->classroom('premium');
        $period = Subscription::factory()->for($student)->create();
        $this->get('/rewards')->assertRedirect('/login');
        $this->actingAs($student);
        Livewire::test(LessonTools::class, ['lessonId' => $lesson->id])->call('complete');
        $this->travelTo($period->ends_at);
        $this->get('/profile')->assertSee('Hadiah saya');
        $this->get('/rewards')->assertOk()->assertSee('10 XP')->assertSee('Langkah pertama')
            ->assertSee('Pelajaran selesai')->assertDontSee($lesson->body)->assertDontSee($lesson->title);
        $this->actingAs(User::factory()->create())->get('/rewards?user_id='.$student->id)
            ->assertOk()->assertSee('Belum ada hadiah')->assertDontSee('Langkah pertama');
        $this->actingAs(User::factory()->admin()->create())->get('/rewards')->assertForbidden();
    }
}
