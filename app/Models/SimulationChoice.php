<?php

namespace App\Models;

use App\Policies\LearningPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(LearningPolicy::class)]
class SimulationChoice extends Model
{
    use HasFactory;

    protected $fillable = ['simulation_case_id', 'code', 'kind', 'label', 'outcome', 'hint', 'evidence_code', 'is_correct', 'position'];

    public function simulationCase(): BelongsTo
    {
        return $this->belongsTo(SimulationCase::class);
    }

    public const KINDS = ['question' => 'Pertanyaan', 'action' => 'Tindakan', 'diagnosis' => 'Diagnosis'];

    protected $hidden = ['is_correct', 'evidence_code', 'outcome', 'hint'];

    protected function casts(): array
    {
        return ['is_correct' => 'boolean'];
    }
}
