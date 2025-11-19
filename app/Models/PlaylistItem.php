<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaylistItem extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'playlist_id',
        'song_id',
        'position',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function playlist()
    {
        return $this->belongsTo(Playlist::class);
    }

    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}

