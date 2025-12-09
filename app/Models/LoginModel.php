<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginModel extends Model
{
    protected $table = 'data_user';
    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'bio'];
}
