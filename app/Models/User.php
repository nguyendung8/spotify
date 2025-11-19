<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    public function playlists()
    {
        return $this->hasMany(Playlist::class);
    }

    public function listeningHistory()
    {
        return $this->hasMany(ListeningHistory::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function follows()
    {
        return $this->hasMany(UserFollow::class);
    }

    public function likes()
    {
        return $this->hasMany(UserLike::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function likedSongs()
    {
        return $this->likes()->where('item_type', 'song');
    }

    public function followedArtists()
    {
        return $this->follows()->where('following_type', 'artist');
    }
}
