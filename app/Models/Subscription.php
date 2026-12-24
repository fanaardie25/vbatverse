<?php

namespace App\Models;

use App\Policies\LearningPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(LearningPolicy::class)]
class Subscription extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'subscription_plan_id', 'operation_id', 'starts_at', 'ends_at', 'activated_by'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function activator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    public function revoker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    protected function casts(): array
    {
        return ['starts_at' => 'immutable_datetime', 'ends_at' => 'immutable_datetime', 'revoked_at' => 'immutable_datetime'];
    }

    public function scopeActive(Builder $query): void
    {
        $now = now();
        $query->whereNull('revoked_at')->where('starts_at', '<=', $now)->where('ends_at', '>', $now);
    }

    public function getStatusAttribute(): string
    {
        return match (true) {
            $this->revoked_at !== null => 'Dicabut',
            $this->ends_at->lte(now()) => 'Berakhir',
            $this->starts_at->isFuture() => 'Terjadwal',
            default => 'Aktif'
        };
    }
}
