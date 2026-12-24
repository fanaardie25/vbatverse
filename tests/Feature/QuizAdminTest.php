<?php

namespace Tests\Feature;

use App\Actions\SaveQuiz;
use App\Filament\Resources\Quizzes\Pages\ManageQuizzes;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Database\Seeders\LearningSeeder;
use Database\Seeders\QuizSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class QuizAdminTest extends TestCase
{
    use CreatesLearningCourse, DatabaseTransactions;

    private function data(Lesson $lesson): array
    {
        return ['lesson_id' => $lesson->id, 'title' => 'Contoh uji', 'status' => 'draft', 'pass_percent' => 70, 'questions' => [
            ['prompt' => 'Pilih A', 'options' => [['label' => 'A', 'is_correct' => true], ['label' => 'B', 'is_correct' => false]]],
        ]];
    }

    public function test_admin_manages_quiz_and_answers_in_panel(): void
    {
        [$student,,$lesson] = $this->classroom();
        $this->actingAs($student)->get('/admin/quizzes')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/quizzes')->assertOk();
        $undo = Repeater::fake();
        try {
            $data = $this->data($lesson);
            Livewire::test(ManageQuizzes::class)->callAction('create', $data)->assertHasNoActionErrors();
            $quiz = Quiz::whereLessonId($lesson->id)->firstOrFail();
            $this->assertSame(70, $quiz->pass_percent);
            $this->assertSame(1, $quiz->questions()->firstOrFail()->options()->where('is_correct', true)->count());
            Livewire::test(ManageQuizzes::class)->callAction('create', $data)->assertHasActionErrors(['lesson_id']);
            $edit = TestAction::make('edit')->table($quiz);
            Livewire::test(ManageQuizzes::class)->callAction($edit, ['status' => 'published', 'pass_percent' => 80])->assertHasNoActionErrors();
            $this->assertSame('published', $quiz->refresh()->status);
            $this->assertSame(80, $quiz->pass_percent);
            $this->assertSame('A', $quiz->questions()->first()->options()->first()->label);
        } finally {
            $undo();
        }
    }

    public function test_publish_requires_one_key_per_question_and_rejects_stale_changes(): void
    {
        [,,$lesson] = $this->classroom();
        $this->actingAs(User::factory()->admin()->create());
        $save = app(SaveQuiz::class);
        $input = $this->data($lesson);
        $quiz = $save->handle(new Quiz, $input);
        $input['status'] = 'published';
        $input['revision'] = $quiz->revision;
        foreach ([[], [false], [true], [false, false], [true, true]] as $keys) {
            $bad = $input;
            $bad['questions'][0]['options'] = collect($keys)->map(fn ($key, $i) => ['label' => 'Opsi '.$i, 'is_correct' => $key])->all();
            $this->assertThrows(fn () => $save->handle($quiz, $bad), ValidationException::class);
        }
        $this->assertThrows(fn () => $save->handle($quiz, array_replace($input, ['questions' => []])), ValidationException::class);
        $this->assertSame('draft', $quiz->fresh()->status);
        $save->handle($quiz, $input);
        $this->assertThrows(fn () => $save->handle($quiz, array_replace($input, ['status' => 'draft'])), ValidationException::class);
        $this->assertSame('published', $quiz->fresh()->status);
    }

    public function test_quiz_example_is_draft_repeatable_and_preserves_edits(): void
    {
        $this->seed(LearningSeeder::class);
        $this->seed(QuizSeeder::class);
        $quiz = Quiz::firstOrFail();
        $this->assertSame('draft', $quiz->status);
        $this->assertGreaterThanOrEqual(2, $quiz->questions()->count());
        $quiz->update(['title' => 'Draf saya']);
        $this->seed(QuizSeeder::class);
        $this->assertSame(1, Quiz::count());
        $this->assertSame('Draf saya', $quiz->fresh()->title);
    }
}
