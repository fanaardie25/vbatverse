<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LearningPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, Model $record): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, Model $record): bool
    {
        return $user->isActiveAdmin();
    }

    public function delete(User $user, Model $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function enroll(User $user, Course $course): bool
    {
        return $user->is_active && $user->role === 'student' && $course->isPublished()
          && ($course->access_type === 'free' || $user->hasActiveSubscription());
    }

    public function study(User $user, Course $course): bool
    {
        return $this->enroll($user, $course) && $user->enrollments()->where('course_id', $course->id)->exists();
    }

    public function learn(User $user, Lesson $lesson): bool
    {
        return $lesson->status === 'published' && $lesson->chapter->status === 'published' && $this->study($user, $lesson->chapter->course);
    }

    public function takeQuiz(User $user, Quiz $quiz): bool
    {
        return $quiz->status === 'published' && $this->learn($user, $quiz->lesson);
    }
}
