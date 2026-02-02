<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_telepon',
        'role',
        'foto_profil',
        'status'
    ];

    protected $hidden = [
        'password',
    ];

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }
}