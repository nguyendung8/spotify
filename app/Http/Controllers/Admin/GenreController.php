<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('songs')->orderBy('name')->paginate(20);
        return view('admin.genres.index', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:genres,name',
        ]);

        Genre::create(['name' => $request->name]);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Thể loại đã được thêm!');
    }

    public function update(Request $request, Genre $genre)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:genres,name,' . $genre->id,
        ]);

        $genre->update(['name' => $request->name]);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Thể loại đã được cập nhật!');
    }

    public function destroy(Genre $genre)
    {
        if ($genre->songs()->count() > 0) {
            return redirect()
                ->route('admin.genres.index')
                ->with('error', 'Không thể xóa thể loại có bài hát!');
        }

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Thể loại đã được xóa!');
    }
}

