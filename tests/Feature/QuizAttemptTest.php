<?php

namespace Tests\Feature;

use App\Actions\StartQuiz;
use App\Actions\SubmitQuiz;
use App\Livewire\QuizPlayer;
use App\Models\QuizAttempt;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\CreatesLearningCourse;
use Tests\TestCase;

class QuizAttemptTest extends TestCase
{
    use CreatesLearningCourse,DatabaseTransactions;

    public function test_attempt_uses_private_snapshot_and_original_threshold(): void
    {
        [$student,$course,$lesson] = $this->classroom();
        [$quiz,$answers,$wrong] = $this->quizFor($lesson);
        $this->actingAs($student);
        $this->get('/courses/'.$course->slug.'/lessons/'.$lesson->id)->assertSee('Mulai kuis')->assertDontSee('is_correct');
        $player = Livewire::test(QuizPlayer::class, ['quizId' => $quiz->id])->call('start')
            ->assertSee('Pertanyaan 1')->assertDontSee('is_correct')->assertDontSee('correct_key');
        $attempt = QuizAttempt::sole();
        $this->assertSame($attempt->id, app(StartQuiz::class)->handle($student, $quiz)->id);
        $this->assertArrayNotHasKey('snapshot', $attempt->toArray());
        $quiz->update(['pass_percent' => 60]);
        $quiz->questions()->first()->update(['prompt' => 'Revisi']);
        $quiz->questions()->first()->options()->where('position', 1)->update(['is_correct' => false]);
        $quiz->questions()->first()->options()->where('position', 2)->update(['is_correct' => true]);
        $answers[array_key_last($answers)] = end($wrong);
        $player->set('answers', $answers)->call('submit')->assertSee('66,67')->assertSee('Belum lulus');
        $result = $attempt->refresh();
        $this->assertSame(2, $result->correct_count);
        $this->assertFalse($result->passed);
        $this->assertSame(3, $result->answers()->count());
        $this->assertSame(0, $student->progress()->count());
        $player->call('start')->assertSee('Revisi');
        $this->assertSame(2, QuizAttempt::count());
        $this->get('/profile')->assertOk()->assertSee('66,67');
    }

    public function test_answers_require_ownership_access_and_exact_options(): void
    {
        [$student,$course,$lesson] = $this->classroom('premium');
        [$quiz,$answers,$wrong] = $this->quizFor($lesson);
        $period = Subscription::factory()->for($student)->create();
        $this->actingAs($student);
        $attempt = app(StartQuiz::class)->handle($student, $quiz);
        $submit = app(SubmitQuiz::class);
        $foreign = $answers;
        $foreign[array_key_first($answers)] = end($answers);
        foreach ([[], array_slice($answers, 1, null, true), $answers + [999999 => 42], $foreign, array_fill_keys(array_keys($answers), 'abc')] as $invalid) {
            $this->assertThrows(fn () => $submit->handle($student, $attempt, $invalid), ValidationException::class);
        }
        $other = User::factory()->create();
        $other->enrollments()->create(['course_id' => $course->id, 'enrolled_at' => now()]);
        Subscription::factory()->for($other)->create();
        $this->actingAs($other);
        $this->assertThrows(fn () => $submit->handle($other, $attempt, $answers), AuthorizationException::class);
        $this->actingAs($student);
        $player = Livewire::test(QuizPlayer::class, ['quizId' => $quiz->id])->set('answers', $answers);
        $this->travelTo($period->ends_at);
        $player->call('submit')->assertForbidden();
        $this->assertNull($attempt->fresh()->submitted_at);
        $this->assertSame(0, $attempt->answers()->count());
        Subscription::factory()->for($student)->create();
        $quiz->update(['status' => 'archived']);
        $this->assertThrows(fn () => $submit->handle($student, $attempt, $answers), AuthorizationException::class);
        $quiz->update(['status' => 'published']);
        $lesson->update(['status' => 'draft']);
        $this->assertThrows(fn () => $submit->handle($student, $attempt, $answers), AuthorizationException::class);
    }

    public function test_submit_replay_keeps_original_answers_and_locked_history_is_summary_only(): void
    {
        [$student,$course,$lesson] = $this->classroom('premium');
        [$quiz,$answers,$wrong] = $this->quizFor($lesson);
        $period = Subscription::factory()->for($student)->create();
        $this->actingAs($student);
        $attempt = app(StartQuiz::class)->handle($student, $quiz);
        $submit = app(SubmitQuiz::class);
        $first = $submit->handle($student, $attempt, $answers);
        $result = $submit->handle($student, $attempt, $wrong);
        $this->assertSame(3, $result->answers()->count());
        $this->assertSame(3, $result->correct_count);
        $this->assertTrue($result->passed);
        $this->assertTrue($result->submitted_at->equalTo($first->submitted_at));
        $this->travelTo($period->ends_at);
        $this->get('/profile')->assertSee('100,00')->assertSee('Lulus')->assertDontSee('Pertanyaan 1')->assertDontSee($lesson->body);
        $this->actingAs(User::factory()->create())->get('/profile')->assertDontSee($quiz->title);
    }
}
