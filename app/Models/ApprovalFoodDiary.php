<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFoodDiary extends Model
{
    protected $table = 'b0148_diary';

    protected $fillable = ['owner_name', 'entry_body', 'attachment_ref', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
