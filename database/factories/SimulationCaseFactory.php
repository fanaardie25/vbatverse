<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class SimulationCaseFactory extends Factory
{
    public function definition(): array
    {
        return ['lesson_id' => Lesson::factory(), 'title' => fake()->sentence(), 'complaint' => fake()->sentence(), 'initial_conditions' => fake()->sentence(), 'hidden_facts' => fake()->sentence(), 'required_evidence' => []];
    }
}
