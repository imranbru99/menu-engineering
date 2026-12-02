<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuEngineeringSupply extends Model
{
    protected $table = 'b0101_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'next_delivery', 'contact_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
