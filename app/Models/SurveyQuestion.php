<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    protected $table = 'survey_questions';
    protected $fillable = [
        'question',
        'order',
    ];

    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }
}
