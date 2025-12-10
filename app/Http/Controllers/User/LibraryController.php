<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\Album;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $playlists = Playlist::where('user_id', $user->id)
            ->withCount('songs')
            ->latest()
            ->get();

        $likedSongs = Song::with(['artists', 'album'])
            ->whereHas('likes', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        $likedAlbums = Album::with('artist')
            ->whereHas('likes', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        $recentlyPlayed = Song::with(['artists', 'album'])
            ->whereHas('listeningHistory', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->withCount('listeningHistory')
            ->orderBy('listening_history_count', 'desc')
            ->limit(20)
            ->get();

        return view('library', compact(
            'playlists',
            'likedSongs',
            'likedAlbums',
            'recentlyPlayed'
        ));
    }

    public function playlists()
    {
        $playlists = Playlist::where('user_id', auth()->id())
            ->withCount('songs')
            ->latest()
            ->paginate(20);

        return view('library.playlists', compact('playlists'));
    }

    public function likedSongs()
    {
        $songs = Song::with(['artists', 'album'])
            ->whereHas('likes', function($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(50);

        return view('library.liked-songs', compact('songs'));
    }
}

