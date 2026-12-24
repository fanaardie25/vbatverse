<?php

namespace Tests\Feature;

use App\Actions\ReviewMaterial;
use App\Actions\SaveContent;
use App\Actions\SaveQuiz;
use App\Actions\SaveSimulationCase;
use App\Filament\Resources\Lessons\Pages\ManageLessons;
use App\Filament\Resources\Quizzes\Pages\ManageQuizzes;
use App\Filament\Resources\SimulationCases\Pages\ManageSimulationCases;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\SimulationCase;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\CreatesCaseData;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class MaterialReviewTest extends TestCase
{
    use CreatesCaseData,CreatesLearningCourse,DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin = User::factory()->admin()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_review_belongs_to_current_revision(): void
    {
        [,,$lesson] = $this->classroom();
        [$quiz] = $this->quizFor($lesson);
        $case = app(SaveSimulationCase::class)->handle(new SimulationCase, $this->caseData($lesson));
        foreach ([[ManageLessons::class, $lesson], [ManageQuizzes::class, $quiz], [ManageSimulationCases::class, $case]] as [$page,$item]) {
            $action = TestAction::make('review')->table($item);
            Livewire::test($page)->callAction($action, ['confirmed' => false])->assertHasActionErrors(['confirmed']);
            Livewire::test($page)->callAction($action, ['confirmed' => true])->assertHasNoActionErrors();
            $this->assertSame($this->admin->id, $item->refresh()->reviewed_by);
            $this->assertNotNull($item->reviewed_at);
        }
        $this->assertSame('draft', $case->fresh()->status);
        $revision = $case->revision;
        $data = $this->caseData($lesson);
        $data['hidden_facts'] = 'Diperbarui';
        app(SaveSimulationCase::class)->handle($case, $data + ['revision' => $revision]);
        $this->assertNull($case->fresh()->reviewed_at);
        $this->assertThrows(fn () => app(ReviewMaterial::class)->handle($case, $revision), ValidationException::class);
    }

    public function test_impossible_evidence_and_invalid_diagnoses_block_review(): void
    {
        $lesson = Lesson::factory()->create();
        $review = app(ReviewMaterial::class);
        $original = $this->caseData($lesson);
        foreach (['missing', 'none', 'double', 'empty', 'no_outcome', 'blank'] as $condition) {
            $data = $original;
            switch ($condition) {
                case 'missing': $data['required_evidence'] = ['cable_only', 'adapter_test'];
                    break;
                case 'none': $data['choices'][2]['is_correct'] = false;
                    break;
                case 'double': $data['choices'][] = array_replace($data['choices'][2], ['code' => 'answer2']);
                    break;
                case 'empty': $data['required_evidence'] = [];
                    break;
                case 'no_outcome': $data['choices'][1]['outcome'] = null;
                    break;
                case 'blank': $data['complaint'] = '';
                    break;
            }
            $case = app(SaveSimulationCase::class)->handle(new SimulationCase, $data);
            $this->assertThrows(fn () => $review->handle($case, $case->revision), ValidationException::class);
            $this->assertNull($case->fresh()->reviewed_at);
        }
        $quiz = Quiz::factory()->create()->refresh();
        $this->assertThrows(fn () => $review->handle($quiz, $quiz->revision), ValidationException::class);
    }

    public function test_review_rechecks_admin_and_rejects_stale_dialog(): void
    {
        $lesson = Lesson::factory()->create()->refresh();
        $form = Livewire::test(ManageLessons::class)->mountAction(TestAction::make('review')->table($lesson));
        app(SaveContent::class)->handle($lesson, array_replace($lesson->toArray(), ['body' => 'Perubahan isi']), 'data');
        $form->fillForm(['confirmed' => true])->callMountedAction()->assertHasActionErrors(['confirmed']);
        $this->assertNull($lesson->fresh()->reviewed_by);
        User::whereKey($this->admin->id)->update(['role' => 'student']);
        $this->assertThrows(fn () => app(ReviewMaterial::class)->handle($lesson, $lesson->fresh()->revision), AuthorizationException::class);
    }

    public function test_status_only_preserves_review_but_lesson_content_or_quiz_choices_invalidate_it(): void
    {
        $lesson = Lesson::factory()->create()->refresh();
        $review = app(ReviewMaterial::class);
        $review->handle($lesson, $lesson->revision);
        $save = app(SaveContent::class);
        $lesson = $save->handle($lesson, array_replace($lesson->toArray(), ['status' => 'published']), 'data');
        $this->assertNotNull($lesson->fresh()->reviewed_at);
        $save->handle($lesson, array_replace($lesson->toArray(), ['body' => 'Contoh revisi']), 'data');
        $this->assertNull($lesson->fresh()->reviewed_by);

        [$quiz] = $this->quizFor($lesson);
        $quiz->refresh();
        $review->handle($quiz, $quiz->revision);
        $input = ['title' => $quiz->title, 'status' => 'draft', 'questions' => $quiz->editorData(), 'pass_percent' => $quiz->pass_percent, 'revision' => $quiz->revision];
        $quiz = app(SaveQuiz::class)->handle($quiz, $input);
        $this->assertNotNull($quiz->reviewed_at);
        $input['questions'][0]['options'][0]['label'] = 'Pilihan baru';
        $input['revision'] = $quiz->revision;
        $quiz = app(SaveQuiz::class)->handle($quiz, $input);
        $this->assertNull($quiz->reviewed_by);
    }

    public function test_saving_the_same_case_keeps_approval_but_changing_an_outcome_invalidates_it(): void
    {
        $input = $this->caseData(Lesson::factory()->create());
        $save = app(SaveSimulationCase::class);
        $case = $save->handle(new SimulationCase, $input);
        app(ReviewMaterial::class)->handle($case, $case->revision);
        $case = $save->handle($case, $input + ['revision' => $case->revision]);
        $this->assertSame($this->admin->id, $case->reviewed_by);
        $this->assertNotNull($case->reviewed_at);
        $input['choices'][1]['outcome'] = 'Hasil berubah';
        $case = $save->handle($case, $input + ['revision' => $case->revision]);
        $this->assertNull($case->reviewed_at);
        $this->assertNull($case->reviewed_by);
    }
}
