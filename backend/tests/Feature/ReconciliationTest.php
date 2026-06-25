<?php

namespace Tests\Feature;

use App\Models\Cohort;
use App\Models\ContributionSchedule;
use App\Models\Cycle;
use App\Models\Membership;
use App\Models\TransactionSnapshot;
use App\Models\TreasuryAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReconciliationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Cohort $cohort;
    private Cycle $cycle;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->cohort = Cohort::factory()->create([
            'treasurer_id' => $this->user->id,
            'contribution_amount' => 100,
        ]);
        $this->cohort->memberships()->create([
            'user_id' => $this->user->id,
            'role' => 'treasurer',
            'joined_at' => now(),
        ]);
        $this->cycle = Cycle::factory()->create([
            'cohort_id' => $this->cohort->id,
            'beneficiary_id' => $this->user->id,
            'amount' => 100,
            'starts_at' => now()->subWeek(),
            'ends_at' => now()->addWeek(),
        ]);
    }

    public function test_member_can_get_reconciliation_report(): void
    {
        $account = TreasuryAccount::create([
            'cohort_id' => $this->cohort->id,
            'institution_name' => 'Test Bank',
            'masked_account' => '****1234',
            'plaid_item_id' => 'item_123',
            'status' => 'active',
        ]);

        ContributionSchedule::create([
            'cycle_id' => $this->cycle->id,
            'member_id' => $this->user->id,
            'amount' => 100,
            'due_date' => now(),
            'status' => 'pending',
        ]);

        $token = $this->user->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/reconciliation/report?cohort_id={$this->cohort->id}&cycle_id={$this->cycle->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'cycle_id',
                'cohort_id',
                'summary' => ['total_expected', 'total_matched', 'match_rate', 'members_expected', 'members_matched'],
                'details',
            ]);
    }
}
