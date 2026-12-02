<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyRetailReviewCash extends Model
{
    protected $table = 'b0068_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'paid_amount', 'reference_code', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
