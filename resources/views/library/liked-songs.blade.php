@extends('layouts.app')

@section('title', 'Bài hát yêu thích - Thư viện')

@section('content')
    <div style="margin-bottom: 32px;">
        <a href="{{ route('library') }}" class="btn btn-secondary btn-sm" style="margin-bottom: 16px;">← Quay lại</a>
        <div style="display: flex; gap: 24px; align-items: end; margin-bottom: 24px;">
            <div style="width: 200px; height: 200px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 80px;">
                ❤️
            </div>
            <div>
                <div style="font-size: 12px; font-weight: 600; margin-bottom: 8px;">PLAYLIST</div>
                <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 16px;">Bài hát yêu thích</h1>
                <p style="color: var(--text-subdued);">{{ auth()->user()->name }} • {{ $songs->total() }} bài hát</p>
            </div>
        </div>
    </div>

    @if($songs->count() > 0)
        <div style="margin-bottom: 24px;">
            <button class="btn btn-success" style="font-size: 18px; padding: 12px 32px;"
                    data-play-song="{{ $songs->first()->id }}"
                    data-song-title="{{ $songs->first()->title }}"
                    data-song-artist="{{ $songs->first()->artists->pluck('name')->join(', ') }}"
                    data-song-url="{{ asset('storage/' . $songs->first()->file_path) }}"
                    data-song-cover="{{ $songs->first()->cover_image ? asset('storage/' . $songs->first()->cover_image) : '' }}">
                ▶️ Phát tất cả
            </button>
        </div>

        <div style="background: var(--bg-elevated); border-radius: 8px; padding: 16px;">
            @foreach($songs as $index => $song)
                <div style="display: grid; grid-template-columns: 40px 1fr 200px 80px; gap: 16px; padding: 12px; align-items: center; border-radius: 4px; transition: background 0.2s; cursor: pointer;"
                     onmouseover="this.style.background='var(--bg-highlight)'"
                     onmouseout="this.style.background='transparent'">
                    <div style="color: var(--text-subdued);">{{ ($songs->currentPage() - 1) * $songs->perPage() + $index + 1 }}</div>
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
                    <div style="display: flex; gap: 8px; justify-content: space-between; align-items: center;">
                        <div style="display: flex; gap: 8px;">
                            <button class="btn btn-sm btn-success"
                                    data-play-song="{{ $song->id }}"
                                    data-song-title="{{ $song->title }}"
                                    data-song-artist="{{ $song->artists->pluck('name')->join(', ') }}"
                                    data-song-url="{{ asset('storage/' . $song->file_path) }}"
                                    data-song-cover="{{ $song->cover_image ? asset('storage/' . $song->cover_image) : '' }}">
                                ▶️
                            </button>
                            <button onclick="toggleLike('song', {{ $song->id }}, this)" class="btn-icon" style="color: #1ed760; font-size: 18px;" title="Bỏ thích">❤️</button>
                            <button onclick="addToPlaylist({{ $song->id }})" class="btn-icon" title="Thêm vào playlist">➕</button>
                        </div>
                        <span style="color: var(--text-subdued); font-size: 14px;">{{ $song->duration_formatted ?? '-' }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        @if($songs->hasPages())
        <div style="margin-top: 32px; display: flex; justify-content: center;">
            {{ $songs->links() }}
        </div>
        @endif
    @else
        <div style="text-align: center; padding: 80px 20px; color: var(--text-subdued);">
            <div style="font-size: 64px; margin-bottom: 16px;">❤️</div>
            <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Chưa có bài hát yêu thích</h2>
            <p>Bắt đầu khám phá và thêm bài hát vào yêu thích!</p>
            <a href="{{ route('home') }}" class="btn btn-success" style="margin-top: 24px;">
                🏠 Khám phá nhạc
            </a>
        </div>
    @endif
@endsection

