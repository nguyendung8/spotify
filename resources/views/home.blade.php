@extends('layouts.app')

@section('title', 'Trang chủ - Spotify')

@section('content')
    @if($recentSongs->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Mới phát hành</h2>
            <a href="#" class="section-link">Xem tất cả</a>
        </div>

        <div class="cards-grid">
            @foreach($recentSongs as $song)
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
                <div class="card-subtitle">
                    {{ $song->artists->pluck('name')->join(', ') ?: 'Unknown Artist' }}
                </div>
                @auth
                <div class="card-actions">
                    <button onclick="toggleLike('song', {{ $song->id }}, this)" class="btn-icon" title="Yêu thích">🤍</button>
                    <button onclick="addToPlaylist({{ $song->id }})" class="btn-icon" title="Thêm vào playlist">➕</button>
                </div>
                @endauth
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($popularSongs->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Phổ biến nhất</h2>
            <a href="#" class="section-link">Xem tất cả</a>
        </div>

        <div class="cards-grid">
            @foreach($popularSongs as $song)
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
                <div class="card-subtitle">
                    {{ $song->artists->pluck('name')->join(', ') ?: 'Unknown Artist' }}
                </div>
                @auth
                <div class="card-actions">
                    <button onclick="toggleLike('song', {{ $song->id }}, this)" class="btn-icon" title="Yêu thích">🤍</button>
                    <button onclick="addToPlaylist({{ $song->id }})" class="btn-icon" title="Thêm vào playlist">➕</button>
                </div>
                @endauth
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($featuredArtists->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Nghệ sĩ nổi bật</h2>
            <a href="#" class="section-link">Xem tất cả</a>
        </div>

        <div class="cards-grid">
            @foreach($featuredArtists as $artist)
            <div class="card">
                <div class="card-image" style="border-radius: 50%;">
                    @if($artist->avatar)
                        <img src="{{ asset('storage/' . $artist->avatar) }}" alt="{{ $artist->name }}" style="border-radius: 50%;">
                    @else
                        👤
                    @endif
                </div>
                <div class="card-title">{{ $artist->name }}</div>
                <div class="card-subtitle">Nghệ sĩ</div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($newAlbums->count() > 0)
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Album mới</h2>
            <a href="#" class="section-link">Xem tất cả</a>
        </div>

        <div class="cards-grid">
            @foreach($newAlbums as $album)
            <div class="card">
                <div class="card-image">
                    @if($album->cover_image)
                        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}">
                    @else
                        💿
                    @endif
                </div>
                <div class="card-title">{{ $album->title }}</div>
                <div class="card-subtitle">{{ $album->artist->name ?? 'Unknown Artist' }}</div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @if($recentSongs->count() === 0 && $popularSongs->count() === 0)
    <div style="text-align: center; padding: 100px 20px;">
        <h2 style="font-size: 48px; margin-bottom: 24px;">🎵</h2>
        <h3 style="font-size: 32px; margin-bottom: 16px;">Chưa có bài hát nào</h3>
        <p style="color: var(--text-subdued);">Hệ thống chưa có bài hát nào. Admin hãy thêm bài hát mới!</p>
    </div>
    @endif
@endsection

