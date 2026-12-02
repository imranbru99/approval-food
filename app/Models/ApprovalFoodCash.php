<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFoodCash extends Model
{
    protected $table = 'b0148_cash';

    protected $fillable = ['money_title', 'paid_amount', 'method_name', 'money_state', 'chase_on', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
