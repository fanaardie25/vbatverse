<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionPlanFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => 'Paket Contoh', 'code' => fake()->unique()->bothify('plan-####-????'), 'price_idr' => 75000, 'is_active' => true];
    }
}
