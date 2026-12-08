<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    public $timestamps = false; 
    protected $fillable = [
        'id_google',
        'nama_lengkap',
        'email',
        'no_telpon',
        'password',
        'role',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}