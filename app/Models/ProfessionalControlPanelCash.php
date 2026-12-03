<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalControlPanelCash extends Model
{
    protected $table = 'b0630_cash';

    protected $fillable = ['money_title', 'money_state', 'reference_code', 'chase_on', 'receipt_sent', 'currency_code'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
