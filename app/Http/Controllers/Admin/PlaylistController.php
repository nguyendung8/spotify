<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        $query = Playlist::with('user')->withCount('songs');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('is_public')) {
            $query->where('is_public', $request->is_public);
        }

        $playlists = $query->latest()->paginate(20);

        return view('admin.playlists.index', compact('playlists'));
    }

    public function show(Playlist $playlist)
    {
        $playlist->load(['user', 'songs.artists']);
        return view('admin.playlists.show', compact('playlist'));
    }

    public function destroy(Playlist $playlist)
    {
        $playlist->delete();

        return redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist đã được xóa!');
    }
}

