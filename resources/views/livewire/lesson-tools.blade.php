<section wire:cloak class="mt-8 flex flex-wrap items-center gap-4 border-t border-stone-300 pt-5">
    @if ($done)
        <span role="status" class="font-semibold text-teal-800">Pelajaran selesai</span>
        <a class="primary" href="{{ route($next ? 'courses.continue' : 'courses.show', $course->slug) }}">{{ $next ? 'Lanjut belajar' : 'Lihat ringkasan' }}</a>
    @else
        <button type="button" wire:click="complete" wire:loading.attr="disabled" class="primary">Tandai selesai</button>
    @endif
    <button type="button" wire:click="bookmark({{ $saved ? 'false' : 'true' }})" wire:loading.attr="disabled" class="link">{{ $saved ? 'Lepas bookmark' : 'Simpan bookmark' }}</button>
</section>
