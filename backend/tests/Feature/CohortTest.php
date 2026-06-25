<?php

namespace Tests\Feature;

use App\Models\Cohort;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CohortTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_list_their_cohorts(): void
    {
        $cohort = Cohort::factory()->create();
        $cohort->memberships()->create([
            'user_id' => $this->user->id,
            'role' => 'member',
            'joined_at' => now(),
        ]);

        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/cohorts');

        $response->assertOk()
            ->assertJsonCount(1);
    }

    public function test_user_can_create_a_cohort(): void
    {
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/cohorts', [
                'name' => 'Test Cohort',
                'member_limit' => 10,
                'contribution_amount' => 100,
                'frequency' => 'monthly',
                'distribution_method' => 'sequential',
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Cohort']);

        $this->assertDatabaseHas('cohorts', ['name' => 'Test Cohort']);
        $this->assertDatabaseHas('memberships', [
            'user_id' => $this->user->id,
            'role' => 'treasurer',
        ]);
    }

    public function test_cohort_creation_requires_name(): void
    {
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/cohorts', [
                'member_limit' => 10,
                'contribution_amount' => 100,
                'frequency' => 'monthly',
                'distribution_method' => 'sequential',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    public function test_member_can_view_cohort(): void
    {
        $cohort = Cohort::factory()->create();
        $cohort->memberships()->create([
            'user_id' => $this->user->id,
            'role' => 'member',
            'joined_at' => now(),
        ]);

        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/cohorts/{$cohort->id}");

        $response->assertOk();
    }

    public function test_non_member_cannot_view_cohort(): void
    {
        $cohort = Cohort::factory()->create();
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/cohorts/{$cohort->id}");

        $response->assertStatus(403);
    }
}
