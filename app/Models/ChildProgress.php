<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildProgress extends Model
{
    protected $table = 'child_progress';

    protected $fillable = [
        'child_id',
        'record_date',
        'milestone_note',
        'progress_percentage',
        'progress_trend',
        'date_range_start',
        'date_range_end',
    ];

    protected $casts = [
        'record_date' => 'date',
        'date_range_start' => 'date',
        'date_range_end' => 'date',
        'progress_percentage' => 'decimal:2',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}