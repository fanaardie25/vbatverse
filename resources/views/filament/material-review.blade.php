<div class="space-y-4 text-sm wrap-anywhere">
    @if ($material->reviewed_at)
        <p>Disetujui oleh {{ $material->reviewer->name }} · {{ $material->reviewed_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    @else
        <p>Periksa seluruh isi sebelum mengonfirmasi. Persetujuan tidak mengubah status terbit.</p>
    @endif
    @if ($material instanceof \App\Models\Lesson)
        @include('components.lesson-content', ['lesson' => $material])
    @elseif ($material instanceof \App\Models\Quiz)
        <p>Nilai lulus {{ $material->pass_percent }}%</p>
        @forelse ($material->questions()->with('options')->get() as $question)
            <section>
                <h3 class="font-semibold">{{ $loop->iteration }}. {{ $question->prompt }}</h3>
                @foreach ($question->options as $option)
                    <p>{{ $option->label }} @if ($option->is_correct)<strong> · Kunci</strong>@endif</p>
                @endforeach
            </section>
        @empty
            <p>Belum ada soal.</p>
        @endforelse
    @else
        <p>Kasus tetap draf setelah ditinjau.</p>
        @foreach (['Keluhan' => $material->complaint, 'Kondisi awal' => $material->initial_conditions, 'Fakta tersembunyi' => $material->hidden_facts, 'Bukti wajib' => implode(', ', $material->required_evidence)] as $name=>$value)
            <p class="whitespace-pre-wrap"><strong>{{ $name }}</strong><br>{{ $value ?: 'Belum diisi' }}</p>
        @endforeach
        @foreach ($material->choices as $choice)
            <section class="border-t pt-3">
                <strong>{{ $loop->iteration }}. {{ \App\Models\SimulationChoice::KINDS[$choice->kind] }} · {{ $choice->code }}</strong>
                <p>{{ $choice->label }}</p>
                @if ($choice->outcome)<p>Hasil · {{ $choice->outcome }}</p>@endif
                @if ($choice->hint)<p>Petunjuk · {{ $choice->hint }}</p>@endif
                @if ($choice->evidence_code)<p>Bukti · {{ $choice->evidence_code }}</p>@endif
                @if ($choice->is_correct)<strong>Diagnosis benar</strong>@endif
            </section>
        @endforeach
    @endif
</div>
