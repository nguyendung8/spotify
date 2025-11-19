<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListeningHistory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'listening_history';

    protected $fillable = [
        'user_id',
        'song_id',
        'listened_at',
    ];

    protected $casts = [
        'listened_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}

