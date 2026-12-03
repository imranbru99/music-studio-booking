<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicStudioBookingParty extends Model
{
    protected $table = 'b0859_party';

    protected $fillable = ['account_name', 'contact_name', 'handler_name', 'balance_due', 'renewal_on', 'source_name'];

    protected $casts = ['balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
