<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalControlPanelCrew extends Model
{
    protected $table = 'b0630_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'hired_on', 'station_name', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
