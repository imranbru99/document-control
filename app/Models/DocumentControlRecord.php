<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentControlRecord extends Model
{
    protected $table = 'b0182_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'plant_note', 'priority_band', 'source_name'];

    protected $casts = [];
}
