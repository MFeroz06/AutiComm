<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParentGuardian extends Model
{
    protected $table = 'parents_guardians';
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'mykad_passport_number',
        'full_name',
        'nationality',
        'relationship',
        'occupation',
        'salary_range',
        'permanent_address',
        'permanent_postcode',
        'permanent_city',
        'permanent_state',
        'correspondence_address',
        'postcode',
        'city',
        'state',
        'mobile_no',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Child::class, 'parent_id', 'user_id');
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class, 'parent_id', 'user_id');
    }

    public function emergencyAlerts(): HasMany
    {
        return $this->hasMany(EmergencyAlert::class, 'parent_id', 'user_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'parent_id', 'user_id');
    }

    public function customAacButtons(): HasMany
    {
        return $this->hasMany(AacButton::class, 'parent_id', 'user_id');
    }
}