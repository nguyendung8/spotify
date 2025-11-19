<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bio',
        'avatar',
    ];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function songs()
    {
        return $this->belongsToMany(Song::class, 'song_artist');
    }

    public function followers()
    {
        return $this->hasMany(UserFollow::class, 'following_id')
            ->where('following_type', 'artist');
    }

    public function likes()
    {
        return $this->hasMany(UserLike::class, 'item_id')
            ->where('item_type', 'artist');
    }
}

