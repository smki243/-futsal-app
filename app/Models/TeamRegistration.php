<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_name',
        'manager_name',
        'phone',
        'player_count',
        'status',
        'notes',
        'sparing_date',
    ];
}
