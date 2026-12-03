<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalControlPanelDiary extends Model
{
    protected $table = 'b0630_diary';

    protected $fillable = ['location_name', 'severity', 'attachment_ref', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
