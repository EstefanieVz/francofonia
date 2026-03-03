<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'teams';
    protected $fillable = [
        'nombre_equipo',
        'responsable',
    ];

    public function stands()
    {
        return $this->hasMany(Stand::class);
    }

    public function foods()
    {
        return $this->hasMany(Food::class);
    }
}
