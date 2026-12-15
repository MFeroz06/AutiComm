<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $table = 'children';

    protected $fillable = [
        'parent_id',
        'mykid_number',
        'full_name',
        'date_of_birth',
        'gender',
        'nationality',
        'education_category',
        'correspondence_address',
        'city',
        'postcode',
        'state',
        'medical_condition',
        'language_preference',
        'bppoku_status',
        'screening_status',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    public function getChildIDAttribute() { return $this->attributes['id'] ?? null; }
    public function getFullNameAttribute() { return $this->attributes['full_name'] ?? null; }
    public function getScreeningStatusAttribute() { return $this->attributes['screening_status'] ?? null; }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class, 'parent_id', 'user_id');
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class, 'child_id');
    }

    public function emergencyAlerts(): HasMany
    {
        return $this->hasMany(EmergencyAlert::class, 'child_id');
    }

    public function communicationLogs(): HasMany
    {
        return $this->hasMany(CommunicationLog::class, 'child_id');
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(ChildProgress::class, 'child_id');
    }

    public function ageInMonths(): int
    {
        return (int) $this->date_of_birth->diffInMonths(now());
    }
}