<?php

namespace App\Http\Controllers;

use App\Actions\TrackLearning;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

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
        $summary = null;
        if ($canStudy) {
            $summary = app(TrackLearning::class)->summary($student->enrollments()->where('course_id', $course->id)->firstOrFail());
            $course->load(['chapters' => fn ($q) => $q->where('status', 'published')
                ->whereHas('lessons', fn ($lessons) => $lessons->where('status', 'published'))
                ->with(['lessons' => fn ($lessons) => $lessons->select(['id', 'chapter_id', 'title', 'kind'])->where('status', 'published')])]);
        }

        return response()->view('courses.show', compact('course', 'enrolled', 'canStudy', 'summary'))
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
        app(TrackLearning::class)->visit($lesson);

        return response()->view('courses.lesson', compact('course', 'lesson'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function index(Request $request): View
    {
        $request->validate(['access' => ['nullable', 'in:free,premium'], 'category' => ['nullable', 'integer', 'min:1']]);
        $courses = Course::with('category')->where('status', 'published')
            ->when($request->filled('access'), fn ($q) => $q->where('access_type', $request->input('access')))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            ->latest('id')->paginate(12)->withQueryString();
        $categories = Category::whereHas('courses', fn ($q) => $q->where('status', 'published'))->orderBy('name')->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function resume(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('study', $course);
        $enrollment = $request->user()->enrollments()->where('course_id', $course->id)->firstOrFail();
        $next = app(TrackLearning::class)->summary($enrollment)['next'];

        return $next ? to_route('courses.lesson', [$course->slug, $next]) : to_route('courses.show', $course->slug);
    }
}
