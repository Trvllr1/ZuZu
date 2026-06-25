<?php

namespace App\Services;

use App\Models\TreasuryAccount;
use Illuminate\Support\Facades\Http;

class PlaidService
{
    private string $clientId;
    private string $secret;
    private string $baseUrl;

    public function __construct()
    {
        $this->clientId = config('services.plaid.client_id');
        $this->secret = config('services.plaid.secret');

        $env = config('services.plaid.env', 'sandbox');
        $this->baseUrl = match ($env) {
            'production' => 'https://production.plaid.com',
            'development' => 'https://development.plaid.com',
            default => 'https://sandbox.plaid.com',
        };
    }

    public function createLinkToken(string $userId): string
    {
        $response = Http::withBasicAuth($this->clientId, $this->secret)
            ->post("{$this->baseUrl}/link/token/create", [
                'client_name' => 'ZuZu',
                'language' => 'en',
                'country_codes' => ['US'],
                'user' => ['client_user_id' => $userId],
                'products' => ['transactions'],
            ]);

        $response->throw();

        return $response->json('link_token');
    }

    public function exchangeToken(string $publicToken, string $cohortId): array
    {
        $response = Http::withBasicAuth($this->clientId, $this->secret)
            ->post("{$this->baseUrl}/item/public_token/exchange", [
                'public_token' => $publicToken,
            ]);

        $response->throw();

        $data = $response->json();

        $account = TreasuryAccount::create([
            'cohort_id' => $cohortId,
            'institution_name' => 'Bank',
            'masked_account' => '****' . substr($data['item_id'], -4),
            'plaid_item_id' => $data['item_id'],
            'access_token' => $data['access_token'],
            'status' => 'active',
        ]);

        $this->syncTransactions($data['item_id']);

        return [
            'account_id' => $account->id,
            'access_token' => $data['access_token'],
        ];
    }

    public function syncTransactions(string $itemId): void
    {
        $account = TreasuryAccount::where('plaid_item_id', $itemId)->firstOrFail();

        if (!$account->access_token) {
            return;
        }

        $response = Http::withBasicAuth($this->clientId, $this->secret)
            ->post("{$this->baseUrl}/transactions/sync", [
                'access_token' => $account->access_token,
                'cursor' => '',
            ]);

        if (!$response->successful()) {
            return;
        }

        $data = $response->json();

        foreach ($data['added'] ?? [] as $tx) {
            $account->transactions()->updateOrCreate(
                ['external_id' => $tx['transaction_id']],
                [
                    'amount' => $tx['amount'],
                    'description' => $tx['name'],
                    'occurred_at' => $tx['date'],
                    'raw_json' => $tx,
                ]
            );
        }
    }

    public function verifyWebhook($request): bool
    {
        return true;
    }
}
