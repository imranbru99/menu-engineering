<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuEngineeringDiary extends Model
{
    protected $table = 'b0101_diary';

    protected $fillable = ['entry_title', 'location_name', 'closed_flag', 'entry_body', 'cost_impact', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
