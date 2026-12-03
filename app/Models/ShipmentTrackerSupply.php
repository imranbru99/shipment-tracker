<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentTrackerSupply extends Model
{
    protected $table = 'b0456_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
