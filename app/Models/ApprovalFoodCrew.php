<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalFoodCrew extends Model
{
    protected $table = 'b0148_crew';

    protected $fillable = ['crew_name', 'active_crew', 'station_name', 'review_on', 'overtime_ok', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
