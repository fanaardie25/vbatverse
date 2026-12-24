<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function show(Request $request, Course $course): Response
    {
        abort_unless($course->isPublished(), 404);
        $student = $request->user();
        if (! $student) {
            $request->session()->put('entry_course', $course->id);
        }
        $enrolled = $student?->enrollments()->where('course_id', $course->id)->exists() ?? false;
        $canStudy = Gate::allows('study', $course);
        if ($canStudy) {
            $course->load(['chapters' => fn ($q) => $q->where('status', 'published')
                ->whereHas('lessons', fn ($lessons) => $lessons->where('status', 'published'))
                ->with(['lessons' => fn ($lessons) => $lessons->select(['id', 'chapter_id', 'title', 'kind'])->where('status', 'published')])]);
        }

        return response()->view('courses.show', compact('course', 'enrolled', 'canStudy'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function enroll(Request $request, Course $course): RedirectResponse
    {
        DB::transaction(function () use ($request, $course) {
            $student = User::lockForUpdate()->findOrFail($request->user()->id);
            $current = Course::sharedLock()->findOrFail($course->id);
            abort_unless($current->isPublished(), 404);
            Gate::forUser($student)->authorize('enroll', $current);
            $student->enrollments()->firstOrCreate(['course_id' => $current->id], ['enrolled_at' => now()]);
        }, 3);

        return to_route('courses.show', $course->slug);
    }

    public function lesson(Course $course, Lesson $lesson): Response
    {
        abort_unless($course->isPublished() && $lesson->status === 'published'
          && $lesson->chapter->course_id === $course->id && $lesson->chapter->status === 'published', 404);
        Gate::authorize('study', $course);

        return response()->view('courses.lesson', compact('course', 'lesson'))
            ->header('Cache-Control', 'private, no-store');
    }
}
