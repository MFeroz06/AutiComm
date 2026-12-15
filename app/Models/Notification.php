<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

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

    public function getNotificationIDAttribute() { return $this->attributes['id'] ?? null; }
    public function getParentIDAttribute() { return $this->attributes['parent_id'] ?? null; }
    public function getAlertIDAttribute() { return $this->attributes['alert_id'] ?? null; }
    public function getScreeningIDAttribute() { return $this->attributes['screening_id'] ?? null; }
    public function getCreatedDateTimeAttribute()
    {
        return !empty($this->attributes['created_datetime'])
            ? Carbon::parse($this->attributes['created_datetime'])
            : null;
    }
    public function getDeliveryStatusAttribute() { return $this->attributes['delivery_status'] ?? null; }
    public function getIsReadAttribute() { return (bool) ($this->attributes['is_read'] ?? false); }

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