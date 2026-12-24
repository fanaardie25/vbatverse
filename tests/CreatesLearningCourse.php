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

    protected function quizFor(Lesson $lesson): array
    {
        $quiz = $lesson->quiz()->create(['title' => 'Contoh uji nilai', 'pass_percent' => 67, 'status' => 'published']);
        $keys = [];
        $wrong = [];
        foreach (range(1, 3) as $i) {
            $question = $quiz->questions()->create(['prompt' => 'Pertanyaan '.$i, 'position' => $i]);
            $keys[$question->id] = $question->options()->create(['position' => 1, 'label' => 'Pilihan A', 'is_correct' => true])->id;
            $wrong[$question->id] = $question->options()->create(['position' => 2, 'label' => 'Pilihan B', 'is_correct' => false])->id;
        }

        return [$quiz, $keys, $wrong];
    }
}
