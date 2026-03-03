<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';

    protected $fillable = [
        'nombre',
        'descripcion',
        'ingredientes',
        'imagen',
        'team_id',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
