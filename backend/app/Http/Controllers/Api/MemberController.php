<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemberRequest;
use App\Models\Cohort;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Cohort $cohort): JsonResponse
    {
        $members = $cohort->memberships()
            ->with('user')
            ->get();

        return response()->json($members);
    }

    public function store(StoreMemberRequest $request, Cohort $cohort): JsonResponse
    {
        $validated = $request->validated();

        if ($cohort->memberships()->count() >= $cohort->member_limit) {
            return response()->json(['message' => 'Cohort is full'], 422);
        }

        if ($cohort->memberships()->where('user_id', $validated['user_id'])->exists()) {
            return response()->json(['message' => 'User is already a member'], 422);
        }

        $membership = $cohort->memberships()->create([
            ...$validated,
            'joined_at' => now(),
        ]);

        return response()->json($membership->load('user'), 201);
    }

    public function destroy(Cohort $cohort, Membership $member): JsonResponse
    {
        $this->authorize('manage', $cohort);

        if ($member->role === 'treasurer') {
            return response()->json(['message' => 'Cannot remove the treasurer'], 422);
        }

        $member->delete();

        return response()->json(null, 204);
    }
}
