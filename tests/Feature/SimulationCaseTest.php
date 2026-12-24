<?php

namespace Tests\Feature;

use App\Actions\SaveSimulationCase;
use App\Filament\Resources\SimulationCases\Pages\ManageSimulationCases;
use App\Models\Lesson;
use App\Models\SimulationCase;
use App\Models\User;
use Database\Seeders\LearningSeeder;
use Database\Seeders\SimulationCaseSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Repeater;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\CreatesCaseData;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class SimulationCaseTest extends TestCase
{
    use CreatesCaseData,CreatesLearningCourse,DatabaseTransactions;

    public function test_case_remains_private_and_editable(): void
    {
        [$student,$course,$lesson] = $this->classroom();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/simulation-cases')->assertOk();
        $undo = Repeater::fake();
        try {
            Livewire::test(ManageSimulationCases::class)->callAction('create', $this->caseData($lesson))->assertHasNoActionErrors();
            $case = SimulationCase::sole();
            $this->assertSame('draft', $case->status);
            $this->assertNull($case->reviewed_at);
            $this->assertSame(['ask', 'test', 'answer'], $case->choices()->pluck('code')->all());
            Livewire::test(ManageSimulationCases::class)->callAction(TestAction::make('edit')->table($case), ['title' => 'Draf kedua'])->assertHasNoActionErrors();
            $this->assertSame('Draf kedua', $case->refresh()->title);
            $this->assertSame(3, $case->choices()->count());
            $this->assertSame('cable_only', $case->choices()->whereCode('test')->sole()->evidence_code);
            $this->assertTrue($case->choices()->whereCode('answer')->sole()->is_correct);
        } finally {
            $undo();
        }
        $this->actingAs($student)->get('/admin/simulation-cases')->assertForbidden();
        $this->get('/courses/'.$course->slug.'/lessons/'.$lesson->id)->assertOk()->assertDontSee($case->hidden_facts)->assertDontSee($case->title);
        $this->assertThrows(fn () => app(SaveSimulationCase::class)->handle(new SimulationCase, $this->caseData($lesson)), AuthorizationException::class);
    }

    public function test_only_server_controls_status_and_revision_and_rejects_invalid_codes(): void
    {
        $this->actingAs($admin = User::factory()->admin()->create());
        $service = app(SaveSimulationCase::class);
        $data = $this->caseData(Lesson::factory()->create());
        $case = $service->handle(new SimulationCase, $data + ['status' => 'published', 'reviewed_by' => $admin->id, 'reviewed_at' => now()]);
        $this->assertSame('draft', $case->status);
        $this->assertNull($case->reviewed_by);
        $this->assertNull($case->reviewed_at);
        $data['revision'] = $case->revision;
        foreach ([[1, 'code', 'ask'], [0, 'is_correct', true], [2, 'evidence_code', 'fake'], [1, 'kind', 'script']] as [$i,$key,$value]) {
            $bad = $data;
            $bad['choices'][$i][$key] = $value;
            $this->assertThrows(fn () => $service->handle($case, $bad), ValidationException::class);
        }
        $this->assertSame(3, $case->refresh()->choices()->count());
        $data['choices'] = array_reverse($data['choices']);
        $service->handle($case, $data);
        $this->assertSame(['answer', 'test', 'ask'], $case->choices()->pluck('code')->all());
        $this->assertThrows(fn () => $service->handle($case, $data), ValidationException::class);
    }

    public function test_example_uses_single_cable_evidence(): void
    {
        $this->seed(LearningSeeder::class);
        $this->seed(SimulationCaseSeeder::class);
        $case = SimulationCase::sole();
        $this->assertSame(['cable_only'], $case->required_evidence);
        $this->assertNull($case->choices()->whereCode('both')->firstOrFail()->evidence_code);
        $this->assertSame('cable', $case->choices()->where('evidence_code', 'cable_only')->sole()->code);
        $this->assertSame('draft', $case->status);
        $this->assertNull($case->reviewed_at);
        $case->update(['title' => 'Draf pengguna']);
        $this->seed(SimulationCaseSeeder::class);
        $this->assertSame('Draf pengguna', SimulationCase::sole()->title);
    }
}
