<?php

namespace Tests;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;

trait CreatesLearningCourse
{
    protected function classroom(string $access = 'free'): array
    {
        $course = Course::factory()->create(['access_type' => $access, 'status' => 'published']);
        $chapter = Chapter::factory()->for($course)->create(['status' => 'published', 'position' => 1]);
        $lesson = Lesson::factory()->for($chapter)->create(['status' => 'published', 'position' => 1]);
        $student = User::factory()->create();
        $enrollment = $student->enrollments()->create(['course_id' => $course->id, 'enrolled_at' => now()]);

        return [$student, $course, $lesson, $enrollment];
    }
}
