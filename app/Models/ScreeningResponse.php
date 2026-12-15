<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScreeningResponse extends Model
{
    protected $fillable = [
        'screening_id',
        'question_id',
        'answer',
        'item_score',
    ];

    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class, 'screening_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
=======

class ScreeningResponse extends Model
{
    protected $table = 'screening_responses';
    protected $primaryKey = 'responseID';
    protected $fillable = ['screeningID', 'questionID', 'answer', 'itemScore'];

    public function screening()
    {
        return $this->belongsTo(Screening::class, 'screeningID', 'screeningID');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'questionID', 'questionID');
>>>>>>> yuan
    }
}