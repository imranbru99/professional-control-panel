<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalControlPanelRecord extends Model
{
    protected $table = 'b0630_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'fee_amount', 'reference_code', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'fee_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
