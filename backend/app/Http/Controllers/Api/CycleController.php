<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cohort;
use App\Models\Cycle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CycleController extends Controller
{
    public function index(Request $request, Cohort $cohort = null): JsonResponse
    {
        $query = Cycle::with(['beneficiary', 'contributionSchedules.member']);

        if ($cohort) {
            $query->where('cohort_id', $cohort->id);
        } else {
            $query->whereHas('cohort.memberships', fn ($q) => $q->where('user_id', $request->user()->id));
        }

        $cycles = $query->orderByDesc('sequence')->get();

        return response()->json($cycles);
    }

    public function store(\App\Http\Requests\StoreCycleRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $cohort = Cohort::findOrFail($validated['cohort_id']);
        $this->authorize('manage', $cohort);

        $sequence = $cohort->cycles()->max('sequence') + 1;

        $cycle = Cycle::create([
            ...$validated,
            'sequence' => $sequence,
            'status' => 'pending',
        ]);

        // Create contribution schedules for each member
        $members = $cohort->memberships()->where('user_id', '!=', $validated['beneficiary_id'])->get();

        foreach ($members as $member) {
            $cycle->contributionSchedules()->create([
                'member_id' => $member->user_id,
                'amount' => $cohort->contribution_amount,
                'due_date' => $validated['starts_at'],
                'status' => 'pending',
            ]);
        }

        return response()->json($cycle->load(['beneficiary', 'contributionSchedules']), 201);
    }

    public function show(Cycle $cycle): JsonResponse
    {
        return response()->json(
            $cycle->load(['cohort', 'beneficiary', 'contributionSchedules.member'])
        );
    }
}
