<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyRetailReviewSupply extends Model
{
    protected $table = 'b0068_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'contact_name', 'contract_until', 'quality_ok', 'tax_number'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
