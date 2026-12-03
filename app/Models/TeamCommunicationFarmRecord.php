<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFarmRecord extends Model
{
    protected $table = 'b0526_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'tax_amount', 'condition_note', 'source_name'];

    protected $casts = ['irrigated' => 'boolean', 'tax_amount' => 'decimal:2'];
}
