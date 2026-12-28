<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name', 'email', 'phone', 'password',
        'role', 'is_verified', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function shelters()
    {
        return $this->hasMany(Shelter::class, 'owner_id');
    }

    public function requests()
    {
        return $this->hasMany(Request::class, 'seeker_id');
    }

    public function createdRequests()
    {
        return $this->hasMany(Request::class, 'created_by_admin_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'seeker_id');
    }
}
