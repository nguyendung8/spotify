@extends('layouts.app')

@section('title', 'Gợi ý cho bạn')

@section('content')
    <div style="margin-bottom: 32px;">
        <div style="display: flex; gap: 24px; align-items: end; margin-bottom: 24px;">
            <div style="width: 200px; height: 200px; background: linear-gradient(135deg, #8b5cf6, #ec4899); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 80px; box-shadow: 0 8px 24px rgba(0,0,0,0.3);">
                ✨
            </div>
            <div>
                <div style="font-size: 12px; font-weight: 600; margin-bottom: 8px;">DỰ ĐOÁN TỪ AI</div>
                <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 16px;">Gợi ý cho bạn</h1>
                <p style="color: var(--text-subdued);">Dựa trên lịch sử nghe nhạc của bạn</p>
            </div>
        </div>
    </div>

    @if($topGenres->count() > 0 || $topArtists->count() > 0)
    <div style="background: var(--bg-elevated); border-radius: 8px; padding: 24px; margin-bottom: 32px;">
        <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 16px;">🎯 Sở thích của bạn</h3>
        <div style="display: flex; gap: 32px; flex-wrap: wrap;">
            @if($topGenres->count() > 0)
            <div style="flex: 1; min-width: 200px;">
                <div style="font-size: 14px; color: var(--text-subdued); margin-bottom: 8px;">Thể loại yêu thích</div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @foreach($topGenres as $genre)
                        <span style="background: var(--bg-highlight); padding: 6px 12px; border-radius: 16px; font-size: 14px;">
                            {{ $genre->name }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif

            @if($topArtists->count() > 0)
            <div style="flex: 1; min-width: 200px;">
                <div style="font-size: 14px; color: var(--text-subdued); margin-bottom: 8px;">Nghệ sĩ yêu thích</div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @foreach($topArtists as $artist)
                        <span style="background: var(--bg-highlight); padding: 6px 12px; border-radius: 16px; font-size: 14px;">
                            {{ $artist->name }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    @if($recommendations->count() > 0)
        <div style="margin-bottom: 24px;">
            <button
                class="btn btn-success"
                style="font-size: 18px; padding: 14px 32px;"
                data-play-song="{{ $recommendations->first()->id }}"
                data-song-title="{{ $recommendations->first()->title }}"
                data-song-artist="{{ $recommendations->first()->artists->pluck('name')->join(', ') }}"
                data-song-url="{{ asset('storage/' . $recommendations->first()->file_path) }}"
                data-song-cover="{{ $recommendations->first()->cover_image ? asset('storage/' . $recommendations->first()->cover_image) : '' }}"
            >
                ▶️ Phát tất cả
            </button>
            <a href="{{ route('user.history') }}" class="btn btn-secondary" style="font-size: 18px; padding: 14px 32px; margin-left: 12px;">
                🕐 Lịch sử nghe
            </a>
        </div>

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Bài hát đề xuất</h2>
            </div>
            <div class="cards-grid">
                @foreach($recommendations as $song)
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
    @else
        <div style="text-align: center; padding: 80px 20px; color: var(--text-subdued); background: var(--bg-elevated); border-radius: 8px;">
            <div style="font-size: 64px; margin-bottom: 16px;">✨</div>
            <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Chưa có đủ dữ liệu</h2>
            <p>Nghe nhiều bài hát hơn để nhận được gợi ý tốt nhất!</p>
            <a href="{{ route('home') }}" class="btn btn-success" style="margin-top: 24px;">
                🏠 Khám phá nhạc
            </a>
        </div>
    @endif
@endsection

