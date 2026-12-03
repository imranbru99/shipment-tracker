<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentTrackerParty extends Model
{
    protected $table = 'b0456_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'reference_code', 'due_on', 'window_start'];

    protected $casts = ['credit_ok' => 'boolean', 'due_on' => 'date', 'window_start' => 'datetime'];
}
