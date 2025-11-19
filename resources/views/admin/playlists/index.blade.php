@extends('layouts.admin')

@section('title', 'Quản lý Playlist - Admin')
@section('page-title', 'Quản lý Playlist')

@section('content')
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Playlist</h2>
        <p style="color: var(--text-subdued);">Quản lý tất cả playlist trong hệ thống</p>
    </div>

    <div class="form-section" style="padding: 20px 24px; margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.playlists.index') }}">
            <div style="display: flex; gap: 12px;">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Tìm kiếm theo tên playlist..."
                    value="{{ request('search') }}"
                    style="flex: 1;"
                >
                <select name="is_public" class="form-control" style="width: 200px;">
                    <option value="">-- Tất cả --</option>
                    <option value="1" {{ request('is_public') == '1' ? 'selected' : '' }}>Công khai</option>
                    <option value="0" {{ request('is_public') == '0' ? 'selected' : '' }}>Riêng tư</option>
                </select>
                <button type="submit" class="btn btn-primary">🔍 Tìm</button>
                <a href="{{ route('admin.playlists.index') }}" class="btn btn-secondary">✖️</a>
            </div>
        </form>
    </div>

    <div class="data-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Tên playlist</th>
                    <th>Người tạo</th>
                    <th>Số bài hát</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th style="width: 180px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($playlists as $playlist)
                <tr>
                    <td>{{ $playlist->id }}</td>
                    <td style="font-weight: 600;">{{ $playlist->title }}</td>
                    <td>{{ $playlist->user->name ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-success">{{ $playlist->songs_count }} bài</span>
                    </td>
                    <td>
                        @if($playlist->is_public)
                            <span class="badge badge-success">Công khai</span>
                        @else
                            <span class="badge badge-info">Riêng tư</span>
                        @endif
                    </td>
                    <td style="font-size: 12px; color: var(--text-subdued);">
                        {{ $playlist->created_at ? $playlist->created_at->format('d/m/Y') : '-' }}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.playlists.show', $playlist) }}" class="btn btn-sm btn-primary">
                                👁️ Xem
                            </a>
                            <form action="{{ route('admin.playlists.destroy', $playlist) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa playlist này?')">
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
                    <td colspan="7" style="text-align: center; padding: 48px; color: var(--text-subdued);">
                        <div style="font-size: 48px; margin-bottom: 16px;">📚</div>
                        <div>Không tìm thấy playlist</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($playlists->hasPages())
    <div style="margin-top: 24px;">
        {{ $playlists->links() }}
    </div>
    @endif
@endsection

