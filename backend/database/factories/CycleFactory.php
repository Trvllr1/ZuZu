<?php

namespace Database\Factories;

use App\Models\Cohort;
use App\Models\Cycle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CycleFactory extends Factory
{
    protected $model = Cycle::class;

    public function definition(): array
    {
        return [
            'cohort_id' => Cohort::factory(),
            'sequence' => 1,
            'beneficiary_id' => User::factory(),
            'amount' => fake()->randomFloat(2, 100, 1000),
            'starts_at' => fake()->dateTimeBetween('+1 week', '+1 month'),
            'ends_at' => fake()->dateTimeBetween('+1 month', '+3 months'),
            'status' => 'pending',
        ];
    }
}
