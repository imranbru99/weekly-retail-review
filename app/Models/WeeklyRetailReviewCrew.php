<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyRetailReviewCrew extends Model
{
    protected $table = 'b0068_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hours_week', 'active_crew', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
