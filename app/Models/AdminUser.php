<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminUser extends Model
{
    protected $fillable = ['name', 'email', 'password', 'role', 'permissions', 'is_active', 'last_login_at'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean', 'permissions' => 'array', 'last_login_at' => 'datetime'];
    }
}
