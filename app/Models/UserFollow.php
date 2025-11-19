<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFollow extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'following_type',
        'following_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function following()
    {
        if ($this->following_type === 'artist') {
            return $this->belongsTo(Artist::class, 'following_id');
        }
        return $this->belongsTo(User::class, 'following_id');
    }
}

