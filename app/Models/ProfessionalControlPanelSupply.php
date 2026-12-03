<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalControlPanelSupply extends Model
{
    protected $table = 'b0630_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
