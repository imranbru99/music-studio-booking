<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicStudioBookingSupply extends Model
{
    protected $table = 'b0859_supply';

    protected $fillable = ['warehouse_name', 'last_cost', 'lead_days', 'next_delivery', 'preferred', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
