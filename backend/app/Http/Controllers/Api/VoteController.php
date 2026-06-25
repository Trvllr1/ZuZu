<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Vote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(\App\Http\Requests\StoreVoteRequest $request, Proposal $proposal): JsonResponse
    {
        $validated = $request->validated();

        if ($proposal->status !== 'active') {
            return response()->json(['message' => 'Voting is closed'], 422);
        }

        if ($proposal->voting_ends_at->isPast()) {
            return response()->json(['message' => 'Voting period has ended'], 422);
        }

        if ($proposal->votes()->where('member_id', $request->user()->id)->exists()) {
            return response()->json(['message' => 'You have already voted'], 422);
        }

        $vote = $proposal->votes()->create([
            ...$validated,
            'member_id' => $request->user()->id,
        ]);

        // Check if voting threshold is reached
        $totalMembers = $proposal->cohort->memberships()->count();
        $yesVotes = $proposal->votes()->where('vote', 'yes')->count();
        $threshold = $proposal->cohort->constitution->voting_threshold ?? 50;

        if (($yesVotes / $totalMembers) * 100 >= $threshold) {
            $proposal->update(['status' => 'passed']);
        }

        return response()->json($vote, 201);
    }
}
