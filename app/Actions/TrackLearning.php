<?php

namespace App\Actions;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TrackLearning
{
    public function summary(Enrollment $enrollment): array
    {
        $course = $enrollment->course;
        $visible = $course->chapters()->where('status', 'published')
            ->with(['lessons' => fn ($q) => $q->where('status', 'published')->select(['id', 'chapter_id', 'title', 'position', 'kind'])])
            ->get()->flatMap->lessons;
        $done = $enrollment->user->progress()->whereIn('lesson_id', $visible->pluck('id'))->pluck('lesson_id');
        $todo = $visible->whereNotIn('id', $done);

        return [
            'total' => $visible->count(),
            'count' => $done->count(),
            'percent' => $visible->isEmpty() ? 0 : intdiv(100 * $done->count(), $visible->count()),
            'next' => $todo->firstWhere('id', $enrollment->last_lesson_id) ?? $todo->first(),
            'finished' => $done->all(),
        ];
    }

    public function withAccess(int $lessonId, callable $action): mixed
    {
        abort_unless(auth()->check(), 403);
        $courseId = Lesson::findOrFail($lessonId)->chapter->course_id;

        return DB::transaction(function () use ($lessonId, $action, $courseId) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $course = Course::sharedLock()->findOrFail($courseId);
            $lesson = Lesson::with('chapter.course')->findOrFail($lessonId);
            abort_unless($lesson->chapter->course_id === $course->id, 404);
            Gate::forUser($user)->authorize('learn', $lesson);
            $enrollment = $user->enrollments()->where('course_id', $course->id)->firstOrFail();

            return $action($user, $lesson, $enrollment);
        }, 3);
    }

    public function visit(Lesson $lesson): void
    {
        $this->withAccess($lesson->id, function (User $user, Lesson $current, Enrollment $enrollment) {
            $enrollment->last_lesson_id = $current->id;
            $enrollment->save();
        });
    }
}
