<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'parent_id',
        'screening_id',
        'alert_id',
        'message',
        'created_datetime',
        'delivery_status',
        'is_read',
    ];

    protected $casts = [
        'created_datetime' => 'datetime',
        'is_read' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class, 'parent_id', 'user_id');
    }

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class, 'screening_id');
    }

    public function emergencyAlert(): BelongsTo
    {
        return $this->belongsTo(EmergencyAlert::class, 'alert_id');
    }
}