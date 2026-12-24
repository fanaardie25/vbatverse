<section class="mt-5 border-t border-stone-300 pt-4">
    <nav class="mb-3 flex gap-5">
        <a href="{{ route('rewards.index') }}" class="link">Hadiah saya</a>
        <a href="{{ route('leaderboard') }}" class="link">Papan peringkat</a>
    </nav>
    <h2 class="text-lg font-bold">Langganan</h2>
    @if ($period)
        <p class="text-sm">{{ $period->subscriptionPlan->name }} · Aktif hingga {{ $endsAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    @else
        <p class="text-sm">Belum ada langganan aktif. Kursus gratis tetap tersedia.</p>
    @endif
    <h2 class="mt-4 text-lg font-bold">Kursus saya</h2>
    @forelse ($courses as $item)
        <a class="link block wrap-anywhere" href="{{ route('courses.show', $item->course->slug) }}">{{ $item->course->title }}</a>
    @empty
        <p class="text-sm">Pilih kursus di katalog untuk mulai belajar.</p>
    @endforelse
    <a href="{{ route('courses.index') }}" class="link">Katalog kursus</a>
    <h2 class="mt-4 text-lg font-bold">Bookmark</h2>
    @forelse ($bookmarks as $item)
        <div><a class="link wrap-anywhere" href="{{ route('courses.lesson', [$item->lesson->chapter->course->slug,$item->lesson]) }}">{{ $item->lesson->title }}</a></div>
    @empty
        <p class="text-sm">Belum ada bookmark yang bisa dibuka.</p>
    @endforelse
    <h2 class="mt-5 text-lg font-bold" id="riwayat-kuis">Riwayat kuis</h2>
    @forelse ($history as $attempt)
        <article class="border-b border-stone-300 py-3 wrap-anywhere">
            <h3 class="font-semibold">{{ $attempt->snapshot['title'] }}</h3>
            <p>{{ $attempt->score() }}% · {{ $attempt->passed ? 'Lulus' : 'Belum lulus' }}</p>
            <p class="text-sm text-slate-600">{{ $attempt->submitted_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
        </article>
    @empty
        <p class="text-sm">Belum ada kuis yang diselesaikan.</p>
    @endforelse
    <x-pages :pages="$history" />
</section>
