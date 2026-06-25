<?php

namespace App\Policies;

use App\Models\TreasuryAccount;
use App\Models\User;

class TreasuryAccountPolicy
{
    public function view(User $user, TreasuryAccount $treasuryAccount): bool
    {
        return $treasuryAccount->cohort->memberships()->where('user_id', $user->id)->exists();
    }
}
