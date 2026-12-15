<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    }
}