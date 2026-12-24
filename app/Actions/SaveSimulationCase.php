<?php

namespace App\Actions;

use App\Models\Lesson;
use App\Models\SimulationCase;
use App\Models\SimulationChoice;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveSimulationCase
{
    public const CODE = '/\A[a-z][a-z0-9_]{0,63}\z/';

    public function handle(SimulationCase $case, array $data): SimulationCase
    {
        return DB::transaction(function () use ($case, $data) {
            $actor = User::sharedLock()->findOrFail(auth()->id());
            Gate::forUser($actor)->authorize($case->exists ? 'update' : 'create', $case->exists ? $case : SimulationCase::class);
            if ($case->exists) {
                $case = SimulationCase::lockForUpdate()->findOrFail($case->id);
                if ((int) ($data['revision'] ?? 0) !== $case->revision) {
                    throw ValidationException::withMessages(['title' => 'Kasus sudah berubah. Buka ulang formulir untuk memuat revisi terbaru.']);
                }
                $case->revision++;

            } else {
                $case->lesson_id = Lesson::sharedLock()->findOrFail($data['lesson_id'])->id;
            }

            $values = Validator::make($data, [
                'title' => ['required', 'string', 'max:255'],
                'complaint' => ['nullable', 'string', 'max:5000'],
                'initial_conditions' => ['nullable', 'string', 'max:5000'],
                'hidden_facts' => ['nullable', 'string', 'max:5000'],
                'required_evidence' => ['array'],
                'required_evidence.*' => ['required', 'distinct', 'string', 'regex:'.self::CODE],
                'choices' => ['array'],
                'choices.*.code' => ['required', 'distinct', 'string', 'regex:'.self::CODE],
                'choices.*.kind' => ['required', Rule::in(array_keys(SimulationChoice::KINDS))],
                'choices.*.label' => ['required', 'string', 'max:1000'],
                'choices.*.outcome' => ['nullable', 'string', 'max:3000'],
                'choices.*.hint' => ['nullable', 'string', 'max:3000'],
                'choices.*.evidence_code' => ['nullable', 'string', 'regex:'.self::CODE],
                'choices.*.is_correct' => ['boolean'],
            ], ['distinct' => 'Kode harus unik dalam kasus ini.', 'regex' => 'Gunakan huruf kecil, angka dan garis bawah, diawali huruf. Maksimal 64 karakter.'])->validate();

            $previousChoices = $case->reviewed_at ? $case->editorData() : null;
            $case->fill($values);
            $case->required_evidence = array_values($values['required_evidence'] ?? []);
            $case->status = 'draft';
            if ($case->isDirty(['title', 'complaint', 'initial_conditions', 'hidden_facts', 'required_evidence'])) {
                $case->clearReview();
            }
            $case->save();

            // Temporarily move existing positions out of the way when two codes swap order.
            $choices = array_values($values['choices'] ?? []);
            $case->choices()->increment('position', count($choices) + $case->choices()->count() + 1);
            foreach ($choices as $index => $choice) {
                $diagnosis = $choice['kind'] === 'diagnosis';
                if (($diagnosis && filled($choice['evidence_code'] ?? null)) || (! $diagnosis && ($choice['is_correct'] ?? false))) {
                    throw ValidationException::withMessages(['choices' => 'Hanya diagnosis yang dapat menjadi jawaban benar. Diagnosis tidak dapat menghasilkan bukti.']);
                }
                $case->choices()->updateOrCreate(['code' => $choice['code']], [
                    'position' => $index + 1, 'label' => $choice['label'], 'kind' => $choice['kind'],
                    'outcome' => $choice['outcome'] ?? null, 'hint' => $choice['hint'] ?? null,
                    'evidence_code' => $choice['evidence_code'] ?? null, 'is_correct' => (bool) ($choice['is_correct'] ?? false),
                ]);
            }
            $case->choices()->where('position', '>', count($choices))->delete();

            if ($case->reviewed_at && $previousChoices !== $case->unsetRelation('choices')->editorData()) {
                $case->clearReview();
                $case->save();
            }

            return $case->refresh();
        }, 3);
    }
}
