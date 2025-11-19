@extends('layouts.admin')

@section('title', 'Quản lý Nghệ sĩ - Admin')
@section('page-title', 'Quản lý Nghệ sĩ')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Nghệ sĩ</h2>
            <p style="color: var(--text-subdued);">Quản lý tất cả nghệ sĩ trong hệ thống</p>
        </div>
        <a href="{{ route('admin.artists.create') }}" class="btn btn-success">
            ➕ Thêm nghệ sĩ mới
        </a>
    </div>

    <div class="form-section" style="padding: 20px 24px; margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.artists.index') }}">
            <div style="display: flex; gap: 12px;">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Tìm kiếm theo tên nghệ sĩ..."
                    value="{{ request('search') }}"
                    style="flex: 1;"
                >
                <button type="submit" class="btn btn-primary">🔍 Tìm kiếm</button>
                <a href="{{ route('admin.artists.index') }}" class="btn btn-secondary">✖️ Xóa lọc</a>
            </div>
        </form>
    </div>

    <div class="data-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 80px;">Avatar</th>
                    <th>Tên nghệ sĩ</th>
                    <th>Số bài hát</th>
                    <th>Số album</th>
                    <th>Followers</th>
                    <th>Ngày tạo</th>
                    <th style="width: 180px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artists as $artist)
                <tr>
                    <td>{{ $artist->id }}</td>
                    <td>
                        @if($artist->avatar)
                            <img src="{{ asset('storage/' . $artist->avatar) }}" 
                                 style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover;"
                                 alt="{{ $artist->name }}">
                        @else
                            <div style="width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, #1ed760, #1db954); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                👤
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $artist->name }}</div>
                        @if($artist->bio)
                            <div style="font-size: 12px; color: var(--text-subdued); max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $artist->bio }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-success">{{ $artist->songs_count }} bài</span>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $artist->albums_count }} album</span>
                    </td>
                    <td>
                        <span class="badge badge-warning">{{ $artist->followers_count }} người</span>
                    </td>
                    <td style="font-size: 12px; color: var(--text-subdued);">
                        {{ $artist->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.artists.edit', $artist) }}" class="btn btn-sm btn-secondary">
                                ✏️ Sửa
                            </a>
                            <form action="{{ route('admin.artists.destroy', $artist) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa nghệ sĩ này? (Chỉ xóa được nếu chưa có bài hát)')">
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
                        <div style="font-size: 48px; margin-bottom: 16px;">🎤</div>
                        <div>Chưa có nghệ sĩ nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($artists->hasPages())
    <div style="margin-top: 24px;">
        {{ $artists->links() }}
    </div>
    @endif
@endsection

