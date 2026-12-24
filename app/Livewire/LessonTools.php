<?php

namespace App\Livewire;

use App\Actions\GrantReward;
use App\Actions\TrackLearning;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class LessonTools extends Component
{
    #[Locked]
    public int $lessonId;

    private bool $rewardGranted = false;

    public function complete(): void
    {
        $this->rewardGranted = app(TrackLearning::class)->withAccess($this->lessonId, function (User $user, Lesson $lesson) {
            $progress = $user->progress()->firstOrCreate(['lesson_id' => $lesson->id], ['completed_at' => now()]);

            return app(GrantReward::class)->lesson($user, $progress);
        });
    }

    public function bookmark(bool $saved): void
    {
        app(TrackLearning::class)->withAccess($this->lessonId, function (User $user, Lesson $lesson) use ($saved) {
            if ($saved) {
                $user->bookmarks()->firstOrCreate(['lesson_id' => $lesson->id]);
            } else {
                $user->bookmarks()->where('lesson_id', $lesson->id)->delete();
            }
        });
    }

    public function render(): View
    {
        $lesson = Lesson::findOrFail($this->lessonId);
        $this->authorize('learn', $lesson);
        $user = auth()->user();

        return view('livewire.lesson-tools', [
            'rewardGranted' => $this->rewardGranted,
            'saved' => $user->bookmarks()->where('lesson_id', $lesson->id)->exists(),
            'done' => $user->progress()->where('lesson_id', $lesson->id)->exists(),
            'next' => app(TrackLearning::class)->summary($user->enrollments()->where('course_id', $lesson->chapter->course_id)->firstOrFail())['next'],
            'course' => $lesson->chapter->course,
        ]);
    }
}
