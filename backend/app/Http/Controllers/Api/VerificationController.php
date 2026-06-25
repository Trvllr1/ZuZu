<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContributionSchedule;
use App\Models\TransactionSnapshot;
use App\Models\VerificationEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $verifications = VerificationEvent::where(function ($query) use ($userId) {
            $query->where('reference_type', ContributionSchedule::class)
                ->whereHas('reference', fn ($q) => $q->where('member_id', $userId));
        })->orWhere(function ($query) use ($userId) {
            $query->where('reference_type', TransactionSnapshot::class)
                ->whereHas('reference', function ($q) use ($userId) {
                    $q->whereHas('treasuryAccount.cohort.memberships', fn ($m) => $m->where('user_id', $userId));
                });
        })
            ->orderByDesc('created_at')
            ->paginate(50);

        return response()->json($verifications);
    }
}
