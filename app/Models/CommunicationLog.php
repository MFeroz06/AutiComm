<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunicationLog extends Model
{
    protected $fillable = [
        'child_id',
        'button_id',
        'log_date',
        'timestamp',
        'selected_card',
        'emotion_tag',
        'usage_frequency',
    ];

    protected $casts = [
        'log_date' => 'date',
        'timestamp' => 'datetime',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class, 'child_id');
    }

    public function button(): BelongsTo
    {
        return $this->belongsTo(AacButton::class, 'button_id');
    }
}