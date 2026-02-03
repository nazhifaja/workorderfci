<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public function isProduksi(): bool
    {
        return $this->role === 'produksi';
    }

    public function isInventory(): bool
    {
        return $this->role === 'inventory';
    }
}
