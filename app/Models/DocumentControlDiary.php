<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentControlDiary extends Model
{
    protected $table = 'b0182_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'entry_body', 'public_flag', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
