<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['user_id', 'title', 'slug', 'content', 'genre', 'image'];

    public function user()
    {
        return $this->belongsTo(data_user_model::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function claps()
    {
        return $this->hasMany(Clap::class);
    }

    public function clapsCount()
    {
        return $this->claps()->count();
    }

    public function isClappedBy($userId)
    {
        return $this->claps()->where('user_id', $userId)->exists();
    }
}
