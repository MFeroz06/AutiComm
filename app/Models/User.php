<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'account_status',
        'failed_login_attempts',
        'locked_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'locked_until' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function parentGuardian(): HasOne
    {
        return $this->hasOne(ParentGuardian::class, 'user_id');
    }

    public function ngoAdministrator(): HasOne
    {
        return $this->hasOne(NgoAdministrator::class, 'user_id');
    }

    public function isParent(): bool
    {
        return $this->role === 'Parents/Guardian';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'NGO Administrator';
    }
}