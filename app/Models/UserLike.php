<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLike extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'item_type',
        'item_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        switch ($this->item_type) {
            case 'song':
                return $this->belongsTo(Song::class, 'item_id');
            case 'album':
                return $this->belongsTo(Album::class, 'item_id');
            case 'artist':
                return $this->belongsTo(Artist::class, 'item_id');
            default:
                return null;
        }
    }
}

