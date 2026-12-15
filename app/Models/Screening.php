<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screening extends Model
{
    protected $fillable = [
        'child_id',
        'parent_id',
        'screening_datetime',
        'screening_status',
        'total_score',
        'risk_level',
        'clinical_remarks',
    ];

    protected $casts = [
        'screening_datetime' => 'datetime',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class, 'child_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class, 'parent_id', 'user_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ScreeningResponse::class, 'screening_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'screening_id');
=======

class Screening extends Model
{
    protected $table = 'screenings';
    protected $primaryKey = 'screeningID';
    protected $fillable = [
        'parentID',
        'childID',
        'screeningDateTime',
        'screeningStatus',
        'totalScore',
        'riskLevel',
    ];

    public function parentGuardian()
    {
        return $this->belongsTo(ParentGuardian::class, 'parentID', 'parentID');
    }

    public function child()
    {
        return $this->belongsTo(Child::class, 'childID', 'childID');
    }

    public function responses()
    {
        return $this->hasMany(ScreeningResponse::class, 'screeningID', 'screeningID');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'screeningID', 'screeningID');
>>>>>>> yuan
    }
}