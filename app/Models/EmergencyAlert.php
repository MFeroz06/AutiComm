<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class EmergencyAlert extends Model
{
    protected $fillable = [
        'child_id',
        'parent_id',
        'alert_datetime',
    ];

    protected $casts = [
        'alert_datetime' => 'datetime',
    ];

    public function getAlertIDAttribute() { return $this->attributes['id'] ?? null; }
    public function getChildIDAttribute() { return $this->attributes['child_id'] ?? null; }
    public function getParentIDAttribute() { return $this->attributes['parent_id'] ?? null; }
    public function getAlertDateTimeAttribute()
    {
        return !empty($this->attributes['alert_datetime'])
            ? Carbon::parse($this->attributes['alert_datetime'])
            : null;
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class, 'child_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class, 'parent_id', 'user_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'alert_id');
    }

    public function notification(): HasOne
    {
        return $this->hasOne(Notification::class, 'alert_id');
    }
}