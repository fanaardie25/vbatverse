<section wire:cloak class="mt-6 rounded-xl border border-stone-300 bg-white p-5 wrap-anywhere">
    <p class="text-sm font-semibold text-teal-800">Kuis · Nilai lulus {{ $threshold }}%</p>
    <h2 class="mb-4 text-xl font-bold">{{ $title }}</h2>
    @error('quiz') <p role="alert" class="text-red-800">{{ $message }}</p> @enderror
    @if ($result)
        <div role="status" class="mb-4">
            <p class="text-2xl font-bold">{{ $result->score() }}% · {{ $result->passed ? 'Lulus' : 'Belum lulus' }}</p>
            <p>{{ $result->correct_count }} dari {{ $result->question_count }} jawaban benar.</p>
            @if ($rewardGranted)
                <a class="link mr-3" href="{{ route('rewards.index') }}">+20 XP · +2 koin · Lihat hadiah</a>
            @elseif ($result->passed)
                <p class="mt-2 text-sm text-slate-600">Hadiah kuis sudah diterima. Latihan ini tetap tercatat.</p>
            @endif
            <a href="{{ route('profile') }}#riwayat-kuis" class="link">Riwayat kuis</a>
        </div>
        <button class="primary" wire:click="start" wire:loading.attr="disabled">Ulangi kuis</button>
    @elseif ($questions)
        <form wire:submit="submit">
            @foreach ($questions as $key => $question)
                <fieldset class="mb-5 min-w-0" wire:key="attempt-{{ $attemptId }}-question-{{ $key }}">
                    <legend class="mb-2 font-semibold whitespace-pre-wrap">{{ $loop->iteration }}. {{ $question['prompt'] }}</legend>
                    @foreach ($question['options'] as $option => $label)
                        <label class="flex min-h-11 cursor-pointer items-start gap-3 py-2">
                            <input type="radio" class="mt-1 accent-teal-800" name="question-{{ $key }}" wire:model="answers.{{ $key }}" value="{{ $option }}">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </fieldset>
            @endforeach
            @error('answers') <p role="alert" class="mb-3 text-red-800">{{ $message }}</p> @enderror
            <button class="primary" type="submit" wire:loading.attr="disabled">Kirim jawaban</button>
        </form>
    @else
        <button class="primary" wire:click="start" wire:loading.attr="disabled">Mulai kuis</button>
    @endif
</section>
