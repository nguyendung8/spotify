<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function create()
    {
        return view('user.playlists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'is_public' => 'boolean',
        ]);

        $playlist = Playlist::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()
            ->route('user.playlists.show', $playlist)
            ->with('success', 'Playlist đã được tạo thành công!');
    }

    public function show(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id() && !$playlist->is_public) {
            abort(403, 'Bạn không có quyền xem playlist này.');
        }

        $playlist->load(['user', 'songs.artists', 'songs.album']);

        return view('user.playlists.show', compact('playlist'));
    }

    public function edit(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền chỉnh sửa playlist này.');
        }

        return view('user.playlists.edit', compact('playlist'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'is_public' => 'boolean',
        ]);

        $playlist->update([
            'title' => $validated['title'],
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()
            ->route('user.playlists.show', $playlist)
            ->with('success', 'Playlist đã được cập nhật!');
    }

    public function destroy(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $playlist->delete();

        return redirect()
            ->route('library.playlists')
            ->with('success', 'Playlist đã được xóa!');
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'song_id' => 'required|exists:songs,id',
        ]);

        $exists = $playlist->songs()->where('song_id', $request->song_id)->exists();

        if ($exists) {
            return response()->json(['message' => 'Bài hát đã có trong playlist'], 200);
        }

        $maxPosition = $playlist->items()->max('position') ?? 0;

        $playlist->songs()->attach($request->song_id, [
            'position' => $maxPosition + 1,
            'created_at' => now(),
        ]);

        return response()->json(['message' => 'Đã thêm vào playlist', 'success' => true]);
    }

    public function removeSong(Playlist $playlist, Song $song)
    {
        if ($playlist->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $playlist->songs()->detach($song->id);

        return response()->json(['message' => 'Đã xóa khỏi playlist', 'success' => true]);
    }
}

