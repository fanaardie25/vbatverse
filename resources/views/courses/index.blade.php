@extends('account.layout', ['title' => 'Katalog kursus', 'wide' => true])
@section('content')
    <p class="text-slate-600">Pilih materi servis HP yang ingin Anda pelajari.</p>
    <form class="my-6 flex flex-wrap items-end gap-3" method="get" action="{{ route('courses.index') }}">
        <label class="min-w-0 flex-1 text-sm font-semibold">Kategori
            <select name="category" class="mt-1 block w-full rounded-lg border border-stone-300 bg-white p-3">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold">Akses
            <select name="access" class="mt-1 block rounded-lg border border-stone-300 bg-white p-3">
                <option value="">Semua</option>
                <option value="free" @selected(request('access') === 'free')>Gratis</option>
                <option value="premium" @selected(request('access') === 'premium')>Premium</option>
            </select>
        </label>
        <button class="primary">Terapkan</button>
    </form>
    <div class="divide-y divide-stone-300 border-y border-stone-300">
        @forelse ($courses as $course)
            <article class="py-5 wrap-anywhere">
                <p class="text-sm font-semibold text-teal-800">{{ $course->category->name }} · {{ $course->access_type === 'free' ? 'Gratis' : 'Premium' }}</p>
                <h2 class="mt-1 text-xl font-bold"><a class="hover:underline" href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a></h2>
                <p class="mt-2 text-slate-600">{{ Str::limit($course->summary, 220) }}</p>
            </article>
        @empty
            <p class="py-6">Belum ada kursus terbit untuk pilihan ini.</p>
        @endforelse
    </div>
    <x-pages :pages="$courses" />
    <a class="link" href="{{ auth()->check() ? route('profile') : route('login') }}">{{ auth()->check() ? 'Profil saya' : 'Masuk untuk belajar' }}</a>
    <a class="link" href="{{ route('leaderboard') }}">Papan peringkat</a>
@endsection
