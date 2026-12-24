@extends('account.layout', ['title' => $course->title, 'wide' => true])
@section('content')
    <p class="text-sm font-semibold text-teal-800">{{ $course->category->name }} · {{ $course->access_type === 'premium' ? 'Premium' : 'Gratis' }}</p>
    <p class="my-5 whitespace-pre-line wrap-anywhere">{{ $course->summary }}</p>
    @guest
        <a class="primary text-center" href="{{ route('login') }}">Masuk untuk belajar</a>
    @else
        @if (auth()->user()->isActiveAdmin())
            <a class="link" href="{{ route('filament.admin.resources.lessons.index') }}">Pratinjau pelajaran di panel admin</a>
        @elseif ($canStudy)
            <div class="mb-6 border-y border-stone-300 py-5">
                <p class="font-semibold">{{ $summary['percent'] }}% · {{ $summary['count'] }} dari {{ $summary['total'] }} pelajaran selesai</p>
                <progress class="my-3 block h-2 w-full accent-teal-800" max="100" value="{{ $summary['percent'] }}" aria-label="Progres kursus"></progress>
                @if ($summary['next'])
                    <a class="primary inline-block" href="{{ route('courses.continue', $course->slug) }}">Lanjut belajar</a>
                @elseif ($summary['total'])
                    <p role="status">Semua pelajaran sudah selesai.</p>
                @endif
            </div>
            <h2 class="text-xl font-bold">Materi kursus</h2>
            @foreach ($course->chapters as $chapter)
                <section class="mt-5">
                    <h3 class="font-semibold wrap-anywhere">{{ $chapter->position }}. {{ $chapter->title }}</h3>
                    <ol class="divide-y divide-stone-300">
                    @foreach ($chapter->lessons as $lesson)
                        <li><a class="link wrap-anywhere" href="{{ route('courses.lesson', [$course->slug, $lesson]) }}">{{ in_array($lesson->id, $summary['finished'], true) ? 'Selesai · ' : '' }}{{ $lesson->title }} · {{ $lesson->kind === 'video' ? 'Video' : 'Teks' }}</a></li>
                    @endforeach
                    </ol>
                </section>
            @endforeach
        @elseif (auth()->user()->can('enroll', $course))
            <form action="{{ route('courses.enroll', $course->slug) }}" method="post">
                @csrf
                <button class="primary w-full">Daftar kursus</button>
            </form>
        @else
            <p class="font-semibold">Langganan premium diperlukan.</p>
            <p>Hubungi admin untuk mengaktifkan langganan. {{ $enrolled ? 'Pendaftaran Anda tetap tersimpan.' : '' }}</p>
        @endif
        <a class="link mt-4" href="{{ route('profile') }}">Profil saya</a>
    @endguest
    <a class="link mt-4" href="{{ route('courses.index') }}">Katalog kursus</a>
@endsection
