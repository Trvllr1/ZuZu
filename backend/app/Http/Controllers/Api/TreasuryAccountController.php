<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TreasuryAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TreasuryAccountController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $accounts = TreasuryAccount::whereHas('cohort.memberships', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return response()->json($accounts);
    }

    public function show(TreasuryAccount $treasuryAccount): JsonResponse
    {
        $this->authorize('view', $treasuryAccount);

        return response()->json(
            $treasuryAccount->load(['transactions' => fn ($q) => $q->orderByDesc('occurred_at')->limit(50)])
        );
    }
}
