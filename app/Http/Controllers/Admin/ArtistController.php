<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistController extends Controller
{
    public function index(Request $request)
    {
        $query = Artist::withCount(['songs', 'albums', 'followers']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $artists = $query->latest()->paginate(20);

        return view('admin.artists.index', compact('artists'));
    }

    public function create()
    {
        return view('admin.artists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        Artist::create($validated);

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'Nghệ sĩ đã được thêm!');
    }

    public function edit(Artist $artist)
    {
        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($artist->avatar) {
                Storage::disk('public')->delete($artist->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $artist->update($validated);

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'Nghệ sĩ đã được cập nhật!');
    }

    public function destroy(Artist $artist)
    {
        if ($artist->songs()->count() > 0) {
            return redirect()
                ->route('admin.artists.index')
                ->with('error', 'Không thể xóa nghệ sĩ có bài hát!');
        }

        if ($artist->avatar) {
            Storage::disk('public')->delete($artist->avatar);
        }

        $artist->delete();

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'Nghệ sĩ đã được xóa!');
    }
}

