<?php

namespace App\Actions;

use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SaveQuiz
{
    public function handle(Quiz $quiz, array $data): Quiz
    {
        return DB::transaction(function () use ($quiz, $data) {
            $actor = User::sharedLock()->findOrFail(auth()->id());
            Gate::forUser($actor)->authorize($quiz->exists ? 'update' : 'create', $quiz->exists ? $quiz : Quiz::class);
            $lesson = Lesson::lockForUpdate()->findOrFail($quiz->lesson_id ?? $data['lesson_id']);
            $current = Quiz::whereLessonId($lesson->id)->lockForUpdate()->first();
            if ($quiz->exists) {
                if (! $current || ! $current->is($quiz) || (int) ($data['revision'] ?? 0) !== $current->revision) {
                    throw ValidationException::withMessages(['title' => 'Kuis sudah diubah. Tutup dan buka kembali formulir.']);
                }
                $quiz = $current;
                $quiz->revision++;
            } elseif ($current) {
                throw ValidationException::withMessages(['lesson_id' => 'Pelajaran sudah memiliki kuis.']);
            }
            $validated = Validator::make($data, [
                'title' => ['required', 'string', 'max:255'],
                'pass_percent' => ['required', 'integer', 'between:0,100'],
                'status' => ['required', 'in:draft,published,archived'],
                'questions' => ['array'],
                'questions.*.prompt' => ['required', 'string', 'max:3000'],
                'questions.*.options' => ['present', 'array'],
                'questions.*.options.*.label' => ['required', 'string', 'max:1000'],
                'questions.*.options.*.is_correct' => ['required', 'boolean'],
            ])->validate();
            $items = array_values($validated['questions'] ?? []);
            if ($validated['status'] === 'published') {
                if (! $items) {
                    throw ValidationException::withMessages(['status' => 'Tambahkan minimal satu soal sebelum terbit.']);
                }
                foreach ($items as $i => $item) {
                    if (count($item['options']) < 2 || count(array_filter(array_column($item['options'], 'is_correct'))) !== 1) {
                        throw ValidationException::withMessages(['status' => 'Soal '.($i + 1).' memerlukan minimal dua pilihan dan tepat satu jawaban benar.']);
                    }
                }
            }
            $previous = $quiz->reviewed_at ? $quiz->editorData() : null;
            $quiz->fill($validated);
            if ($quiz->isDirty(['title', 'pass_percent'])) {
                $quiz->clearReview();
            }
            $quiz->lesson_id = $lesson->id;
            $quiz->save();
            // Positions belong to this revision. Attempts retain their own immutable snapshot.
            foreach ($items as $index => $item) {
                $question = $quiz->questions()->updateOrCreate(['position' => $index + 1], ['prompt' => $item['prompt']]);
                foreach (array_values($item['options']) as $i => $option) {
                    $question->options()->updateOrCreate(['position' => $i + 1], ['label' => $option['label'], 'is_correct' => $option['is_correct']]);
                }
                $question->options()->where('position', '>', count($item['options']))->delete();
            }
            $quiz->questions()->where('position', '>', count($items))->delete();

            if ($previous !== null && $quiz->reviewed_at && $previous !== $quiz->editorData()) {
                $quiz->clearReview();
                $quiz->save();
            }

            return $quiz->refresh();
        }, 3);
    }
}
