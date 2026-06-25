<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'cohort_id',
        'proposer_id',
        'title',
        'description',
        'type',
        'options',
        'status',
        'voting_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'voting_ends_at' => 'datetime',
        ];
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposer_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
