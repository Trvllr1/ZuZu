<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TreasuryAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'cohort_id',
        'institution_name',
        'masked_account',
        'plaid_item_id',
        'access_token',
        'status',
    ];

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TransactionSnapshot::class);
    }
}
