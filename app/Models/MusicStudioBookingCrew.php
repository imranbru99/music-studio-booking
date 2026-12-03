<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicStudioBookingCrew extends Model
{
    protected $table = 'b0859_crew';

    protected $fillable = ['station_name', 'skill_name', 'crew_note', 'language_name', 'hourly_rate', 'active_crew'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
