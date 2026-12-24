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
class Quiz extends Model
{
    use HasFactory;
    use HasMaterialReview;

    protected $fillable = ['lesson_id', 'title', 'status', 'pass_percent'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('position');
    }

    protected function casts(): array
    {
        return ['pass_percent' => 'integer', 'revision' => 'integer', 'reviewed_at' => 'immutable_datetime'];
    }

    public function editorData(): array
    {
        return $this->questions()->with('options')->get()->map(fn ($q) => [
            'prompt' => $q->prompt, 'options' => $q->options->map(fn ($o) => $o->only('label', 'is_correct'))->all(),
        ])->all();
    }
}
