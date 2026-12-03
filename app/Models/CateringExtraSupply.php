<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringExtraSupply extends Model
{
    protected $table = 'b0883_supply';

    protected $fillable = ['contact_name', 'contract_until', 'quality_ok', 'warehouse_name', 'supply_note', 'last_cost'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean', 'last_cost' => 'decimal:2'];
}
