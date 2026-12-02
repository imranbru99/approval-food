<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFoodParty extends Model
{
    protected $table = 'b0148_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'contact_name', 'credit_ok', 'priority_band'];

    protected $casts = ['credit_ok' => 'boolean'];
}
