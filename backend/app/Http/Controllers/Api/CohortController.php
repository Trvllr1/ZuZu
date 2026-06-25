<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCohortRequest;
use App\Http\Requests\UpdateCohortRequest;
use App\Models\Cohort;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CohortController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cohorts = Cohort::with('memberships')
            ->whereHas('memberships', fn ($q) => $q->where('user_id', $request->user()->id))
            ->get();

        return response()->json($cohorts);
    }

    public function store(StoreCohortRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $cohort = Cohort::create([
            ...$validated,
            'treasurer_id' => $request->user()->id,
        ]);

        $cohort->memberships()->create([
            'user_id' => $request->user()->id,
            'role' => 'treasurer',
            'joined_at' => now(),
        ]);

        return response()->json($cohort, 201);
    }

    public function show(Cohort $cohort): JsonResponse
    {
        $this->authorize('view', $cohort);

        return response()->json(
            $cohort->load(['memberships.user', 'constitution', 'cycles'])
        );
    }

    public function update(UpdateCohortRequest $request, Cohort $cohort): JsonResponse
    {
        $cohort->update($request->validated());

        return response()->json($cohort);
    }

    public function destroy(Cohort $cohort): JsonResponse
    {
        $this->authorize('delete', $cohort);

        $cohort->delete();

        return response()->json(null, 204);
    }
}
