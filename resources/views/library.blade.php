@extends('layouts.app')

@section('title', 'Thư viện - Spotify')

@section('content')
    <div style="margin-bottom: 32px;">
        <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 16px;">Thư viện</h1>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('library.playlists') }}" class="btn btn-secondary btn-sm">📚 Playlists</a>
            <a href="{{ route('library.liked-songs') }}" class="btn btn-secondary btn-sm">❤️ Bài hát yêu thích</a>
            <a href="{{ route('library.followed-artists') }}" class="btn btn-secondary btn-sm">👤 Nghệ sĩ theo dõi</a>
        </div>
    </div>

    @if($playlists->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Playlist của bạn</h2>
            <a href="{{ route('library.playlists') }}" class="section-link">Xem tất cả</a>
        </div>
        <div class="cards-grid">
            @foreach($playlists->take(6) as $playlist)
                <a href="{{ route('user.playlists.show', $playlist) }}" class="card" style="text-decoration: none; color: inherit;">
                    <div class="card-image">📚</div>
                    <div class="card-title">{{ $playlist->title }}</div>
                    <div class="card-subtitle">{{ $playlist->songs_count }} bài hát</div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    @if($likedSongs->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Bài hát yêu thích</h2>
            <a href="{{ route('library.liked-songs') }}" class="section-link">Xem tất cả</a>
        </div>
        <div class="cards-grid">
            @foreach($likedSongs->take(6) as $song)
                <div class="card">
                    <div class="card-image">
                        @if($song->cover_image)
                            <img src="{{ asset('storage/' . $song->cover_image) }}" alt="{{ $song->title }}">
                        @else
                            🎵
                        @endif
                        <button 
                            class="card-play-btn"
                            data-play-song="{{ $song->id }}"
                            data-song-title="{{ $song->title }}"
                            data-song-artist="{{ $song->artists->pluck('name')->join(', ') }}"
                            data-song-url="{{ asset('storage/' . $song->file_path) }}"
                            data-song-cover="{{ $song->cover_image ? asset('storage/' . $song->cover_image) : '' }}"
                        >
                            ▶️
                        </button>
                    </div>
                    <div class="card-title">{{ $song->title }}</div>
                    <div class="card-subtitle">{{ $song->artists->pluck('name')->join(', ') }}</div>
                    @auth
                    <div class="card-actions">
                        <button onclick="toggleLike('song', {{ $song->id }}, this)" class="btn-icon" style="color: #1ed760;" title="Bỏ thích">❤️</button>
                        <button onclick="addToPlaylist({{ $song->id }})" class="btn-icon" title="Thêm vào playlist">➕</button>
                    </div>
                    @endauth
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($followedArtists->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Nghệ sĩ theo dõi</h2>
            <a href="{{ route('library.followed-artists') }}" class="section-link">Xem tất cả</a>
        </div>
        <div class="cards-grid">
            @foreach($followedArtists->take(6) as $artist)
                <div class="card">
                    <div class="card-image" style="border-radius: 50%;">
                        @if($artist->avatar)
                            <img src="{{ asset('storage/' . $artist->avatar) }}" alt="{{ $artist->name }}" style="border-radius: 50%;">
                        @else
                            👤
                        @endif
                    </div>
                    <div class="card-title">{{ $artist->name }}</div>
                    <div class="card-subtitle">{{ $artist->songs_count }} bài hát</div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($recentlyPlayed->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Nghe gần đây</h2>
        </div>
        <div class="cards-grid">
            @foreach($recentlyPlayed->take(12) as $song)
                <div class="card">
                    <div class="card-image">
                        @if($song->cover_image)
                            <img src="{{ asset('storage/' . $song->cover_image) }}" alt="{{ $song->title }}">
                        @else
                            🎵
                        @endif
                        <button 
                            class="card-play-btn"
                            data-play-song="{{ $song->id }}"
                            data-song-title="{{ $song->title }}"
                            data-song-artist="{{ $song->artists->pluck('name')->join(', ') }}"
                            data-song-url="{{ asset('storage/' . $song->file_path) }}"
                            data-song-cover="{{ $song->cover_image ? asset('storage/' . $song->cover_image) : '' }}"
                        >
                            ▶️
                        </button>
                    </div>
                    <div class="card-title">{{ $song->title }}</div>
                    <div class="card-subtitle">{{ $song->artists->pluck('name')->join(', ') }}</div>
                    @auth
                    <div class="card-actions">
                        <button onclick="toggleLike('song', {{ $song->id }}, this)" class="btn-icon like-btn" data-song-id="{{ $song->id }}" data-item-type="song" title="Yêu thích">🤍</button>
                        <button onclick="addToPlaylist({{ $song->id }})" class="btn-icon" title="Thêm vào playlist">➕</button>
                    </div>
                    @endauth
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($playlists->count() === 0 && $likedSongs->count() === 0 && $followedArtists->count() === 0 && $recentlyPlayed->count() === 0)
    <div style="text-align: center; padding: 100px 20px; color: var(--text-subdued);">
        <div style="font-size: 64px; margin-bottom: 16px;">📚</div>
        <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Thư viện trống</h2>
        <p>Bắt đầu khám phá nhạc và tạo playlist của riêng bạn!</p>
        <a href="{{ route('home') }}" class="btn btn-success" style="margin-top: 24px;">
            🏠 Về trang chủ
        </a>
    </div>
    @endif
@endsection

