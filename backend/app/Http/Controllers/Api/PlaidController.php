<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TreasuryAccount;
use App\Services\PlaidService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaidController extends Controller
{
    public function __construct(
        private PlaidService $plaidService
    ) {}

    public function createLinkToken(Request $request): JsonResponse
    {
        $linkToken = $this->plaidService->createLinkToken(
            $request->user()->id
        );

        return response()->json(['link_token' => $linkToken]);
    }

    public function exchangeToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'public_token' => 'required|string',
            'cohort_id' => 'required|uuid|exists:cohorts,id',
        ]);

        $cohort = \App\Models\Cohort::findOrFail($validated['cohort_id']);
        $this->authorize('manage', $cohort);

        $result = $this->plaidService->exchangeToken(
            $validated['public_token'],
            $validated['cohort_id']
        );

        return response()->json($result, 201);
    }

    public function webhook(Request $request): JsonResponse
    {
        $webhookType = $request->input('webhook_type');
        $webhookCode = $request->input('webhook_code');
        $itemId = $request->input('item_id');

        // Verify webhook signature (implement in production)
        // $this->plaidService->verifyWebhook($request);

        match ($webhookCode) {
            'SYNC_UPDATES_AVAILABLE' => $this->plaidService->syncTransactions($itemId),
            'DEFAULT_UPDATE' => $this->plaidService->syncTransactions($itemId),
            default => null,
        };

        return response()->json(['status' => 'ok']);
    }
}
