<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'treasury_account_id',
        'external_id',
        'amount',
        'description',
        'occurred_at',
        'raw_json',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'occurred_at' => 'datetime',
            'raw_json' => 'array',
        ];
    }

    public function treasuryAccount(): BelongsTo
    {
        return $this->belongsTo(TreasuryAccount::class);
    }
}
