<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'file_path',
        'cover_image',
        'album_id',
        'duration',
        'lyrics',
        'is_premium',
    ];

    protected $casts = [
        'is_premium' => 'boolean',
        'duration' => 'integer',
    ];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function artists()
    {
        return $this->belongsToMany(Artist::class, 'song_artist');
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'song_genre');
    }

    public function playlistItems()
    {
        return $this->hasMany(PlaylistItem::class);
    }

    public function listeningHistory()
    {
        return $this->hasMany(ListeningHistory::class);
    }

    public function likes()
    {
        return $this->hasMany(UserLike::class, 'item_id')
            ->where('item_type', 'song');
    }

    public function getDurationFormattedAttribute()
    {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }
}

