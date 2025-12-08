<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'password',
        'role',      // added
        'status',    // added
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * User Settings Relationship
     */
    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

    /**
     * CHECK IF USER IS ADMIN
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * CHECK IF USER IS SUPER ADMIN
     */
    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    /**
     * Scope for non-admin users
     */
    public function scopeNonAdmin($query)
    {
        return $query->where('role', '!=', 'admin');
    }

    /**
     * Scope for admin users only
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope for superadmin users only
     */
    public function scopeSuperAdmin($query)
    {
        return $query->where('role', 'superadmin');
    }
}
