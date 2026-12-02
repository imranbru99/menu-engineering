<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuEngineeringParty extends Model
{
    protected $table = 'b0101_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'contact_name', 'open_balance'];

    protected $casts = ['open_balance' => 'decimal:2'];
}
