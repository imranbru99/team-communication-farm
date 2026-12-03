<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFarmCash extends Model
{
    protected $table = 'b0526_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'money_state', 'receipt_sent', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'receipt_sent' => 'boolean'];
}
