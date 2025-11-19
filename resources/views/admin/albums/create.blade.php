@extends('layouts.admin')

@section('title', 'Thêm Album - Admin')
@section('page-title', 'Thêm Album mới')

@section('content')
    <div style="max-width: 800px;">
        <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-section">
                <h3 class="form-section-title">Thông tin album</h3>
                
                <div class="form-group">
                    <label class="form-label">Tên album *</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control @error('title') is-invalid @enderror" 
                        value="{{ old('title') }}"
                        placeholder="Nhập tên album"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nghệ sĩ *</label>
                        <select name="artist_id" class="form-control @error('artist_id') is-invalid @enderror" required>
                            <option value="">-- Chọn nghệ sĩ --</option>
                            @foreach($artists as $artist)
                                <option value="{{ $artist->id }}" {{ old('artist_id') == $artist->id ? 'selected' : '' }}>
                                    {{ $artist->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('artist_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ngày phát hành</label>
                        <input 
                            type="date" 
                            name="release_date" 
                            class="form-control @error('release_date') is-invalid @enderror" 
                            value="{{ old('release_date') }}"
                        >
                        @error('release_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Cover image <small style="color: var(--text-subdued); font-weight: normal;">Max: 2MB</small></label>
                    <div class="file-upload-area" onclick="document.getElementById('cover-input').click()">
                        <div class="file-upload-icon">🖼️</div>
                        <div style="font-weight: 600; margin-bottom: 8px;">Click để chọn ảnh bìa album</div>
                        <div style="font-size: 14px; color: var(--text-subdued);">JPG, PNG, WEBP (tối đa 2MB)</div>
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
                    @error('cover_image')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 16px;">
                <button type="submit" class="btn btn-success">
                    ✅ Thêm album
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

