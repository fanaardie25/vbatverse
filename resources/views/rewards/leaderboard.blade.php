@extends('account.layout', ['title' => 'Papan peringkat', 'wide' => true])
@section('content')
    <p class="text-slate-600">Sepuluh siswa aktif dengan XP tertinggi sepanjang waktu.</p>
    <div class="mt-6 rounded-xl border border-stone-300 bg-white px-4 sm:px-6">
        <ol class="divide-y divide-stone-200">
            @forelse ($leaders as $leader)
                <li class="flex items-center gap-3 py-4 text-sm tabular-nums sm:gap-5 sm:text-base">
                    <span @class(['grid size-9 shrink-0 place-items-center rounded-full font-bold', 'bg-amber-200 text-amber-950'=>$loop->first, 'bg-teal-50 text-teal-900'=>!$loop->first])>{{ $loop->iteration }}</span>
                    <span class="min-w-0 flex-1 font-semibold wrap-anywhere">{{ $leader['alias'] }}</span>
                    <span class="font-bold text-teal-800">{{ $leader['xp'] }} XP</span>
                </li>
            @empty
                <li class="py-6">Belum ada siswa dengan XP. Selesaikan pelajaran atau lulus kuis untuk masuk peringkat.</li>
            @endforelse
        </ol>
    </div>
    <p class="mt-3 text-sm text-slate-600">Peringkat menggunakan alias otomatis. Jika total XP sama, akun yang dibuat lebih awal berada di atas.</p>
    <nav class="mt-4 flex flex-wrap gap-x-5">
        <a class="link" href="{{ route('courses.index') }}">Katalog kursus</a>
        @if (auth()->user()?->role === 'student')
            <a class="link" href="{{ route('rewards.index') }}">Hadiah saya</a>
        @elseif (!auth()->check())
            <a class="link" href="{{ route('login') }}">Masuk</a>
        @endif
    </nav>
@endsection
