<?php

namespace App\Policies;

use App\Models\RewardGrant;
use App\Models\User;

class RewardGrantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'student' && $user->is_active;
    }

    public function view(User $user, RewardGrant $reward): bool
    {
        return $this->viewAny($user) && $user->id === $reward->user_id;
    }
}
