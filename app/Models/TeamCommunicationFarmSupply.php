<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFarmSupply extends Model
{
    protected $table = 'b0526_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'preferred', 'quality_ok', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
