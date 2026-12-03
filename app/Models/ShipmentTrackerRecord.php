<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentTrackerRecord extends Model
{
    protected $table = 'b0456_record';

    protected $fillable = ['waybill_no', 'consignee', 'departed_at', 'lane_name', 'delivered', 'external_ref'];

    protected $casts = ['departed_at' => 'datetime', 'delivered' => 'boolean'];
}
