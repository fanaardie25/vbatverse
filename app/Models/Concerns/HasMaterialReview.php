<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasMaterialReview
{
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function clearReview(): void
    {
        $this->reviewed_by = null;
        $this->reviewed_at = null;
    }
}
