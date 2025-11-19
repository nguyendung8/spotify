@extends('layouts.admin')

@section('title', 'Quản lý Người dùng - Admin')
@section('page-title', 'Quản lý Người dùng')

@section('content')
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Người dùng</h2>
        <p style="color: var(--text-subdued);">Quản lý tất cả người dùng trong hệ thống</p>
    </div>

    <div class="form-section" style="padding: 20px 24px; margin-bottom: 24px;">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="form-row">
                <div class="form-group" style="margin: 0;">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Tìm kiếm theo tên hoặc email..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="form-group" style="margin: 0;">
                    <select name="role" class="form-control">
                        <option value="">-- Tất cả vai trò --</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <select name="is_active" class="form-control">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Đang hoạt động</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Đã khóa</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-primary">🔍 Tìm</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">✖️</a>
                </div>
            </div>
        </form>
    </div>

    <div class="data-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Playlists</th>
                    <th>Lượt nghe</th>
                    <th>Ngày tạo</th>
                    <th style="width: 220px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td style="font-weight: 600;">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'admin' ? 'badge-warning' : 'badge-info' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">Hoạt động</span>
                        @else
                            <span class="badge badge-danger">Đã khóa</span>
                        @endif
                    </td>
                    <td>{{ $user->playlists_count }}</td>
                    <td>{{ $user->listening_history_count }}</td>
                    <td style="font-size: 12px; color: var(--text-subdued);">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-secondary">
                                ✏️ Sửa
                            </a>
                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">
                                    {{ $user->is_active ? '🔒 Khóa' : '🔓 Mở' }}
                                </button>
                            </form>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    🗑️
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 48px; color: var(--text-subdued);">
                        <div style="font-size: 48px; margin-bottom: 16px;">👥</div>
                        <div>Không tìm thấy người dùng</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="margin-top: 24px;">
        {{ $users->links() }}
    </div>
    @endif
@endsection

