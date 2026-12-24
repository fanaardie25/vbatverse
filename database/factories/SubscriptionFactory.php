<?php

namespace Database\Factories;

use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'subscription_plan_id' => SubscriptionPlan::factory(), 'operation_id' => fake()->uuid(), 'starts_at' => now(), 'ends_at' => now()->setTimezone('Asia/Jakarta')->addMonthNoOverflow()->utc(), 'activated_by' => User::factory()->admin()];
    }
}
