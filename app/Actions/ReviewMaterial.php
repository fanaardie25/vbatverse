<?php

namespace App\Actions;

use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\SimulationCase;
use App\Models\User;
use App\Support\YouTube;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ReviewMaterial
{
    public function handle(Lesson|Quiz|SimulationCase $material, int $revision): void
    {
        DB::transaction(function () use ($material, $revision) {
            $actor = User::sharedLock()->findOrFail(auth()->id());
            $current = $material->newQuery()->lockForUpdate()->findOrFail($material->id);
            Gate::forUser($actor)->authorize('update', $current);
            if ($current->revision !== $revision) {
                $this->reject('Isi sudah berubah. Tutup formulir dan tinjau kembali versi terbaru.');
            }
            if ($current->reviewed_at) {
                $this->reject('Revisi ini sudah ditinjau. Tutup formulir dan muat ulang halaman.');
            }
            if ($current instanceof SimulationCase) {
                $this->checkCase($current);
            } elseif ($current instanceof Quiz) {
                $this->checkQuiz($current);
            } else {
                $valid = match ($current->kind) {
                    'text' => filled($current->body),
                    'video' => YouTube::id($current->youtube_url ?? '') !== null,
                    default => false,
                };
                if (! $valid) {
                    $this->reject('Lengkapi isi pelajaran sebelum meninjau.');
                }
            }
            $current->reviewed_by = $actor->id;
            $current->reviewed_at = now();
            $current->save();
        }, 3);
    }

    private function checkCase(SimulationCase $case): void
    {
        if (blank($case->complaint) || blank($case->initial_conditions) || blank($case->hidden_facts)) {
            $this->reject('Lengkapi keluhan, kondisi awal dan fakta tersembunyi.');
        }
        $choices = $case->choices;
        $correct = $choices->where('kind', 'diagnosis')->where('is_correct', true);
        if ($correct->count() !== 1) {
            $this->reject('Tentukan tepat satu diagnosis benar.');
        }
        if (! $case->required_evidence) {
            $this->reject('Tentukan minimal satu bukti wajib.');
        }
        $sources = $choices->whereIn('kind', ['question', 'action'])->filter(fn ($item) => filled($item->outcome) && filled($item->evidence_code));
        $missing = array_diff($case->required_evidence, $sources->pluck('evidence_code')->all());
        if ($missing) {
            $this->reject('Bukti belum bisa diperoleh. Periksa hasil pilihan untuk '.implode(', ', $missing).'.');
        }
    }

    private function checkQuiz(Quiz $quiz): void
    {
        $questions = $quiz->questions()->with('options')->get();
        if ($questions->isEmpty() || $quiz->pass_percent > 100) {
            $this->reject('Periksa soal dan nilai lulus kuis.');
        }
        foreach ($questions as $question) {
            if (blank($question->prompt) || $question->options->count() < 2 || $question->options->where('is_correct', true)->count() !== 1
                || $question->options->contains(fn ($option) => blank($option->label))) {
                $this->reject('Setiap soal perlu pertanyaan, minimal dua pilihan dan tepat satu kunci.');
            }
        }
    }

    private function reject(string $message): never
    {
        throw ValidationException::withMessages(['confirmed' => $message]);
    }
}
