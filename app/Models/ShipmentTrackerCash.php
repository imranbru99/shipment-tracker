<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentTrackerCash extends Model
{
    protected $table = 'b0456_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'money_note', 'money_state', 'chase_on', 'receipt_sent'];

    protected $casts = ['approved_flag' => 'boolean', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
