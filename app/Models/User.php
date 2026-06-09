<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'position',
        'phone',
        'payment_plan',
        'google_id',
        'google_token',
        'status',
        'province',
        'city',
        'address',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPlayer()
    {
        return $this->role === 'player';
    }

    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=bfff00&color=000';
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'coach_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function teamMemberships()
    {
        return $this->hasMany(TeamMember::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
