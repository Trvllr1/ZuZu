<?php

namespace App\Providers;

use App\Models\Cohort;
use App\Models\TreasuryAccount;
use App\Policies\CohortPolicy;
use App\Policies\TreasuryAccountPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Cohort::class => CohortPolicy::class,
        TreasuryAccount::class => TreasuryAccountPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
