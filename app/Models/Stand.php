<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stand extends Model
{
    protected $table = 'stands';
    protected $fillable = [
        'nombre',
        'descripcion',
        'numero_mesa',
        'team_id',
        'collaborator_id',
        'activo',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function collaborator()
    {
        return $this->belongsTo(User::class, 'collaborator_id');
    }

    public function visits()
    {
        return $this->hasMany(StandVisit::class);
    }
}
