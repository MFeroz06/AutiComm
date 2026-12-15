<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyAlert extends Model
{
    protected $table = 'emergency_alerts';
    protected $primaryKey = 'alertID';
    protected $fillable = ['childID', 'alertDateTime'];

    public function child()
    {
        return $this->belongsTo(Child::class, 'childID', 'childID');
    }

    public function notification()
    {
        return $this->hasOne(Notification::class, 'alertID', 'alertID');
    }
}