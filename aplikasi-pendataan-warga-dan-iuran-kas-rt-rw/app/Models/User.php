<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang diizinkan untuk diisi secara massal (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',               // <-- Ditambahkan
        'position',            // <-- Ditambahkan
        'address',             // <-- Ditambahkan
        'avatar',              // <-- Ditambahkan
        'email_notifications', // <-- Ditambahkan
        'dark_mode',           // <-- Ditambahkan
        'role',                // <-- Ditambahkan (jika ada di database)
    ];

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
        'email_verified_at'   => 'datetime',
        'password'            => 'hashed',
        'email_notifications' => 'boolean', // <-- Disarankan agar nilainya dikonversi ke true/false
        'dark_mode'           => 'boolean', // <-- Disarankan agar nilainya dikonversi ke true/false
    ];
}