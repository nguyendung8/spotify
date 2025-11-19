<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function index(Request $request)
    {
        $query = Song::with(['artists', 'album', 'genres']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('artist_id')) {
            $query->whereHas('artists', function($q) use ($request) {
                $q->where('artists.id', $request->artist_id);
            });
        }

        if ($request->filled('album_id')) {
            $query->where('album_id', $request->album_id);
        }

        $songs = $query->latest()->paginate(20);
        $artists = Artist::orderBy('name')->get();
        $albums = Album::with('artist')->orderBy('title')->get();

        return view('admin.songs.index', compact('songs', 'artists', 'albums'));
    }

    public function create()
    {
        $artists = Artist::orderBy('name')->get();
        $albums = Album::with('artist')->orderBy('title')->get();
        $genres = Genre::orderBy('name')->get();

        return view('admin.songs.create', compact('artists', 'albums', 'genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'file' => 'required|file|mimes:mp3,wav,ogg|max:20480',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'album_id' => 'nullable|exists:albums,id',
            'artist_ids' => 'required|array|min:1',
            'artist_ids.*' => 'exists:artists,id',
            'genre_ids' => 'nullable|array',
            'genre_ids.*' => 'exists:genres,id',
            'duration' => 'nullable|integer|min:1',
            'lyrics' => 'nullable|string',
            'is_premium' => 'boolean',
        ]);

        $filePath = $request->file('file')->store('songs', 'public');

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $song = Song::create([
            'title' => $validated['title'],
            'file_path' => $filePath,
            'cover_image' => $coverPath,
            'album_id' => $validated['album_id'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'lyrics' => $validated['lyrics'] ?? null,
            'is_premium' => $request->boolean('is_premium'),
        ]);

        $song->artists()->attach($validated['artist_ids']);

        if (!empty($validated['genre_ids'])) {
            $song->genres()->attach($validated['genre_ids']);
        }

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Bài hát đã được thêm thành công!');
    }

    public function edit(Song $song)
    {
        $song->load(['artists', 'genres']);
        $artists = Artist::orderBy('name')->get();
        $albums = Album::with('artist')->orderBy('title')->get();
        $genres = Genre::orderBy('name')->get();

        return view('admin.songs.edit', compact('song', 'artists', 'albums', 'genres'));
    }

    public function update(Request $request, Song $song)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'file' => 'nullable|file|mimes:mp3,wav,ogg|max:20480',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'album_id' => 'nullable|exists:albums,id',
            'artist_ids' => 'required|array|min:1',
            'artist_ids.*' => 'exists:artists,id',
            'genre_ids' => 'nullable|array',
            'genre_ids.*' => 'exists:genres,id',
            'duration' => 'nullable|integer|min:1',
            'lyrics' => 'nullable|string',
            'is_premium' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($song->file_path);
            $validated['file_path'] = $request->file('file')->store('songs', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($song->cover_image) {
                Storage::disk('public')->delete($song->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $song->update([
            'title' => $validated['title'],
            'file_path' => $validated['file_path'] ?? $song->file_path,
            'cover_image' => $validated['cover_image'] ?? $song->cover_image,
            'album_id' => $validated['album_id'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'lyrics' => $validated['lyrics'] ?? null,
            'is_premium' => $request->boolean('is_premium'),
        ]);

        $song->artists()->sync($validated['artist_ids']);
        $song->genres()->sync($validated['genre_ids'] ?? []);

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Bài hát đã được cập nhật!');
    }

    public function destroy(Song $song)
    {
        Storage::disk('public')->delete($song->file_path);
        
        if ($song->cover_image) {
            Storage::disk('public')->delete($song->cover_image);
        }

        $song->delete();

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Bài hát đã được xóa!');
    }
}

