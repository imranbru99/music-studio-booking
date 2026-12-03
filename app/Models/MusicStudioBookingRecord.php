<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicStudioBookingRecord extends Model
{
    protected $table = 'b0859_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'due_on', 'window_start', 'window_end'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'due_on' => 'date', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
