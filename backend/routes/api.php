<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CohortController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\CycleController;
use App\Http\Controllers\Api\ProposalController;
use App\Http\Controllers\Api\VoteController;
use App\Http\Controllers\Api\PlaidController;
use App\Http\Controllers\Api\TreasuryAccountController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\VerificationController;
use App\Http\Controllers\Api\ReconciliationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Public routes
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/user', fn () auth()->user());
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // Cohorts
    Route::apiResource('cohorts', CohortController::class);
    Route::apiResource('cohorts/{cohort}/members', MemberController::class);

    // Cycles
    Route::apiResource('cycles', CycleController::class);
    Route::get('/cohorts/{cohort}/cycles', [CycleController::class, 'index']);

    // Proposals and Voting
    Route::apiResource('proposals', ProposalController::class);
    Route::post('/proposals/{proposal}/vote', [VoteController::class, 'store']);

    // Treasury
    Route::post('/plaid/link', [PlaidController::class, 'createLinkToken']);
    Route::post('/plaid/exchange', [PlaidController::class, 'exchangeToken']);
    Route::apiResource('treasury/accounts', TreasuryAccountController::class);
    Route::apiResource('treasury/transactions', TransactionController::class);

    // Verification
    Route::apiResource('verifications', VerificationController::class);
    Route::get('/reconciliation/report', [ReconciliationController::class, 'report']);

    // Plaid webhooks (no auth - verified by signature)
    Route::post('/webhooks/plaid', [PlaidController::class, 'webhook']);
});
