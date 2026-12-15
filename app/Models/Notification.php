<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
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
=======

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
>>>>>>> yuan
    }
}