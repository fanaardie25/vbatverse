<?php

namespace Database\Factories;

use App\Models\SimulationCase;
use Illuminate\Database\Eloquent\Factories\Factory;

class SimulationChoiceFactory extends Factory
{
    public function definition(): array
    {
        return ['simulation_case_id' => SimulationCase::factory(), 'code' => fake()->unique()->lexify('choice_??????'), 'kind' => 'action', 'label' => fake()->sentence(), 'position' => fake()->unique()->numberBetween(1, 99999), 'outcome' => fake()->sentence()];
    }
}
