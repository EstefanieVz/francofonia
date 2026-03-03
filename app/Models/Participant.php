<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $table = 'participants';

    protected $fillable = [
        'user_id',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'ciudad',
        'municipio',
        'sexo',
        'qr_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visits()
    {
        return $this->hasMany(StandVisit::class);
    }

    public function surveyAnswers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    public function visitsLast30Minutes()
    {
        return $this->visits()
            ->where('scanned_at', '>=', now()->subMinutes(30))
            ->count();
    }

    public function canScan()
    {
        return $this->visitsLast30Minutes() < 5;
    }
}