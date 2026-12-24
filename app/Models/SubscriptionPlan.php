<?php

namespace App\Models;

use App\Policies\LearningPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(LearningPolicy::class)]
class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'price_idr', 'is_active'];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'price_idr' => 'integer'];
    }
}
