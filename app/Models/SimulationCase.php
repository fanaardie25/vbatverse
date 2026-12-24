<?php

namespace App\Models;

use App\Models\Concerns\HasMaterialReview;
use App\Policies\LearningPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(LearningPolicy::class)]
class SimulationCase extends Model
{
    use HasFactory;
    use HasMaterialReview;

    protected $fillable = ['lesson_id', 'title', 'complaint', 'initial_conditions', 'hidden_facts', 'required_evidence'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    protected $hidden = ['hidden_facts', 'required_evidence'];

    protected function casts(): array
    {
        return ['required_evidence' => 'array', 'reviewed_at' => 'immutable_datetime', 'revision' => 'integer'];
    }

    public function choices(): HasMany
    {
        return $this->hasMany(SimulationChoice::class)->orderBy('position');
    }

    public function editorData(): array
    {
        return $this->choices->map(fn ($item) => $item->only(['code', 'kind', 'label', 'outcome', 'hint', 'evidence_code', 'is_correct']))->all();
    }
}
