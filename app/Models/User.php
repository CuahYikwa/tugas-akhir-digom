<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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
        'gereja_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function gereja()
    {
        return $this->belongsTo(Gereja::class, 'gereja_id');
    }

    public function isAdminKlasis(): bool
    {
        return $this->role === 'admin_klasis';
    }

    public function isAdminGereja(): bool
    {
        return $this->role === 'admin_gereja';
    }
}