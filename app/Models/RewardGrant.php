<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RewardGrant extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'event_type', 'source_id', 'xp', 'coins', 'granted_at'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public const LESSON = 'lesson_completed';

    public const QUIZ = 'quiz_passed';

    protected function casts(): array
    {
        return ['granted_at' => 'immutable_datetime', 'xp' => 'integer', 'coins' => 'integer'];
    }
}
