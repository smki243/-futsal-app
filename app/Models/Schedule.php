<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'time',
        'location',
        'coach_id',
        'status',
        'type',
        'notes',
        'attachments',
    ];
    
    protected $casts = [
        'date' => 'date',
        'attachments' => 'array',
    ];

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class);
    }
}
