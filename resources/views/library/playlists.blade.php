@extends('layouts.app')

@section('title', 'Playlists - Thư viện')

@section('content')
    <div style="margin-bottom: 32px;">
        <a href="{{ route('library') }}" class="btn btn-secondary btn-sm" style="margin-bottom: 16px;">← Quay lại</a>
        <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 8px;">Playlist của bạn</h1>
        <p style="color: var(--text-subdued);">{{ $playlists->total() }} playlist</p>
    </div>

    @if($playlists->count() > 0)
        <div class="cards-grid">
            @foreach($playlists as $playlist)
                <a href="{{ route('user.playlists.show', $playlist) }}" class="card" style="text-decoration: none; color: inherit;">
                    <div class="card-image">📚</div>
                    <div class="card-title">{{ $playlist->title }}</div>
                    <div class="card-subtitle">
                        {{ $playlist->songs_count }} bài hát • 
                        @if($playlist->is_public)
                            Công khai
                        @else
                            Riêng tư
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if($playlists->hasPages())
        <div style="margin-top: 32px; display: flex; justify-content: center;">
            {{ $playlists->links() }}
        </div>
        @endif
    @else
        <div style="text-align: center; padding: 80px 20px; color: var(--text-subdued);">
            <div style="font-size: 64px; margin-bottom: 16px;">📚</div>
            <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Chưa có playlist nào</h2>
            <p>Tạo playlist đầu tiên của bạn!</p>
            <a href="{{ route('user.playlists.create') }}" class="btn btn-success" style="margin-top: 24px;">
                ➕ Tạo playlist
            </a>
        </div>
    @endif
@endsection

