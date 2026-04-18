<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens; // <--- Vérifie cet import
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable; // <--- Ajoute HasApiTokens ici

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];
}