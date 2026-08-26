<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'phone_number',
        'poto_profile',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke Model Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Helper method untuk cek role pengguna
    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }
}