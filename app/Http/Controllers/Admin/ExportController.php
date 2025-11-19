<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Song;
use App\Models\ListeningHistory;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.export');
    }

    public function export($type)
    {
        switch ($type) {
            case 'users':
                return $this->exportUsers();
            case 'songs':
                return $this->exportSongs();
            case 'listening-stats':
                return $this->exportListeningStats();
            default:
                return redirect()->back()->with('error', 'Invalid export type');
        }
    }

    private function exportUsers()
    {
        $users = User::with(['playlists', 'listeningHistory'])->get();

        $csv = "ID,Name,Email,Role,Active,Playlists Count,Listening Count,Created At\n";
        
        foreach ($users as $user) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s,%d,%d,%s\n",
                $user->id,
                $this->escapeCsv($user->name),
                $user->email,
                $user->role,
                $user->is_active ? 'Yes' : 'No',
                $user->playlists->count(),
                $user->listeningHistory->count(),
                $user->created_at->format('Y-m-d H:i:s')
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users-' . date('Y-m-d') . '.csv"',
        ]);
    }

    private function exportSongs()
    {
        $songs = Song::with(['artists', 'album', 'genres'])->get();

        $csv = "ID,Title,Artists,Album,Genres,Duration,Premium,Play Count,Created At\n";
        
        foreach ($songs as $song) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s,%d,%s,%d,%s\n",
                $song->id,
                $this->escapeCsv($song->title),
                $this->escapeCsv($song->artists->pluck('name')->join(', ')),
                $this->escapeCsv($song->album->title ?? 'N/A'),
                $this->escapeCsv($song->genres->pluck('name')->join(', ')),
                $song->duration ?? 0,
                $song->is_premium ? 'Yes' : 'No',
                $song->listeningHistory()->count(),
                $song->created_at->format('Y-m-d H:i:s')
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="songs-' . date('Y-m-d') . '.csv"',
        ]);
    }

    private function exportListeningStats()
    {
        $stats = ListeningHistory::select(
            'song_id',
            DB::raw('COUNT(*) as play_count')
        )
            ->with('song.artists')
            ->groupBy('song_id')
            ->orderBy('play_count', 'desc')
            ->get();

        $csv = "Song ID,Title,Artists,Play Count\n";
        
        foreach ($stats as $stat) {
            if ($stat->song) {
                $csv .= sprintf(
                    "%d,%s,%s,%d\n",
                    $stat->song_id,
                    $this->escapeCsv($stat->song->title),
                    $this->escapeCsv($stat->song->artists->pluck('name')->join(', ')),
                    $stat->play_count
                );
            }
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="listening-stats-' . date('Y-m-d') . '.csv"',
        ]);
    }

    private function escapeCsv($value)
    {
        return '"' . str_replace('"', '""', $value) . '"';
    }
}

