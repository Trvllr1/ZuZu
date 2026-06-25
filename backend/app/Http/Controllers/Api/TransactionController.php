<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TransactionSnapshot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $transactions = TransactionSnapshot::whereHas('treasuryAccount.cohort.memberships', fn ($q) => $q->where('user_id', $request->user()->id))
            ->orderByDesc('occurred_at')
            ->paginate(50);

        return response()->json($transactions);
    }
}
