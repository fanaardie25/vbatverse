<?php

namespace App\Support;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

final class LearningMetrics
{
    public static function counts(): array
    {
        $students = User::where('role', 'student')->where('is_active', true);

        return [
            'students' => (clone $students)->count(),
            'courses' => Course::where('status', 'published')->count(),
            'enrollments' => Enrollment::count(),
            'subscribers' => $students->whereHas('subscriptions', fn ($query) => $query->active())->count(),
        ];
    }
}
