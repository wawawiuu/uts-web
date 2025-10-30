<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'activation_token',
    ];

    // Kolom yang disembunyikan saat serialisasi (misal ke JSON)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting tipe data
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
