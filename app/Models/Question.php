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

    public function getQuestionIDAttribute() { return $this->attributes['id'] ?? null; }
    public function getQuestionNumberAttribute() { return $this->attributes['question_number'] ?? null; }
    public function getQuestionTextAttribute() { return $this->attributes['question_text'] ?? null; }
    public function getRiskAnswerAttribute() { return $this->attributes['risk_answer'] ?? null; }
    public function getPageNumberAttribute() { return $this->attributes['page_number'] ?? null; }

    public function responses(): HasMany
    {
        return $this->hasMany(ScreeningResponse::class, 'question_id');
    }
}