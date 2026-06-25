<?php

namespace App\Policies;

use App\Models\Cohort;
use App\Models\User;

class CohortPolicy
{
    public function view(User $user, Cohort $cohort): bool
    {
        return $cohort->memberships()->where('user_id', $user->id)->exists();
    }

    public function update(User $user, Cohort $cohort): bool
    {
        return $cohort->treasurer_id === $user->id;
    }

    public function delete(User $user, Cohort $cohort): bool
    {
        return $cohort->treasurer_id === $user->id;
    }

    public function manage(User $user, Cohort $cohort): bool
    {
        return $cohort->treasurer_id === $user->id
            || $cohort->memberships()->where('user_id', $user->id)->where('role', 'admin')->exists();
    }
}
