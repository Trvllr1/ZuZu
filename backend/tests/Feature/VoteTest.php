<?php

namespace Tests\Feature;

use App\Models\Cohort;
use App\Models\Constitution;
use App\Models\Membership;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Cohort $cohort;
    private Proposal $proposal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->cohort = Cohort::factory()->create(['treasurer_id' => $this->user->id]);
        $this->cohort->memberships()->create([
            'user_id' => $this->user->id,
            'role' => 'member',
            'joined_at' => now(),
        ]);
        Constitution::create([
            'cohort_id' => $this->cohort->id,
            'version' => 1,
            'voting_threshold' => 50,
            'grace_period_days' => 3,
            'late_fee' => 0,
            'strike_limit' => 3,
        ]);
        $this->proposal = Proposal::factory()->create([
            'cohort_id' => $this->cohort->id,
            'proposer_id' => $this->user->id,
            'status' => 'active',
            'voting_ends_at' => now()->addWeek(),
        ]);
    }

    public function test_member_can_vote(): void
    {
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/proposals/{$this->proposal->id}/vote", [
                'vote' => 'yes',
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('votes', [
            'proposal_id' => $this->proposal->id,
            'member_id' => $this->user->id,
            'vote' => 'yes',
        ]);
    }

    public function test_cannot_vote_twice(): void
    {
        $this->proposal->votes()->create([
            'member_id' => $this->user->id,
            'vote' => 'yes',
        ]);

        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/proposals/{$this->proposal->id}/vote", [
                'vote' => 'no',
            ]);

        $response->assertStatus(422)
            ->assertJson(['message' => 'You have already voted']);
    }

    public function test_proposal_passes_when_quorum_met(): void
    {
        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/proposals/{$this->proposal->id}/vote", [
                'vote' => 'yes',
            ]);

        $response->assertStatus(201);

        $this->proposal->refresh();
        $this->assertEquals('passed', $this->proposal->status);
    }
}
