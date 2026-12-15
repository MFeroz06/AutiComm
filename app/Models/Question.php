<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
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
=======

class Question extends Model
{
    protected $table = 'questions';
    protected $primaryKey = 'questionID';
    protected $fillable = ['questionNumber', 'questionText', 'riskAnswer', 'pageNumber'];

    public function responses()
    {
        return $this->hasMany(ScreeningResponse::class, 'questionID', 'questionID');
>>>>>>> yuan
    }
}