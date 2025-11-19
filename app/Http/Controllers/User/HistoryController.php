<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ListeningHistory;
use App\Models\Song;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'song_id' => 'required|exists:songs,id',
        ]);

        ListeningHistory::create([
            'user_id' => auth()->id(),
            'song_id' => $validated['song_id'],
            'listened_at' => now(),
            'created_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function index()
    {
        $history = ListeningHistory::with(['song.artists', 'song.album'])
            ->where('user_id', auth()->id())
            ->orderBy('listened_at', 'desc')
            ->paginate(50);

        $songs = $history->pluck('song')->unique('id');

        return view('user.history.index', compact('songs', 'history'));
    }

    public function recommendations()
    {
        $userId = auth()->id();

        $listenedSongIds = ListeningHistory::where('user_id', $userId)
            ->distinct()
            ->pluck('song_id')
            ->toArray();

        if (empty($listenedSongIds)) {
            $recommendations = Song::with(['artists', 'album'])
                ->where('is_premium', false)
                ->inRandomOrder()
                ->limit(20)
                ->get();
        } else {
            $lastListenedSongs = ListeningHistory::where('user_id', $userId)
                ->orderBy('listened_at', 'desc')
                ->limit(10)
                ->pluck('song_id')
                ->toArray();

            $genreIds = Song::whereIn('id', $lastListenedSongs)
                ->with('genres')
                ->get()
                ->pluck('genres.*.id')
                ->flatten()
                ->unique()
                ->toArray();

            $artistIds = Song::whereIn('id', $lastListenedSongs)
                ->with('artists')
                ->get()
                ->pluck('artists.*.id')
                ->flatten()
                ->unique()
                ->toArray();

            $recommendations = Song::with(['artists', 'album'])
                ->where(function($query) use ($genreIds, $artistIds, $listenedSongIds) {
                    if (!empty($genreIds)) {
                        $query->whereHas('genres', function($q) use ($genreIds) {
                            $q->whereIn('genres.id', $genreIds);
                        });
                    }
                    if (!empty($artistIds)) {
                        $query->orWhereHas('artists', function($q) use ($artistIds) {
                            $q->whereIn('artists.id', $artistIds);
                        });
                    }
                })
                ->whereNotIn('id', $listenedSongIds)
                ->inRandomOrder()
                ->limit(20)
                ->get();

            if ($recommendations->count() < 10) {
                $additionalSongs = Song::with(['artists', 'album'])
                    ->whereNotIn('id', $listenedSongIds)
                    ->whereNotIn('id', $recommendations->pluck('id'))
                    ->where('is_premium', false)
                    ->inRandomOrder()
                    ->limit(20 - $recommendations->count())
                    ->get();

                $recommendations = $recommendations->merge($additionalSongs);
            }
        }

        $topGenres = collect();
        $topArtists = collect();

        if (!empty($listenedSongIds)) {
            $listenedSongs = Song::with(['genres', 'artists'])
                ->whereIn('id', $listenedSongIds)
                ->get();

            $genreCounts = [];
            foreach ($listenedSongs as $song) {
                foreach ($song->genres as $genre) {
                    if (!isset($genreCounts[$genre->id])) {
                        $genreCounts[$genre->id] = ['genre' => $genre, 'count' => 0];
                    }
                    $genreCounts[$genre->id]['count']++;
                }
            }
            arsort($genreCounts);
            $topGenres = collect(array_slice($genreCounts, 0, 5))->pluck('genre');

            $artistCounts = [];
            foreach ($listenedSongs as $song) {
                foreach ($song->artists as $artist) {
                    if (!isset($artistCounts[$artist->id])) {
                        $artistCounts[$artist->id] = ['artist' => $artist, 'count' => 0];
                    }
                    $artistCounts[$artist->id]['count']++;
                }
            }
            arsort($artistCounts);
            $topArtists = collect(array_slice($artistCounts, 0, 5))->pluck('artist');
        }

        return view('user.history.recommendations', compact('recommendations', 'topGenres', 'topArtists'));
    }
}

