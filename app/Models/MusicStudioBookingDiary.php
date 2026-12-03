<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicStudioBookingDiary extends Model
{
    protected $table = 'b0859_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'severity', 'witness_name', 'cost_impact', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
