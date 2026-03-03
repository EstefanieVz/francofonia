<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandVisit extends Model
{
    protected $table = 'stand_visits';
    protected $fillable = [
        'participant_id',
        'stand_id',
        'registered_by',
        'scanned_at',
    ];

    protected $dates = ['scanned_at'];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function stand()
    {
        return $this->belongsTo(Stand::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
