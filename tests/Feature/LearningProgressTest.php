<?php

namespace Tests\Feature;

use App\Actions\TrackLearning;
use App\Livewire\LessonTools;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class LearningProgressTest extends TestCase
{
    use CreatesLearningCourse, DatabaseTransactions;

    public function test_public_catalog_filters_only_published_summaries(): void
    {
        [, $course,$lesson] = $this->classroom();
        [,$premium] = $this->classroom('premium');
        $draft = Course::factory()->create();
        $this->get('/courses')->assertOk()->assertSee($course->title)->assertSee($premium->title)->assertDontSee($draft->title)->assertDontSee($lesson->body);
        $this->get('/courses?access=free')->assertSee($course->title)->assertDontSee($premium->title);
        $this->get('/courses?category='.$premium->category_id)->assertSee($premium->title)->assertDontSee($course->title);
    }

    public function test_progress_counts_visible_lessons_once_and_resumes_last_open_unfinished_lesson(): void
    {
        [$student,$course,$first,$enrollment] = $this->classroom();
        $next = Lesson::factory()->for($first->chapter)->create(['position' => 2, 'status' => 'published']);
        $url = '/courses/'.$course->slug;
        $this->actingAs($student)->get($url.'/lessons/'.$next->id)->assertOk()->assertSee('Tandai selesai');
        $this->get($url.'/continue')->assertRedirect($url.'/lessons/'.$next->id);
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $first->id]);
        $tools->call('complete')->call('complete');
        $this->assertSame(1, $student->progress()->count());
        $summary = app(TrackLearning::class)->summary($enrollment->refresh());
        $this->assertSame(50, $summary['percent']);
        $this->assertSame($next->id, $summary['next']?->id);
        $this->get($url)->assertSee('50%');
        $next->update(['status' => 'archived']);
        $this->get($url.'/continue')->assertRedirect($url);
        $this->get($url)->assertSee('100%');
        $first->chapter->update(['status' => 'draft']);
        $this->assertSame(0, app(TrackLearning::class)->summary($enrollment)['percent']);
    }

    public function test_bookmarks_are_private_and_repeatable(): void
    {
        [$student,,$lesson] = $this->classroom();
        $this->actingAs($student);
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $lesson->id]);
        $tools->call('bookmark', true)->call('bookmark', true);
        $this->assertSame(1, $student->bookmarks()->count());
        $this->get('/profile')->assertSee($lesson->title);
        $this->actingAs(User::factory()->create())->get('/profile')->assertDontSee($lesson->title);
        Livewire::test(LessonTools::class, ['lessonId' => $lesson->id])->assertForbidden();
        $this->actingAs($student);
        $tools->call('bookmark', false);
        $this->assertSame(0, $student->bookmarks()->count());
    }

    public function test_expiry_blocks_mutations_and_hides_bookmarks(): void
    {
        [$student,$course,$lesson] = $this->classroom('premium');
        $period = Subscription::factory()->for($student)->create();
        $this->actingAs($student);
        $tools = Livewire::test(LessonTools::class, ['lessonId' => $lesson->id])->call('bookmark', true);
        $this->travelTo($period->ends_at);
        $tools->call('complete')->assertForbidden();
        $this->get('/courses/'.$course->slug.'/continue')->assertForbidden();
        $this->get('/profile')->assertDontSee($lesson->title);
        $this->assertSame(0, $student->progress()->count());
        $this->assertSame(1, $student->bookmarks()->count());
    }
}
