<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyRetailReviewDiary extends Model
{
    protected $table = 'b0068_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'closed_flag', 'public_flag', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
