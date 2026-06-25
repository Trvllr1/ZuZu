<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $proposals = Proposal::with(['cohort', 'proposer', 'votes'])
            ->whereHas('cohort.memberships', fn ($q) => $q->where('user_id', $request->user()->id))
            ->orderByDesc('created_at')
            ->get();

        return response()->json($proposals);
    }

    public function store(\App\Http\Requests\StoreProposalRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $proposal = Proposal::create([
            ...$validated,
            'proposer_id' => $request->user()->id,
            'status' => 'active',
        ]);

        return response()->json($proposal->load(['cohort', 'proposer']), 201);
    }

    public function show(Proposal $proposal): JsonResponse
    {
        return response()->json(
            $proposal->load(['cohort', 'proposer', 'votes.member'])
        );
    }
}
