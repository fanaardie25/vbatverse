<?php

namespace Tests;

use App\Models\Lesson;

trait CreatesCaseData
{
    protected function caseData(Lesson $lesson): array
    {
        return [
            'lesson_id' => $lesson->id, 'title' => 'Contoh diagnosis', 'complaint' => 'Keluhan contoh', 'initial_conditions' => 'Kondisi awal',
            'hidden_facts' => 'Catatan rahasia pengajar', 'required_evidence' => ['cable_only'],
            'choices' => [
                ['code' => 'ask', 'kind' => 'question', 'label' => 'Tanya aksesori', 'outcome' => 'Satu aksesori', 'hint' => null, 'evidence_code' => null, 'is_correct' => false],
                ['code' => 'test', 'kind' => 'action', 'label' => 'Uji satu kabel', 'outcome' => 'Berhasil', 'hint' => null, 'evidence_code' => 'cable_only', 'is_correct' => false],
                ['code' => 'answer', 'kind' => 'diagnosis', 'label' => 'Kabel', 'outcome' => null, 'hint' => null, 'evidence_code' => null, 'is_correct' => true],
            ],
        ];
    }
}
