<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cohort;
use App\Models\ContributionSchedule;
use App\Models\TransactionSnapshot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReconciliationController extends Controller
{
    public function report(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cohort_id' => 'required|uuid|exists:cohorts,id',
            'cycle_id' => 'required|uuid|exists:cycles,id',
        ]);

        $cohort = Cohort::findOrFail($validated['cohort_id']);
        $this->authorize('view', $cohort);

        $schedules = ContributionSchedule::where('cycle_id', $validated['cycle_id'])
            ->with('member')
            ->get();

        $accountIds = $cohort->treasuryAccounts()->pluck('id');

        $transactions = TransactionSnapshot::whereIn('treasury_account_id', $accountIds)
            ->where('occurred_at', '>=', $cohort->cycles()->where('id', $validated['cycle_id'])->value('starts_at'))
            ->where('occurred_at', '<=', $cohort->cycles()->where('id', $validated['cycle_id'])->value('ends_at'))
            ->get();

        $reconciled = $schedules->map(function ($schedule) use ($transactions) {
            $match = $transactions->first(function ($tx) use ($schedule) {
                return $tx->amount == $schedule->amount
                    && str_contains(strtolower($tx->description ?? ''), strtolower($schedule->member->last_name ?? ''));
            });

            return [
                'member_id' => $schedule->member_id,
                'member_name' => $schedule->member->full_name ?? $schedule->member->first_name . ' ' . $schedule->member->last_name,
                'expected_amount' => $schedule->amount,
                'due_date' => $schedule->due_date,
                'schedule_status' => $schedule->status,
                'matched' => $match !== null,
                'matched_transaction' => $match ? [
                    'id' => $match->id,
                    'amount' => $match->amount,
                    'description' => $match->description,
                    'occurred_at' => $match->occurred_at,
                ] : null,
            ];
        });

        $totalExpected = $schedules->sum('amount');
        $totalMatched = $reconciled->where('matched', true)->sum('expected_amount');

        return response()->json([
            'cycle_id' => $validated['cycle_id'],
            'cohort_id' => $validated['cohort_id'],
            'summary' => [
                'total_expected' => $totalExpected,
                'total_matched' => $totalMatched,
                'match_rate' => $totalExpected > 0 ? round(($totalMatched / $totalExpected) * 100, 1) : 0,
                'members_expected' => $schedules->count(),
                'members_matched' => $reconciled->where('matched', true)->count(),
            ],
            'details' => $reconciled,
        ]);
    }
}
