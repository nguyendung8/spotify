@extends('layouts.admin')

@section('title', 'Quản lý Bài hát - Admin')
@section('page-title', 'Quản lý Bài hát')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Bài hát</h2>
            <p style="color: var(--text-subdued);">Quản lý tất cả bài hát trong hệ thống</p>
        </div>
        <a href="{{ route('admin.songs.create') }}" class="btn btn-success">
            ➕ Thêm bài hát mới
        </a>
    </div>

    <div class="form-section" style="padding: 20px 24px; margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.songs.index') }}">
            <div class="form-row">
                <div class="form-group" style="margin: 0;">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Tìm kiếm theo tên bài hát..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group" style="margin: 0;">
                    <select name="artist_id" class="form-control">
                        <option value="">-- Tất cả nghệ sĩ --</option>
                        @foreach($artists as $artist)
                            <option value="{{ $artist->id }}" {{ request('artist_id') == $artist->id ? 'selected' : '' }}>
                                {{ $artist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <select name="album_id" class="form-control">
                        <option value="">-- Tất cả album --</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}" {{ request('album_id') == $album->id ? 'selected' : '' }}>
                                {{ $album->title }} ({{ $album->artist->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-primary">🔍 Tìm kiếm</button>
                    <a href="{{ route('admin.songs.index') }}" class="btn btn-secondary">✖️ Xóa lọc</a>
                </div>
            </div>
        </form>
    </div>

    <div class="data-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 60px;">Cover</th>
                    <th>Tên bài hát</th>
                    <th>Nghệ sĩ</th>
                    <th>Album</th>
                    <th>Thời lượng</th>
                    <th>Premium</th>
                    <th style="width: 200px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($songs as $song)
                <tr>
                    <td>{{ $song->id }}</td>
                    <td>
                        @if($song->cover_image)
                            <img src="{{ asset('storage/' . $song->cover_image) }}" 
                                 style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;"
                                 alt="{{ $song->title }}">
                        @else
                            <div style="width: 40px; height: 40px; border-radius: 4px; background: var(--bg-highlight); display: flex; align-items: center; justify-content: center;">
                                🎵
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $song->title }}</div>
                        <div style="font-size: 12px; color: var(--text-subdued);">
                            {{ $song->genres->pluck('name')->join(', ') ?: 'Không có thể loại' }}
                        </div>
                    </td>
                    <td>{{ $song->artists->pluck('name')->join(', ') }}</td>
                    <td>{{ $song->album->title ?? '-' }}</td>
                    <td>{{ $song->duration_formatted ?? '-' }}</td>
                    <td>
                        @if($song->is_premium)
                            <span class="badge badge-warning">Premium</span>
                        @else
                            <span class="badge badge-success">Free</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button 
                                class="btn btn-sm btn-primary"
                                data-play-song="{{ $song->id }}"
                                data-song-title="{{ $song->title }}"
                                data-song-artist="{{ $song->artists->pluck('name')->join(', ') }}"
                                data-song-url="{{ asset('storage/' . $song->file_path) }}"
                                data-song-cover="{{ $song->cover_image ? asset('storage/' . $song->cover_image) : '' }}"
                            >
                                ▶️
                            </button>
                            <a href="{{ route('admin.songs.edit', $song) }}" class="btn btn-sm btn-secondary">
                                ✏️ Sửa
                            </a>
                            <form action="{{ route('admin.songs.destroy', $song) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa bài hát này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 48px; color: var(--text-subdued);">
                        <div style="font-size: 48px; margin-bottom: 16px;">🎵</div>
                        <div>Chưa có bài hát nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($songs->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center;">
        {{ $songs->links() }}
    </div>
    @endif
@endsection

