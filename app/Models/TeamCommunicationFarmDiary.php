<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFarmDiary extends Model
{
    protected $table = 'b0526_diary';

    protected $fillable = ['entry_title', 'happened_at', 'closed_flag', 'attachment_ref', 'minutes_spent', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
