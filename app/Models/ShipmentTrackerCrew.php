<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentTrackerCrew extends Model
{
    protected $table = 'b0456_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'phone_no', 'emergency_name', 'language_name'];

    protected $casts = [];
}
