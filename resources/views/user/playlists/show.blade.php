@extends('layouts.app')

@section('title', $playlist->title . ' - Playlist')

@section('content')
    <div style="margin-bottom: 32px;">
        <div style="display: flex; gap: 24px; align-items: end; margin-bottom: 24px;">
            <div style="width: 200px; height: 200px; background: linear-gradient(135deg, #1ed760, #1db954); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 80px; flex-shrink: 0; box-shadow: 0 8px 24px rgba(0,0,0,0.3);">
                📚
            </div>
            <div>
                <div style="font-size: 12px; font-weight: 600; margin-bottom: 8px;">
                    @if($playlist->is_public)
                        PLAYLIST CÔNG KHAI
                    @else
                        PLAYLIST RIÊNG TƯ
                    @endif
                </div>
                <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 16px;">{{ $playlist->title }}</h1>
                <p style="color: var(--text-subdued);">
                    {{ $playlist->user->name }} • {{ $playlist->songs->count() }} bài hát
                </p>
                @if($playlist->user_id === auth()->id())
                <div style="margin-top: 16px; display: flex; gap: 12px;">
                    <a href="{{ route('user.playlists.edit', $playlist) }}" class="btn btn-secondary btn-sm">
                        ✏️ Chỉnh sửa
                    </a>
                    <form action="{{ route('user.playlists.destroy', $playlist) }}" method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc muốn xóa playlist này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑️ Xóa</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    @if($playlist->songs->count() > 0)
        <div style="margin-bottom: 24px;">
            <button 
                class="btn btn-success" 
                style="font-size: 18px; padding: 14px 32px;"
                data-play-song="{{ $playlist->songs->first()->id }}"
                data-song-title="{{ $playlist->songs->first()->title }}"
                data-song-artist="{{ $playlist->songs->first()->artists->pluck('name')->join(', ') }}"
                data-song-url="{{ asset('storage/' . $playlist->songs->first()->file_path) }}"
                data-song-cover="{{ $playlist->songs->first()->cover_image ? asset('storage/' . $playlist->songs->first()->cover_image) : '' }}"
            >
                ▶️ Phát tất cả
            </button>
        </div>

        <div style="background: var(--bg-elevated); border-radius: 8px; padding: 16px;">
            @foreach($playlist->songs as $index => $song)
                <div style="display: grid; grid-template-columns: 40px 1fr 200px 120px; gap: 16px; padding: 12px; align-items: center; border-radius: 4px; transition: background 0.2s; cursor: pointer;"
                     class="playlist-song-item">
                    <div style="color: var(--text-subdued);">{{ $index + 1 }}</div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        @if($song->cover_image)
                            <img src="{{ asset('storage/' . $song->cover_image) }}" style="width: 48px; height: 48px; border-radius: 4px;">
                        @else
                            <div style="width: 48px; height: 48px; border-radius: 4px; background: var(--bg-highlight); display: flex; align-items: center; justify-content: center;">🎵</div>
                        @endif
                        <div style="min-width: 0;">
                            <div style="font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $song->title }}</div>
                            <div style="font-size: 14px; color: var(--text-subdued); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $song->artists->pluck('name')->join(', ') }}
                            </div>
                        </div>
                    </div>
                    <div style="color: var(--text-subdued); font-size: 14px;">{{ $song->album->title ?? '-' }}</div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <button 
                            class="btn btn-sm btn-success"
                            data-play-song="{{ $song->id }}"
                            data-song-title="{{ $song->title }}"
                            data-song-artist="{{ $song->artists->pluck('name')->join(', ') }}"
                            data-song-url="{{ asset('storage/' . $song->file_path) }}"
                            data-song-cover="{{ $song->cover_image ? asset('storage/' . $song->cover_image) : '' }}"
                        >
                            ▶️
                        </button>
                        @if($playlist->user_id === auth()->id())
                        <button class="btn btn-sm btn-danger" onclick="removeSongFromPlaylist({{ $playlist->id }}, {{ $song->id }}, this)">
                            ✖️
                        </button>
                        @endif
                        <span style="color: var(--text-subdued); font-size: 14px;">{{ $song->duration_formatted ?? '-' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 80px 20px; color: var(--text-subdued); background: var(--bg-elevated); border-radius: 8px;">
            <div style="font-size: 64px; margin-bottom: 16px;">🎵</div>
            <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Playlist trống</h2>
            <p>Thêm bài hát vào playlist để bắt đầu nghe!</p>
            <a href="{{ route('home') }}" class="btn btn-success" style="margin-top: 24px;">
                🏠 Khám phá nhạc
            </a>
        </div>
    @endif

    <script>
        function removeSongFromPlaylist(playlistId, songId, button) {
            if (!confirm('Xóa bài hát khỏi playlist?')) return;
            
            fetch(`/playlists/${playlistId}/songs/${songId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.closest('.playlist-song-item').remove();
                }
            });
        }

        document.querySelectorAll('.playlist-song-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.background = 'var(--bg-highlight)';
            });
            item.addEventListener('mouseleave', () => {
                item.style.background = 'transparent';
            });
        });
    </script>
@endsection

