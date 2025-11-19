@extends('layouts.admin')

@section('title', 'Sửa Nghệ sĩ - Admin')
@section('page-title', 'Sửa Nghệ sĩ: ' . $artist->name)

@section('content')
    <div style="max-width: 800px;">
        <form action="{{ route('admin.artists.update', $artist) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Thông tin nghệ sĩ</h3>
                
                <div class="form-group">
                    <label class="form-label">Tên nghệ sĩ *</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $artist->name) }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Bio / Tiểu sử</label>
                    <textarea 
                        name="bio" 
                        class="form-control @error('bio') is-invalid @enderror" 
                        rows="5"
                    >{{ old('bio', $artist->bio) }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Avatar hiện tại</label>
                    @if($artist->avatar)
                        <div style="margin-bottom: 12px;">
                            <img src="{{ asset('storage/' . $artist->avatar) }}" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
                        </div>
                    @endif
                    <label class="form-label">Thay đổi avatar (tùy chọn)</label>
                    <div class="file-upload-area" onclick="document.getElementById('avatar-input').click()">
                        <div class="file-upload-icon">👤</div>
                        <div style="font-weight: 600;">Click để thay đổi ảnh đại diện</div>
                        <div id="avatar-preview" style="margin-top: 16px;"></div>
                    </div>
                    <input 
                        type="file" 
                        id="avatar-input"
                        name="avatar" 
                        accept="image/*"
                        style="display: none;"
                        onchange="previewAvatar(this)"
                    >
                </div>
            </div>

            <div style="display: flex; gap: 16px;">
                <button type="submit" class="btn btn-success">
                    💾 Lưu thay đổi
                </button>
                <a href="{{ route('admin.artists.index') }}" class="btn btn-secondary">
                    ← Quay lại
                </a>
            </div>
        </form>
    </div>

    <script>
        function previewAvatar(input) {
            const preview = document.getElementById('avatar-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection

