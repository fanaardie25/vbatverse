<?php

namespace Tests\Feature;

use App\Filament\Widgets\LearningStats;
use App\Models\Course;
use App\Models\Subscription;
use App\Models\User;
use App\Support\LearningMetrics;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class LearningStatsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_counts_unique_active_subscribers_and_all_enrollments(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->assertSame([0, 0, 0, 0], array_values(LearningMetrics::counts()));
        $a = User::factory()->create();
        $b = User::factory()->create();
        $disabled = User::factory()->create(['is_active' => false]);
        $published = Course::factory()->create(['status' => 'published']);
        $archive = Course::factory()->create(['status' => 'archived']);
        Course::factory()->create();
        foreach ([[$a, $published], [$a, $archive], [$b, $published]] as [$student,$course]) {
            $student->enrollments()->create(['course_id' => $course->id, 'enrolled_at' => now()]);
        }
        Subscription::factory()->count(2)->for($a)->create();
        Subscription::factory()->for($disabled)->create();
        Subscription::factory()->for($b)->create(['starts_at' => now()->addHour()]);
        Subscription::factory()->for($b)->create(['starts_at' => now()->subDay(), 'ends_at' => now()]);
        Subscription::factory()->for($b)->create(['revoked_at' => now()]);
        $this->assertSame([2, 1, 3, 1], array_values(LearningMetrics::counts()));
        $this->get('/admin')->assertOk()->assertSee('Siswa aktif')->assertSee('Kursus terbit')->assertSee('Pendaftaran kursus')->assertSee('Siswa berlangganan');
    }

    public function test_student_cannot_read_admin_metrics(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->assertFalse(LearningStats::canView());
        Livewire::test(LearningStats::class)->assertForbidden();
    }

    public function test_dashboard_rechecks_admin_on_updates(): void
    {
        $this->actingAs($admin = User::factory()->admin()->create());
        $widget = Livewire::test(LearningStats::class)->assertSee('Siswa aktif');
        User::whereKey($admin->id)->update(['is_active' => false]);
        $widget->call('$refresh')->assertForbidden();
    }
}
