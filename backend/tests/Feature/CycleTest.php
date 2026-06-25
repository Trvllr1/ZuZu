<?php

namespace Tests\Feature;

use App\Models\Cohort;
use App\Models\Cycle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CycleTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Cohort $cohort;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->cohort = Cohort::factory()->create(['treasurer_id' => $this->user->id]);
        $this->cohort->memberships()->create([
            'user_id' => $this->user->id,
            'role' => 'treasurer',
            'joined_at' => now(),
        ]);
    }

    public function test_treasurer_can_create_cycle(): void
    {
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/cycles', [
                'cohort_id' => $this->cohort->id,
                'beneficiary_id' => $this->user->id,
                'amount' => 1000,
                'starts_at' => now()->addWeek(),
                'ends_at' => now()->addMonth(),
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['id', 'sequence', 'beneficiary', 'contributionSchedules']);
    }

    public function test_user_can_list_cycles(): void
    {
        Cycle::factory()->create(['cohort_id' => $this->cohort->id]);
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/cycles');

        $response->assertOk()
            ->assertJsonCount(1);
    }
}
