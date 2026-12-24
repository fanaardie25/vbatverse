@props(['pages'])
@if ($pages->hasPages())
    <nav aria-label="Navigasi halaman" class="my-4 flex flex-wrap items-center justify-between gap-3 text-sm">
        @if ($pages->previousPageUrl())
            <a class="link" rel="prev" href="{{ $pages->previousPageUrl() }}">Sebelumnya</a>
        @endif
        <span>Halaman {{ $pages->currentPage() }} dari {{ $pages->lastPage() }}</span>
        @if ($pages->nextPageUrl())
            <a class="link" rel="next" href="{{ $pages->nextPageUrl() }}">Berikutnya</a>
        @endif
    </nav>
@endif
