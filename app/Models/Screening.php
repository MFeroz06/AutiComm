<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    }
}