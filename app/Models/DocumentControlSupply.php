<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentControlSupply extends Model
{
    protected $table = 'b0182_supply';

    protected $fillable = ['item_name', 'sku_code', 'preferred', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
