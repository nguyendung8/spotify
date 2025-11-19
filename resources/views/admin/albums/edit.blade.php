@extends('layouts.admin')

@section('title', 'Sửa Album - Admin')
@section('page-title', 'Sửa Album: ' . $album->title)

@section('content')
    <div style="max-width: 800px;">
        <form action="{{ route('admin.albums.update', $album) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Thông tin album</h3>
                
                <div class="form-group">
                    <label class="form-label">Tên album *</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control @error('title') is-invalid @enderror" 
                        value="{{ old('title', $album->title) }}"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nghệ sĩ *</label>
                        <select name="artist_id" class="form-control" required>
                            <option value="">-- Chọn nghệ sĩ --</option>
                            @foreach($artists as $artist)
                                <option value="{{ $artist->id }}" {{ old('artist_id', $album->artist_id) == $artist->id ? 'selected' : '' }}>
                                    {{ $artist->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ngày phát hành</label>
                        <input 
                            type="date" 
                            name="release_date" 
                            class="form-control" 
                            value="{{ old('release_date', $album->release_date ? $album->release_date->format('Y-m-d') : '') }}"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Cover image hiện tại</label>
                    @if($album->cover_image)
                        <div style="margin-bottom: 12px;">
                            <img src="{{ asset('storage/' . $album->cover_image) }}" style="max-width: 200px; border-radius: 8px;">
                        </div>
                    @endif
                    <label class="form-label">Thay đổi cover (tùy chọn)</label>
                    <div class="file-upload-area" onclick="document.getElementById('cover-input').click()">
                        <div class="file-upload-icon">🖼️</div>
                        <div style="font-weight: 600;">Click để thay đổi ảnh bìa</div>
                        <div id="cover-preview" style="margin-top: 16px;"></div>
                    </div>
                    <input 
                        type="file" 
                        id="cover-input"
                        name="cover_image" 
                        accept="image/*"
                        style="display: none;"
                        onchange="previewCover(this)"
                    >
                </div>
            </div>

            <div style="display: flex; gap: 16px;">
                <button type="submit" class="btn btn-success">
                    💾 Lưu thay đổi
                </button>
                <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary">
                    ← Quay lại
                </a>
            </div>
        </form>
    </div>

    <script>
        function previewCover(input) {
            const preview = document.getElementById('cover-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" style="max-width: 200px; border-radius: 8px;">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection

