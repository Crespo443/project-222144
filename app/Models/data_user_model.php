<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class data_user_model extends Model
{
    protected $table = 'data_user';
    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'bio', 'avatar'];

    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }

    public function claps()
    {
        return $this->hasMany(Clap::class, 'user_id');
    }

    public function followers()
    {
        return $this->hasMany(Follow::class, 'following_id');
    }

    public function following()
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    public function isFollowing($userId)
    {
        return $this->following()->where('following_id', $userId)->exists();
    }

    public function followersCount()
    {
        return $this->followers()->count();
    }

    public function followingCount()
    {
        return $this->following()->count();
    }
}
