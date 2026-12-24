@extends('account.layout', ['title' => $lesson->title, 'wide' => true])
@section('content')
    <p class="mb-5 text-sm text-slate-600 wrap-anywhere">{{ $course->title }} · {{ $lesson->chapter->title }}</p>
    <article class="space-y-3 leading-relaxed">
        @include('components.lesson-content')
    </article>
    <livewire:lesson-tools :lesson-id="$lesson->id" />
    <a href="{{ route('courses.show', $course->slug) }}" class="link mt-6">Kembali ke kursus</a>
@endsection
