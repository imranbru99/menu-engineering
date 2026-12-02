<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuEngineeringRecord extends Model
{
    protected $table = 'b0101_record';

    protected $fillable = ['dish_name', 'course_name', 'menu_price', 'recipe_note', 'ticket_no', 'window_start'];

    protected $casts = ['menu_price' => 'decimal:2', 'window_start' => 'datetime'];
}
