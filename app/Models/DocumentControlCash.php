<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentControlCash extends Model
{
    protected $table = 'b0182_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'money_state', 'chase_on', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
