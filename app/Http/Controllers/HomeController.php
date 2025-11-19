<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $recentSongs = Song::with(['artists', 'album'])
            ->latest()
            ->take(12)
            ->get();

        $popularSongs = Song::with(['artists', 'album'])
            ->withCount('listeningHistory')
            ->orderBy('listening_history_count', 'desc')
            ->take(10)
            ->get();

        $featuredArtists = Artist::withCount('followers')
            ->orderBy('followers_count', 'desc')
            ->take(6)
            ->get();

        $newAlbums = Album::with('artist')
            ->latest()
            ->take(8)
            ->get();

        $genres = Genre::all();

        return view('home', compact(
            'recentSongs',
            'popularSongs',
            'featuredArtists',
            'newAlbums',
            'genres'
        ));
    }
}

