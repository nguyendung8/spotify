<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return view('search', [
                'query' => '',
                'songs' => collect(),
                'albums' => collect(),
                'artists' => collect(),
                'playlists' => collect(),
            ]);
        }

        $songs = Song::with(['artists', 'album'])
            ->where('title', 'like', '%' . $query . '%')
            ->limit(10)
            ->get();

        $albums = Album::with('artist')
            ->where('title', 'like', '%' . $query . '%')
            ->limit(8)
            ->get();

        $artists = Artist::where('name', 'like', '%' . $query . '%')
            ->limit(8)
            ->get();

        $playlists = Playlist::with('user')
            ->where('is_public', true)
            ->where('title', 'like', '%' . $query . '%')
            ->limit(8)
            ->get();

        return view('search', compact('query', 'songs', 'albums', 'artists', 'playlists'));
    }
}

