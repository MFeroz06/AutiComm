<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';
    protected $primaryKey = 'questionID';
    protected $fillable = ['questionNumber', 'questionText', 'riskAnswer', 'pageNumber'];

    public function responses()
    {
        return $this->hasMany(ScreeningResponse::class, 'questionID', 'questionID');
    }
}