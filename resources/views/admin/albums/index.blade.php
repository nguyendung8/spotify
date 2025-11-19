@extends('layouts.admin')

@section('title', 'Quản lý Album - Admin')
@section('page-title', 'Quản lý Album')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Album</h2>
            <p style="color: var(--text-subdued);">Quản lý tất cả album trong hệ thống</p>
        </div>
        <a href="{{ route('admin.albums.create') }}" class="btn btn-success">
            ➕ Thêm album mới
        </a>
    </div>

    <div class="form-section" style="padding: 20px 24px; margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.albums.index') }}">
            <div style="display: flex; gap: 12px;">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Tìm kiếm theo tên album..."
                    value="{{ request('search') }}"
                    style="flex: 1;"
                >
                <button type="submit" class="btn btn-primary">🔍 Tìm kiếm</button>
                <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary">✖️ Xóa lọc</a>
            </div>
        </form>
    </div>

    <div class="data-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 80px;">Cover</th>
                    <th>Tên album</th>
                    <th>Nghệ sĩ</th>
                    <th>Số bài hát</th>
                    <th>Ngày phát hành</th>
                    <th>Ngày tạo</th>
                    <th style="width: 180px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($albums as $album)
                <tr>
                    <td>{{ $album->id }}</td>
                    <td>
                        @if($album->cover_image)
                            <img src="{{ asset('storage/' . $album->cover_image) }}"
                                 style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover;"
                                 alt="{{ $album->title }}">
                        @else
                            <div style="width: 60px; height: 60px; border-radius: 8px; background: linear-gradient(135deg, #1ed760, #1db954); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                💿
                            </div>
                        @endif
                    </td>
                    <td style="font-weight: 600;">{{ $album->title }}</td>
                    <td>{{ $album->artist->name ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-success">{{ $album->songs_count }} bài</span>
                    </td>
                    <td style="font-size: 12px; color: var(--text-subdued);">
                        {{ $album->release_date ? $album->release_date->format('d/m/Y') : '-' }}
                    </td>
                    <td style="font-size: 12px; color: var(--text-subdued);">
                        {{ $album->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-sm btn-secondary">
                                ✏️ Sửa
                            </a>
                            <form action="{{ route('admin.albums.destroy', $album) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa album này? (Chỉ xóa được nếu chưa có bài hát)')">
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
                        <div style="font-size: 48px; margin-bottom: 16px;">💿</div>
                        <div>Chưa có album nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($albums->hasPages())
    <div style="margin-top: 24px;">
        {{ $albums->links() }}
    </div>
    @endif
@endsection

