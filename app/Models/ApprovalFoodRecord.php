<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFoodRecord extends Model
{
    protected $table = 'b0148_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'handler_name', 'window_end'];

    protected $casts = ['bill_total' => 'decimal:2', 'window_end' => 'datetime'];
}
