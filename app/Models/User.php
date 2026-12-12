<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'google_id',
        'avatar',
        'user_type',
        'role',
        'subscription',
        'driver_rank',
        'is_verified',
        'status',
    ];

    protected $hidden = [
        'password',
        'google_id',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    // JWT ke liye - 2 methods zaroori hain
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'user_type' => $this->user_type,
            'role' => $this->role,
            'status' => $this->status,
        ];
    }

    // User ke saare refresh tokens
    public function refreshTokens()
    {
        return $this->hasMany(RefreshToken::class);
    }

    // Sirf active refresh tokens
    public function activeRefreshTokens()
    {
        return $this->hasMany(RefreshToken::class)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now());
    }
}