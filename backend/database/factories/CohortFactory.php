<?php

namespace Database\Factories;

use App\Models\Cohort;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CohortFactory extends Factory
{
    protected $model = Cohort::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'member_limit' => fake()->numberBetween(5, 20),
            'contribution_amount' => fake()->randomFloat(2, 50, 500),
            'frequency' => fake()->randomElement(['weekly', 'biweekly', 'monthly']),
            'distribution_method' => fake()->randomElement(['sequential', 'random', 'lottery']),
            'treasurer_id' => User::factory(),
            'status' => 'active',
        ];
    }
}
