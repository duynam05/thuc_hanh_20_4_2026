<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'student_id',
        'email',
        'avatar',
        'provider',
        'provider_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}