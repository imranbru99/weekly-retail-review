<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyRetailReviewRecord extends Model
{
    protected $table = 'b0068_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'balance_due', 'approved_flag'];

    protected $casts = ['balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
