<?php

namespace App\Models\Reputation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Endorsement extends Model
{
    use HasFactory;

    protected $fillable = [
        'endorser_id',
        'endorsee_id',
        'cohort_id',
        'type',
        'reason',
    ];

    public function endorser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'endorser_id');
    }

    public function endorsee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'endorsee_id');
    }
}
