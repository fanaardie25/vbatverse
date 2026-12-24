<?php

namespace Tests\Feature;

use App\Actions\SaveContent;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Chapters\Pages\ManageChapters;
use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Filament\Resources\Lessons\Pages\ManageLessons;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Support\YouTube;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use DatabaseTransactions;

    public function test_youtube_accepts_only_exact_https_video_urls(): void
    {
        $id = 'aB3d_5-8Jkk';
        foreach (["https://youtu.be/$id?t=1", "https://www.youtube.com/watch?v=$id", "https://youtube.com/embed/$id"] as $url) {
            $this->assertSame($id, YouTube::id($url));
        }
        foreach (["http://youtu.be/$id", "https://youtube.com.evil.test/watch?v=$id", "https://evil.test@youtu.be/$id", 'https://youtu.be/short', "https://youtu.be/$id/other", '<iframe>', 'https://youtube.com/watch?v[]=abc'] as $url) {
            $this->assertNull(YouTube::id($url));
        }
    }

    public function test_admin_can_build_and_publish_a_course_but_not_hide_its_last_lesson(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Livewire::test(ManageCategories::class)->callAction('create', ['name' => 'Dasar', 'slug' => 'dasar'])->assertHasNoActionErrors();
        $category = Category::whereSlug('dasar')->firstOrFail();
        $input = ['title' => 'Kursus Uji', 'slug' => 'kursus-uji', 'summary' => 'Contoh', 'category_id' => $category->id, 'access_type' => 'free', 'status' => 'draft'];
        Livewire::test(ManageCourses::class)->callAction('create', $input)->assertHasNoActionErrors();
        $course = Course::whereSlug('kursus-uji')->firstOrFail();
        $edit = TestAction::make('edit')->table($course);
        Livewire::test(ManageCourses::class)->callAction($edit, ['status' => 'published'])->assertHasActionErrors(['status']);
        $chapterData = ['title' => 'Bab A', 'course_id' => $course->id, 'position' => 1, 'status' => 'published'];
        Livewire::test(ManageChapters::class)->callAction('create', $chapterData)->assertHasNoActionErrors();
        Livewire::test(ManageChapters::class)->callAction('create', $chapterData)->assertHasActionErrors(['position']);
        $chapter = $course->chapters()->firstOrFail();
        $input = ['chapter_id' => $chapter->id, 'position' => 1, 'status' => 'published', 'title' => 'Video A', 'kind' => 'video', 'youtube_url' => 'https://example.org/watch?v=aB3d_5-8Jkk'];
        Livewire::test(ManageLessons::class)->callAction('create', $input)->assertHasActionErrors(['youtube_url']);
        $input['youtube_url'] = 'https://youtu.be/aB3d_5-8Jkk';
        Livewire::test(ManageLessons::class)->callAction('create', $input)->assertHasNoActionErrors();
        $lesson = $chapter->lessons()->firstOrFail();
        $this->assertSame('aB3d_5-8Jkk', $lesson->youtube_id);
        Livewire::test(ManageCourses::class)->callAction($edit, ['status' => 'published'])->assertHasNoActionErrors();
        $this->assertTrue($course->fresh()->isPublished());
        Livewire::test(ManageLessons::class)->callAction(TestAction::make('edit')->table($lesson), ['status' => 'archived'])->assertHasActionErrors(['status']);
        $this->assertSame('published', $lesson->fresh()->status);
        Livewire::test(ManageChapters::class)->callAction(TestAction::make('edit')->table($chapter), ['status' => 'draft'])->assertHasActionErrors(['status']);
    }

    public function test_student_cannot_manage_content_and_text_must_be_filled(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['categories', 'courses', 'chapters', 'lessons'] as $page) {
            $this->get('/admin/'.$page)->assertForbidden();
        }
        $this->actingAs(User::factory()->admin()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $chapter = Chapter::factory()->create();
        $data = ['title' => 'Teks', 'chapter_id' => $chapter->id, 'position' => 1, 'kind' => 'text', 'status' => 'draft'];
        Livewire::test(ManageLessons::class)->callAction('create', $data)->assertHasActionErrors(['body']);
        Livewire::test(ManageLessons::class)->callAction('create', $data + ['body' => 'Contoh'])->assertHasNoActionErrors();
        $this->assertSame('Contoh', Lesson::whereChapterId($chapter->id)->firstOrFail()->body);
    }

    public function test_admin_can_open_all_learning_pages_and_replace_a_video_with_text(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        foreach (['categories', 'courses', 'chapters', 'lessons', 'subscription-plans', 'subscriptions'] as $page) {
            $this->get('/admin/'.$page)->assertOk();
        }
        $lesson = Lesson::factory()->create(['kind' => 'video', 'youtube_id' => 'aB3d_5-8Jkk', 'body' => null]);
        Livewire::test(ManageLessons::class)->callAction(TestAction::make('edit')->table($lesson), ['kind' => 'text', 'body' => 'Contoh revisi'])->assertHasNoActionErrors();
        $this->assertNull($lesson->refresh()->youtube_id);
        $this->assertSame('Contoh revisi', $lesson->body);
        Livewire::test(ManageLessons::class)->callAction(TestAction::make('edit')->table($lesson), ['kind' => 'video', 'youtube_url' => 'https://youtu.be/aB3d_5-8Jkk'])->assertHasNoActionErrors();
        $this->assertNull($lesson->refresh()->body);
        $this->assertSame('aB3d_5-8Jkk', $lesson->youtube_id);
    }

    public function test_content_save_rechecks_admin_after_role_change_during_request(): void
    {
        $this->actingAs($admin = User::factory()->admin()->create());
        $course = Course::factory()->create();
        User::whereKey($admin->id)->update(['role' => 'student']);
        $this->assertThrows(fn () => app(SaveContent::class)->handle($course, ['title' => 'Perubahan tanpa izin'], 'data'), AuthorizationException::class);
        $this->assertSame($course->title, $course->fresh()->title);
    }
}
