<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AacCategory extends Model
{
    protected $fillable = [
        'category_name',
    ];

    public function buttons(): HasMany
    {
        return $this->hasMany(AacButton::class, 'category_id');
    }
}