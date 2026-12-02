<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuEngineeringCash extends Model
{
    protected $table = 'b0101_cash';

    protected $fillable = ['money_title', 'due_on', 'tax_amount', 'money_state', 'currency_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
