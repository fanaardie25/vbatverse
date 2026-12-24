<?php

namespace App\Models;

use App\Models\Concerns\HasMaterialReview;
use App\Policies\LearningPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UsePolicy(LearningPolicy::class)]
class Lesson extends Model
{
    use HasFactory;
    use HasMaterialReview;

    protected $fillable = ['chapter_id', 'title', 'position', 'status', 'kind', 'body', 'youtube_id'];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function getYoutubeUrlAttribute(): ?string
    {
        return $this->youtube_id ? 'https://youtu.be/'.$this->youtube_id : null;
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function simulationCases(): HasMany
    {
        return $this->hasMany(SimulationCase::class);
    }

    protected function casts(): array
    {
        return ['revision' => 'integer', 'reviewed_at' => 'immutable_datetime'];
    }
}
