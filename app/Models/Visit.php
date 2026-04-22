<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{

    
protected $fillable = [
    'visitor_id',
    'purpose',
    'person_to_visit',
    'department',
    'date_of_visit',
    'time_in',
    'time_out',
    'duration',
    'status',
    'passcode',   
    'expires_at',    
];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }
}
