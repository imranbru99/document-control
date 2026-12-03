<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentControlParty extends Model
{
    protected $table = 'b0182_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'reference_code', 'opened_on', 'handler_name'];

    protected $casts = ['opened_on' => 'date'];
}
