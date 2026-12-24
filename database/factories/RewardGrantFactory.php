<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\RewardGrant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RewardGrantFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'event_type' => RewardGrant::LESSON, 'source_id' => Lesson::factory(), 'xp' => 10, 'coins' => 0, 'granted_at' => now()];
    }
}
