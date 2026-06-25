<?php

namespace App\Models\Analytics;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FraudSignal extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'severity',
        'entity_type',
        'entity_id',
        'description',
        'metadata',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'resolved_at' => 'datetime',
        ];
    }
}
