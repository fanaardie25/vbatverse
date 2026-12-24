<section class="mt-5 border-t border-stone-300 pt-4">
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
</section>
