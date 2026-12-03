<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFarmParty extends Model
{
    protected $table = 'b0526_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'reference_code', 'location_name', 'source_name'];

    protected $casts = [];
}
