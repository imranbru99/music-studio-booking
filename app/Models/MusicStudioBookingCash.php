<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicStudioBookingCash extends Model
{
    protected $table = 'b0859_cash';

    protected $fillable = ['currency_code', 'late_fee', 'due_on', 'paid_amount', 'method_name', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
