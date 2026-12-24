@extends('account.layout', ['title' => 'Hadiah saya', 'wide' => true])
@section('content')
    <nav class="mb-4 flex flex-wrap gap-x-5">
        <a class="link" href="{{ route('profile') }}">Profil saya</a>
        <a class="link" href="{{ route('courses.index') }}">Katalog kursus</a>
        <a class="link" href="{{ route('leaderboard') }}">Papan peringkat</a>
    </nav>
    <section class="rounded-2xl bg-teal-950 p-6 text-white sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-teal-200">{{ $summary['alias'] }}</p>
                <h2 class="mt-1 text-3xl font-bold">Level {{ $summary['level'] }}</h2>
            </div>
            <span class="text-2xl font-bold tabular-nums">{{ $summary['xp'] }} XP</span>
        </div>
        <progress class="mt-5 block h-2 w-full accent-teal-300" max="100" value="{{ 100 - $summary['remaining'] }}" aria-label="Progres level"></progress>
        <p class="mt-2 text-sm text-teal-100">{{ $summary['remaining'] }} XP lagi menuju level {{ $summary['level'] + 1 }}</p>
        <div class="mt-6 grid grid-cols-2 gap-4 border-t border-teal-700 pt-5">
            <div>
                <p class="text-sm text-teal-200">Saldo koin</p>
                <p class="flex items-center gap-2 text-xl font-semibold">
                    <svg class="size-5 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m7 8 5 9 5-9"/></svg>
                    {{ $summary['coins'] }} koin
                </p>
            </div>
            <div>
                <p class="text-sm text-teal-200">Streak belajar</p>
                <p class="text-xl font-semibold">{{ $summary['streak'] }} hari</p>
            </div>
        </div>
    </section>
    <p class="mt-3 text-sm text-slate-600">Selesaikan pelajaran baru atau lulus kuis sebelum tengah malam WIB untuk menjaga streak. Lulus kuis ulang juga dihitung sebagai hari aktif.</p>

    <h2 class="mt-8 mb-3 text-xl font-bold">Lencana saya</h2>
    <div class="grid gap-3 sm:grid-cols-2">
        @forelse ($badges as $badge)
            <article class="flex items-center gap-4 rounded-xl border border-stone-300 bg-white p-4">
                <svg class="size-12 shrink-0 text-teal-800" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="m14 27-4 16 10-4 4 5 4-5 10 4-4-16"/>
                    <circle cx="24" cy="19" r="15" fill="#ccfbf1"/>
                    @if ($badge->code === 'first_lesson')
                        <path d="M14 20h5l3-7 5 13 3-7h5"/>
                    @else
                        <path d="m16 19 6 6 10-12"/>
                    @endif
                </svg>
                <div>
                    <h3 class="font-bold">{{ $badge->name }}</h3>
                    <p class="text-sm text-slate-600">{{ $badge->description }}</p>
                </div>
            </article>
        @empty
            <p class="text-sm text-slate-600 sm:col-span-2">Selesaikan satu pelajaran atau lulus kuis untuk memperoleh lencana pertama.</p>
        @endforelse
    </div>
    <h2 class="mt-8 mb-3 text-xl font-bold" id="riwayat">Riwayat hadiah</h2>
    <p class="mb-2 text-sm text-slate-600">Setiap pelajaran dan kuis memberi hadiah satu kali. Riwayat dimulai sejak fitur ini aktif.</p>
    <ol class="divide-y divide-stone-300 border-y border-stone-300">
        @forelse ($grants as $grant)
            <li class="flex flex-wrap items-center justify-between gap-2 py-4">
                <div>
                    <h3 class="font-semibold">{{ $grant->event_type === 'lesson_completed' ? 'Pelajaran selesai' : 'Kuis lulus' }} · #{{ $grant->source_id }}</h3>
                    <time class="text-sm text-slate-600" datetime="{{ $grant->granted_at->toIso8601String() }}">{{ $grant->granted_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</time>
                </div>
                <span class="font-bold text-teal-800">+{{ $grant->xp }} XP @if($grant->coins) · +{{ $grant->coins }} koin @endif</span>
            </li>
        @empty
            <li class="py-5">Belum ada hadiah. Mulai dari <a class="link" href="{{ route('courses.index') }}">katalog kursus</a>.</li>
        @endforelse
    </ol>
    <x-pages :pages="$grants" />
@endsection
