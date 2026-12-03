<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalControlPanelParty extends Model
{
    protected $table = 'b0630_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'quantity_count', 'window_end', 'source_name'];

    protected $casts = ['window_end' => 'datetime'];
}
