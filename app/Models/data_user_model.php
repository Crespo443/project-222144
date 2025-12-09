<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class data_user_model extends Model
{
    protected $table = 'data_user';
    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'bio'];
}
