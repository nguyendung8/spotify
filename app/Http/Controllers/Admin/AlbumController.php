<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $query = Album::with('artist')->withCount('songs');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $albums = $query->latest()->paginate(20);
        $artists = Artist::orderBy('name')->get();

        return view('admin.albums.index', compact('albums', 'artists'));
    }

    public function create()
    {
        $artists = Artist::orderBy('name')->get();
        return view('admin.albums.create', compact('artists'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'artist_id' => 'required|exists:artists,id',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'release_date' => 'nullable|date',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('albums', 'public');
        }

        Album::create($validated);

        return redirect()
            ->route('admin.albums.index')
            ->with('success', 'Album đã được thêm!');
    }

    public function edit(Album $album)
    {
        $artists = Artist::orderBy('name')->get();
        return view('admin.albums.edit', compact('album', 'artists'));
    }

    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'artist_id' => 'required|exists:artists,id',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'release_date' => 'nullable|date',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image) {
                Storage::disk('public')->delete($album->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('albums', 'public');
        }

        $album->update($validated);

        return redirect()
            ->route('admin.albums.index')
            ->with('success', 'Album đã được cập nhật!');
    }

    public function destroy(Album $album)
    {
        if ($album->songs()->count() > 0) {
            return redirect()
                ->route('admin.albums.index')
                ->with('error', 'Không thể xóa album có bài hát!');
        }

        if ($album->cover_image) {
            Storage::disk('public')->delete($album->cover_image);
        }

        $album->delete();

        return redirect()
            ->route('admin.albums.index')
            ->with('success', 'Album đã được xóa!');
    }
}

