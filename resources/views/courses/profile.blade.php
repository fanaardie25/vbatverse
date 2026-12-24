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
        <p class="text-sm">Buka tautan kursus dari pengajar untuk mendaftar.</p>
    @endforelse
</section>
