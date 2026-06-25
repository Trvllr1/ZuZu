<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Constitution extends Model
{
    use HasFactory;

    protected $fillable = [
        'cohort_id',
        'version',
        'voting_threshold',
        'grace_period_days',
        'late_fee',
        'strike_limit',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'voting_threshold' => 'integer',
            'grace_period_days' => 'integer',
            'late_fee' => 'decimal:2',
            'strike_limit' => 'integer',
        ];
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }
}
