<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    // Receipt for the current submission only, never persisted or loaded from the client.
    public bool $rewardGranted = false;

    protected $fillable = ['user_id', 'quiz_id', 'snapshot', 'started_at', 'question_count'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }

    protected $hidden = ['snapshot'];

    protected function casts(): array
    {
        return ['started_at' => 'immutable_datetime', 'submitted_at' => 'immutable_datetime', 'snapshot' => 'array', 'passed' => 'boolean'];
    }

    public function score(): string
    {
        return number_format(100 * $this->correct_count / $this->question_count, 2, ',', '.');
    }
}
