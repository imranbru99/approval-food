<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFoodSupply extends Model
{
    protected $table = 'b0148_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'last_cost', 'preferred', 'min_order'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
