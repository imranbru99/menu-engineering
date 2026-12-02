<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuEngineeringCrew extends Model
{
    protected $table = 'b0101_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'active_crew', 'station_name', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
