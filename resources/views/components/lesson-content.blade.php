@if ($lesson->kind === 'video')
    <iframe class="w-full aspect-video" style="width:100%;aspect-ratio:16/9" title="{{ $lesson->title }}"
        src="https://www.youtube-nocookie.com/embed/{{ $lesson->youtube_id }}"
        loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    <p>Jika video tidak dapat diputar, hubungi pengajar.</p>
@else
    <div class="whitespace-pre-wrap wrap-anywhere" style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $lesson->body }}</div>
@endif
