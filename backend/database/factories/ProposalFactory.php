<?php

namespace Database\Factories;

use App\Models\Cohort;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProposalFactory extends Factory
{
    protected $model = Proposal::class;

    public function definition(): array
    {
        return [
            'cohort_id' => Cohort::factory(),
            'proposer_id' => User::factory(),
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'type' => 'general',
            'status' => 'pending',
            'voting_ends_at' => fake()->dateTimeBetween('+1 day', '+1 week'),
        ];
    }
}
