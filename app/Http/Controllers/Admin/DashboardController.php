<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Song;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Playlist;
use App\Models\ListeningHistory;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_songs' => Song::count(),
            'total_albums' => Album::count(),
            'total_artists' => Artist::count(),
            'total_genres' => Genre::count(),
            'total_playlists' => Playlist::count(),
            'total_plays' => ListeningHistory::count(),
            'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
        ];

        $topSongs = Song::withCount('listeningHistory')
            ->with('artists')
            ->orderBy('listening_history_count', 'desc')
            ->take(10)
            ->get();

        $topArtists = Artist::withCount('followers')
            ->orderBy('followers_count', 'desc')
            ->take(10)
            ->get();

        $recentUsers = User::latest()->take(10)->get();

        $recentSongs = Song::with('artists', 'album')
            ->latest()
            ->take(10)
            ->get();

        $playsPerDay = ListeningHistory::select(
            DB::raw('DATE(listened_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('listened_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'topSongs',
            'topArtists',
            'recentUsers',
            'recentSongs',
            'playsPerDay'
        ));
    }
}

