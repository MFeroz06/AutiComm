<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'notificationID';
    protected $fillable = [
        'parentID',
        'alertID',
        'screeningID',
        'message',
        'createdDateTime',
        'deliveryStatus',
        'isRead',
    ];

    public function parentGuardian()
    {
        return $this->belongsTo(ParentGuardian::class, 'parentID', 'parentID');
    }

    public function emergencyAlert()
    {
        return $this->belongsTo(EmergencyAlert::class, 'alertID', 'alertID');
    }

    public function screening()
    {
        return $this->belongsTo(Screening::class, 'screeningID', 'screeningID');
    }
}