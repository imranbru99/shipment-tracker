<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentTrackerDiary extends Model
{
    protected $table = 'b0456_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'follow_up_on', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
