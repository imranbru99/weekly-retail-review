<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyRetailReviewParty extends Model
{
    protected $table = 'b0068_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'due_on', 'approved_flag'];

    protected $casts = ['last_visit_on' => 'date', 'due_on' => 'date', 'approved_flag' => 'boolean'];
}
