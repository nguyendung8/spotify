@extends('layouts.admin')

@section('title', 'Quản lý Thể loại - Admin')
@section('page-title', 'Quản lý Thể loại')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Thể loại</h2>
            <p style="color: var(--text-subdued);">Quản lý tất cả thể loại nhạc</p>
        </div>
        <button onclick="openAddModal()" class="btn btn-success">
            ➕ Thêm thể loại mới
        </button>
    </div>

    <div class="data-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Tên thể loại</th>
                    <th>Số bài hát</th>
                    <th>Ngày tạo</th>
                    <th style="width: 180px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($genres as $genre)
                <tr>
                    <td>{{ $genre->id }}</td>
                    <td style="font-weight: 600;">{{ $genre->name }}</td>
                    <td>
                        <span class="badge badge-success">{{ $genre->songs_count }} bài</span>
                    </td>
                    <td style="font-size: 12px; color: var(--text-subdued);">
                        {{ $genre->created_at ? $genre->created_at->format('d/m/Y') : '-' }}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button onclick="openEditModal({{ $genre->id }}, '{{ $genre->name }}')" class="btn btn-sm btn-secondary">
                                ✏️ Sửa
                            </button>
                            <form action="{{ route('admin.genres.destroy', $genre) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa thể loại này? (Chỉ xóa được nếu chưa có bài hát)')">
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
                    <td colspan="5" style="text-align: center; padding: 48px; color: var(--text-subdued);">
                        <div style="font-size: 48px; margin-bottom: 16px;">🏷️</div>
                        <div>Chưa có thể loại nào</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($genres->hasPages())
    <div style="margin-top: 24px;">
        {{ $genres->links() }}
    </div>
    @endif

    <div id="addModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-elevated); border-radius: 16px; padding: 32px; width: 500px; max-width: 90%;">
            <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 24px;">Thêm thể loại mới</h3>
            <form action="{{ route('admin.genres.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Tên thể loại</label>
                    <input type="text" name="name" class="form-control" required autofocus>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-success" style="flex: 1;">✅ Thêm</button>
                    <button type="button" onclick="closeAddModal()" class="btn btn-secondary" style="flex: 1;">Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: var(--bg-elevated); border-radius: 16px; padding: 32px; width: 500px; max-width: 90%;">
            <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 24px;">Sửa thể loại</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label">Tên thể loại</label>
                    <input type="text" id="editName" name="name" class="form-control" required>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-success" style="flex: 1;">💾 Lưu</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary" style="flex: 1;">Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }
        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        function openEditModal(id, name) {
            document.getElementById('editForm').action = `/admin/genres/${id}`;
            document.getElementById('editName').value = name;
            document.getElementById('editModal').style.display = 'flex';
        }
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
@endsection

