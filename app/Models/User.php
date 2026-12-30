<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array { return ['password' => 'hashed']; }

  

    public function roleName(): ?string
    {
        return DB::table('roles')->where('id', $this->role_id)->value('name');
    }
}