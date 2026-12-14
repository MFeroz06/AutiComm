<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'question_number',
        'question_text',
        'risk_answer',
        'page_number',
    ];

    public function responses(): HasMany
    {
        return $this->hasMany(ScreeningResponse::class, 'question_id');
    }
}