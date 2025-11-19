@extends('layouts.admin')

@section('title', 'Chi tiết Playlist - Admin')
@section('page-title', 'Chi tiết Playlist')

@section('content')
    <div style="max-width: 1200px;">
        <div class="form-section">
            <div style="display: flex; gap: 24px; align-items: start;">
                <div style="width: 200px; height: 200px; border-radius: 8px; background: linear-gradient(135deg, #1ed760, #1db954); display: flex; align-items: center; justify-content: center; font-size: 64px; flex-shrink: 0;">
                    📚
                </div>
                <div style="flex: 1;">
                    <div style="font-size: 12px; color: var(--text-subdued); margin-bottom: 8px;">PLAYLIST</div>
                    <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 16px;">{{ $playlist->title }}</h1>
                    <div style="display: flex; align-items: center; gap: 16px; color: var(--text-subdued);">
                        <span>👤 {{ $playlist->user->name }}</span>
                        <span>•</span>
                        <span>{{ $playlist->songs->count() }} bài hát</span>
                        <span>•</span>
                        @if($playlist->is_public)
                            <span class="badge badge-success">Công khai</span>
                        @else
                            <span class="badge badge-info">Riêng tư</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="data-table">
            <div class="table-header">
                <h3 class="table-title">Danh sách bài hát</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Bài hát</th>
                        <th>Nghệ sĩ</th>
                        <th>Album</th>
                        <th>Thời lượng</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($playlist->songs as $index => $song)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                @if($song->cover_image)
                                    <img src="{{ asset('storage/' . $song->cover_image) }}" 
                                         style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 4px; background: var(--bg-highlight); display: flex; align-items: center; justify-content: center;">
                                        🎵
                                    </div>
                                @endif
                                <div style="font-weight: 600;">{{ $song->title }}</div>
                            </div>
                        </td>
                        <td>{{ $song->artists->pluck('name')->join(', ') }}</td>
                        <td>{{ $song->album->title ?? '-' }}</td>
                        <td>{{ $song->duration_formatted ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 48px; color: var(--text-subdued);">
                            Playlist trống
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            <a href="{{ route('admin.playlists.index') }}" class="btn btn-secondary">
                ← Quay lại
            </a>
        </div>
    </div>
@endsection

