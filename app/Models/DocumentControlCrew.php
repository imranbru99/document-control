<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentControlCrew extends Model
{
    protected $table = 'b0182_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'station_name', 'crew_note', 'emergency_name'];

    protected $casts = ['hired_on' => 'date'];
}
