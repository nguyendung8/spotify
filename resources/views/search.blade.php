@extends('layouts.app')

@section('title', 'Tìm kiếm - Spotify')

@section('content')
    <style>
        .search-hero {
            padding: 24px 0 32px;
        }
        
        .search-input-large {
            position: relative;
            max-width: 600px;
        }
        
        .search-input-large input {
            width: 100%;
            padding: 14px 48px 14px 48px;
            border-radius: 500px;
            border: none;
            background: var(--bg-base);
            color: var(--text-base);
            font-size: 16px;
            outline: none;
            transition: all 0.2s;
        }
        
        .search-input-large input:focus {
            background: var(--bg-highlight);
        }
        
        .search-input-large .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }
        
        .search-input-large .clear-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-subdued);
            cursor: pointer;
            font-size: 20px;
            padding: 4px 8px;
        }
        
        .search-input-large .clear-btn:hover {
            color: var(--text-base);
        }
        
        .search-results-header {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 16px;
            margin-top: 32px;
        }
        
        .top-result {
            background: var(--bg-highlight);
            padding: 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            height: 100%;
        }
        
        .top-result:hover {
            background: #282828;
        }
        
        .top-result-image {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #1ed760, #1db954);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }
        
        .top-result-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        
        .top-result-type {
            display: inline-block;
            padding: 4px 12px;
            background: var(--bg-base);
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .song-list-item {
            display: grid;
            grid-template-columns: 40px 1fr auto;
            gap: 16px;
            padding: 8px 12px;
            border-radius: 4px;
            align-items: center;
            transition: background 0.2s;
            cursor: pointer;
        }
        
        .song-list-item:hover {
            background: var(--bg-highlight);
        }
        
        .song-list-number {
            color: var(--text-subdued);
            font-size: 14px;
        }
        
        .song-list-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .song-list-cover {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            background: var(--bg-highlight);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .song-list-details {
            min-width: 0;
        }
        
        .song-list-title {
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .song-list-artist {
            font-size: 14px;
            color: var(--text-subdued);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-subdued);
        }
        
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }
    </style>

    <div class="search-hero">
        <form action="{{ route('search') }}" method="GET">
            <div class="search-input-large">
                <span class="search-icon">🔍</span>
                <input 
                    type="text" 
                    name="q" 
                    placeholder="Bạn muốn tìm gì?" 
                    value="{{ $query }}"
                    autofocus
                >
                @if($query)
                    <button type="button" class="clear-btn" onclick="window.location.href='{{ route('search') }}'">✖️</button>
                @endif
            </div>
        </form>
    </div>

    @if(empty($query))
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Tìm kiếm nhạc</h2>
            <p>Tìm bài hát, album, nghệ sĩ và playlist yêu thích của bạn</p>
        </div>
    @else
        @if($songs->count() > 0 || $albums->count() > 0 || $artists->count() > 0 || $playlists->count() > 0)
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px; margin-bottom: 32px;">
                @if($songs->count() > 0)
                    <div>
                        <h3 class="search-results-header">Kết quả hàng đầu</h3>
                        <div class="top-result">
                            @php $topSong = $songs->first(); @endphp
                            @if($topSong->cover_image)
                                <img src="{{ asset('storage/' . $topSong->cover_image) }}" class="top-result-image" style="object-fit: cover;">
                            @else
                                <div class="top-result-image">🎵</div>
                            @endif
                            <div class="top-result-title">{{ $topSong->title }}</div>
                            <div style="color: var(--text-subdued); margin-bottom: 16px;">
                                {{ $topSong->artists->pluck('name')->join(', ') }}
                            </div>
                            <span class="top-result-type">Bài hát</span>
                            <div style="display: flex; gap: 12px; margin-top: 16px; align-items: center;">
                                <button 
                                    class="btn btn-success"
                                    data-play-song="{{ $topSong->id }}"
                                    data-song-title="{{ $topSong->title }}"
                                    data-song-artist="{{ $topSong->artists->pluck('name')->join(', ') }}"
                                    data-song-url="{{ asset('storage/' . $topSong->file_path) }}"
                                    data-song-cover="{{ $topSong->cover_image ? asset('storage/' . $topSong->cover_image) : '' }}"
                                >
                                    ▶️ Phát
                                </button>
                                @auth
                                <button onclick="toggleLike('song', {{ $topSong->id }}, this)" class="btn-icon like-btn" data-song-id="{{ $topSong->id }}" data-item-type="song" style="font-size: 24px;" title="Yêu thích">🤍</button>
                                <button onclick="addToPlaylist({{ $topSong->id }})" class="btn-icon" style="font-size: 24px;" title="Thêm vào playlist">➕</button>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    @if($songs->count() > 0)
                        <h3 class="search-results-header">Bài hát</h3>
                        @foreach($songs->take(5) as $index => $song)
                            <div class="song-list-item">
                                <div class="song-list-number">{{ $index + 1 }}</div>
                                <div class="song-list-info">
                                    @if($song->cover_image)
                                        <img src="{{ asset('storage/' . $song->cover_image) }}" class="song-list-cover">
                                    @else
                                        <div class="song-list-cover">🎵</div>
                                    @endif
                                    <div class="song-list-details">
                                        <div class="song-list-title">{{ $song->title }}</div>
                                        <div class="song-list-artist">{{ $song->artists->pluck('name')->join(', ') }}</div>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center;">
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
                                    @auth
                                    <button onclick="toggleLike('song', {{ $song->id }}, this)" class="btn-icon like-btn" data-song-id="{{ $song->id }}" data-item-type="song" title="Yêu thích">🤍</button>
                                    <button onclick="addToPlaylist({{ $song->id }})" class="btn-icon" title="Thêm vào playlist">➕</button>
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            @if($artists->count() > 0)
                <section class="section">
                    <div class="section-header">
                        <h2 class="section-title">Nghệ sĩ</h2>
                    </div>
                    <div class="cards-grid">
                        @foreach($artists as $artist)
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

            @if($albums->count() > 0)
                <section class="section">
                    <div class="section-header">
                        <h2 class="section-title">Album</h2>
                    </div>
                    <div class="cards-grid">
                        @foreach($albums as $album)
                            <div class="card">
                                <div class="card-image">
                                    @if($album->cover_image)
                                        <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}">
                                    @else
                                        💿
                                    @endif
                                </div>
                                <div class="card-title">{{ $album->title }}</div>
                                <div class="card-subtitle">{{ $album->artist->name ?? 'Unknown' }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($playlists->count() > 0)
                <section class="section">
                    <div class="section-header">
                        <h2 class="section-title">Playlist</h2>
                    </div>
                    <div class="cards-grid">
                        @foreach($playlists as $playlist)
                            <div class="card">
                                <div class="card-image">📚</div>
                                <div class="card-title">{{ $playlist->title }}</div>
                                <div class="card-subtitle">Bởi {{ $playlist->user->name }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-state-icon">😕</div>
                <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Không tìm thấy kết quả</h2>
                <p>Không tìm thấy kết quả nào cho "{{ $query }}"</p>
                <p style="margin-top: 8px;">Vui lòng thử từ khóa khác</p>
            </div>
        @endif
    @endif
@endsection

