<?php

namespace App\Livewire;

use App\Actions\StartQuiz;
use App\Actions\SubmitQuiz;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class QuizPlayer extends Component
{
    #[Locked]
    public int $quizId;

    #[Locked]
    public ?int $attemptId = null;

    public array $answers = [];

    private bool $rewardGranted = false;

    private function quiz(): Quiz
    {
        $quiz = Quiz::findOrFail($this->quizId);
        $this->authorize('takeQuiz', $quiz);

        return $quiz;
    }

    private function attempt(): ?QuizAttempt
    {
        return $this->attemptId === null ? null : QuizAttempt::where('user_id', auth()->id())->where('quiz_id', $this->quizId)->findOrFail($this->attemptId);
    }

    public function mount(int $quizId): void
    {
        $this->quizId = $quizId;
        $this->quiz();
        $this->attemptId = QuizAttempt::where('user_id', auth()->id())->where('quiz_id', $quizId)->whereNull('submitted_at')->value('id');
    }

    public function start(): void
    {
        $quiz = $this->quiz();
        $this->attemptId = app(StartQuiz::class)->handle(auth()->user(), $quiz)->id;
        $this->answers = [];
        $this->resetValidation();
    }

    public function submit(): void
    {
        $this->quiz();
        $attempt = $this->attempt();
        abort_unless($attempt, 403);
        $result = app(SubmitQuiz::class)->handle(auth()->user(), $attempt, $this->answers);
        $this->rewardGranted = $result->rewardGranted;
        $this->answers = [];
    }

    public function render(): View
    {
        $quiz = $this->quiz();
        $attempt = $this->attempt();
        $questions = [];
        if ($attempt && ! $attempt->submitted_at) {
            foreach ($attempt->snapshot['questions'] as $id => $question) {
                $questions[$id] = ['prompt' => $question['prompt'], 'options' => $question['options']];
            }
        }

        return view('livewire.quiz-player', [
            'rewardGranted' => $this->rewardGranted,
            'questions' => $questions,
            'title' => $attempt?->snapshot['title'] ?? $quiz->title,
            'threshold' => $attempt?->snapshot['pass_percent'] ?? $quiz->pass_percent,
            'result' => $attempt?->submitted_at ? $attempt : null,
        ]);
    }
}
