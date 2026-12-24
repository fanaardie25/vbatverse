<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\LearningSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CourseAccessTest extends TestCase
{
    use DatabaseTransactions;

    private function lesson(string $access = 'free'): Lesson
    {
        $course = Course::factory()->create(['status' => 'published', 'access_type' => $access]);
        $chapter = Chapter::factory()->for($course)->create(['status' => 'published']);

        return Lesson::factory()->for($chapter)->create(['status' => 'published', 'body' => '<script>contoh()</script>']);
    }

    public function test_course_summary_is_public_but_enrollment_is_required_and_idempotent(): void
    {
        $lesson = $this->lesson();
        $course = $lesson->chapter->course;
        $url = '/courses/'.$course->slug;
        $content = $url.'/lessons/'.$lesson->id;
        $this->get($url)->assertOk()->assertSee($course->title)->assertDontSee('contoh()');
        $this->get($content)->assertRedirect('/login');
        $this->actingAs($student = User::factory()->create())->get($content)->assertForbidden();
        $this->get($url)->assertSee('Daftar kursus');
        $this->post($url.'/enroll')->assertRedirect($url);
        $this->post($url.'/enroll')->assertRedirect($url);
        $this->assertSame(1, $student->enrollments()->count());
        $this->get($url)->assertOk()->assertSee($lesson->title);
        $this->get($content)->assertOk()->assertSee($lesson->body)->assertDontSee($lesson->body, false);
        $this->get('/profile')->assertSee($course->title);
        $course->update(['access_type' => 'premium']);
        $this->get($content)->assertForbidden();
        $this->get($url)->assertDontSee($lesson->title)->assertSee('Langganan');
    }

    public function test_premium_checks_the_exact_period_on_each_request_and_keeps_enrollment(): void
    {
        $lesson = $this->lesson('premium');
        $lesson->update(['kind' => 'video', 'youtube_id' => 'aB3d_5-8Jkk', 'body' => null]);
        $url = '/courses/'.$lesson->chapter->course->slug;
        $content = $url.'/lessons/'.$lesson->id;
        $this->actingAs($student = User::factory()->create());
        $this->post($url.'/enroll')->assertForbidden();
        $this->assertSame(0, $student->enrollments()->count());
        $period = Subscription::factory()->for($student)->create(['starts_at' => now()->addMinute()]);
        $this->post($url.'/enroll')->assertForbidden();
        $this->travelTo($period->starts_at);
        $this->post($url.'/enroll')->assertRedirect($url);
        $this->get($content)->assertOk()->assertSee('https://www.youtube-nocookie.com/embed/aB3d_5-8Jkk', false);
        $this->travelTo($period->ends_at);
        $this->get($content)->assertForbidden()->assertDontSee('aB3d_5-8Jkk');
        $this->assertSame(1, $student->enrollments()->count());
        $renewed = Subscription::factory()->for($student)->create();
        $this->get($content)->assertOk();
        $renewed->forceFill(['revoked_at' => now()])->save();
        $this->get($content)->assertForbidden();
    }

    public function test_parent_status_cross_course_links_and_student_ownership_are_enforced(): void
    {
        $lesson = $this->lesson();
        $course = $lesson->chapter->course;
        $url = '/courses/'.$course->slug;
        $content = $url.'/lessons/'.$lesson->id;
        $this->actingAs($student = User::factory()->create())->post($url.'/enroll')->assertRedirect();
        $this->get($url.'/lessons/'.$this->lesson()->id)->assertNotFound();
        $this->actingAs(User::factory()->create())->get($content)->assertForbidden();
        $this->actingAs($student);
        $lesson->update(['status' => 'draft']);
        $this->get($content)->assertNotFound();
        $lesson->update(['status' => 'published']);
        $lesson->chapter->update(['status' => 'archived']);
        $this->get($content)->assertNotFound();
        $lesson->chapter->update(['status' => 'published']);
        $course->update(['status' => 'draft']);
        $this->get($url)->assertNotFound();
        $this->post($url.'/enroll')->assertNotFound();
        $this->get($content)->assertNotFound();
    }

    public function test_example_seeder_is_repeatable_and_not_public(): void
    {
        $this->seed(LearningSeeder::class);
        $this->seed(LearningSeeder::class);
        $this->assertSame(1, Course::whereSlug('contoh-diagnosis-dasar')->count());
        $this->get('/courses/contoh-diagnosis-dasar')->assertNotFound();
    }

    public function test_shared_course_returns_after_login_and_lesson_is_not_cached(): void
    {
        $lesson = $this->lesson('premium');
        $course = $lesson->chapter->course;
        $student = User::factory()->create(['password' => 'test-login-only']);
        $url = route('courses.show', $course->slug);
        $this->get($url)->assertOk();
        $this->post('/login', ['email' => $student->email, 'password' => 'test-login-only'])->assertRedirect($url);
        Subscription::factory()->for($student)->create();
        foreach ([$lesson, $this->lesson('premium')] as $item) {
            $slug = $item->chapter->course->slug;
            $this->post(route('courses.enroll', $slug))->assertRedirect();
            $response = $this->get(route('courses.lesson', [$slug, $item]))->assertOk();
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }
    }
}
