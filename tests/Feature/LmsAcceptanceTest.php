<?php

namespace Tests\Feature;

use App\Actions\ReviewMaterial;
use App\Actions\SaveQuiz;
use App\Actions\SaveSimulationCase;
use App\Filament\Resources\Quizzes\Pages\ManageQuizzes;
use App\Livewire\LessonTools;
use App\Livewire\QuizPlayer;
use App\Models\Quiz;
use App\Models\SimulationCase;
use App\Models\User;
use App\Support\LearningMetrics;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\CreatesCaseData;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class LmsAcceptanceTest extends TestCase
{
    use CreatesCaseData,CreatesLearningCourse,DatabaseTransactions;

    public function test_reviewed_material_can_be_studied_without_exposing_the_case(): void
    {
        [$student,$course,$lesson,$enrollment] = $this->classroom();
        $this->actingAs($admin = User::factory()->admin()->create())->get('/admin')->assertOk();
        $quiz = app(SaveQuiz::class)->handle(new Quiz, [
            'title' => 'Contoh kuis penerimaan', 'lesson_id' => $lesson->id, 'status' => 'draft', 'pass_percent' => 70,
            'questions' => [['prompt' => 'Pilih satu', 'options' => [['label' => 'Satu', 'is_correct' => true], ['label' => 'Dua', 'is_correct' => false]]]],
        ]);
        Livewire::test(ManageQuizzes::class)->callAction(TestAction::make('review')->table($quiz), ['confirmed' => true])->assertHasNoActionErrors();
        Livewire::test(ManageQuizzes::class)->callAction(TestAction::make('edit')->table($quiz), ['status' => 'published'])->assertHasNoActionErrors();
        $this->assertSame($admin->id, $quiz->refresh()->reviewed_by);
        $case = app(SaveSimulationCase::class)->handle(new SimulationCase, $this->caseData($lesson));
        app(ReviewMaterial::class)->handle($case, $case->revision);
        $this->assertSame('draft', $case->fresh()->status);
        $this->assertSame([1, 1, 1, 0], array_values(LearningMetrics::counts()));
        $url = '/courses/'.$course->slug;
        $this->actingAs($student)->get('/courses')->assertSee($course->title);
        $this->post($url.'/enroll')->assertRedirect($url);
        $this->get($url.'/lessons/'.$lesson->id)->assertSee($quiz->title)->assertDontSee($case->hidden_facts)->assertDontSee('cable_only');
        Livewire::test(LessonTools::class, ['lessonId' => $lesson->id])->call('bookmark', true)->call('complete');
        $question = $quiz->questions()->sole();
        Livewire::test(QuizPlayer::class, ['quizId' => $quiz->id])->call('start')->set('answers', [$question->id => $question->options()->first()->id])->call('submit')->assertSee('100,00');
        $this->get('/profile')->assertSee('Lulus')->assertSee($lesson->title);
        $this->get('/admin/simulation-cases')->assertForbidden();
    }
}
