<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFarmCrew extends Model
{
    protected $table = 'b0526_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'active_crew', 'skill_name', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
