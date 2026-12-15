<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScreeningResponse extends Model
{
    protected $fillable = [
        'screening_id',
        'question_id',
        'answer',
        'item_score',
    ];

    public function getResponseIDAttribute() { return $this->attributes['id'] ?? null; }
    public function getScreeningIDAttribute() { return $this->attributes['screening_id'] ?? null; }
    public function getQuestionIDAttribute() { return $this->attributes['question_id'] ?? null; }
    public function getItemScoreAttribute() { return $this->attributes['item_score'] ?? null; }

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class, 'screening_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}