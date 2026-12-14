<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AacButton extends Model
{
    protected $fillable = [
        'parent_id',
        'category_id',
        'button_label',
        'image_path',
        'audio_path',
        'is_emergency',
        'is_default',
    ];

    protected $casts = [
        'is_emergency' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ParentGuardian::class, 'parent_id', 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AacCategory::class, 'category_id');
    }

    public function communicationLogs(): HasMany
    {
        return $this->hasMany(CommunicationLog::class, 'button_id');
    }
}