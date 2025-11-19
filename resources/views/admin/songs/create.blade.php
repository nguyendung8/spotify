@extends('layouts.admin')

@section('title', 'Thêm Bài hát - Admin')
@section('page-title', 'Thêm Bài hát mới')

@section('content')
    <div style="max-width: 1000px;">
        <form action="{{ route('admin.songs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-section">
                <h3 class="form-section-title">Thông tin cơ bản</h3>
                
                <div class="form-group">
                    <label class="form-label">Tên bài hát *</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control @error('title') is-invalid @enderror" 
                        value="{{ old('title') }}"
                        placeholder="Nhập tên bài hát"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Album</label>
                        <select name="album_id" class="form-control @error('album_id') is-invalid @enderror">
                            <option value="">-- Không chọn album --</option>
                            @foreach($albums as $album)
                                <option value="{{ $album->id }}" {{ old('album_id') == $album->id ? 'selected' : '' }}>
                                    {{ $album->title }} ({{ $album->artist->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('album_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Thời lượng (giây)</label>
                        <input 
                            type="number" 
                            name="duration" 
                            class="form-control @error('duration') is-invalid @enderror" 
                            value="{{ old('duration') }}"
                            placeholder="Ví dụ: 200"
                            min="1"
                        >
                        @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nghệ sĩ *</label>
                    <select name="artist_ids[]" class="form-control @error('artist_ids') is-invalid @enderror" multiple size="5">
                        @foreach($artists as $artist)
                            <option value="{{ $artist->id }}" {{ in_array($artist->id, old('artist_ids', [])) ? 'selected' : '' }}>
                                {{ $artist->name }}
                            </option>
                        @endforeach
                    </select>
                    <small style="color: var(--text-subdued);">Giữ Ctrl (Windows) hoặc Cmd (Mac) để chọn nhiều nghệ sĩ</small>
                    @error('artist_ids')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Thể loại</label>
                    <select name="genre_ids[]" class="form-control @error('genre_ids') is-invalid @enderror" multiple size="5">
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id }}" {{ in_array($genre->id, old('genre_ids', [])) ? 'selected' : '' }}>
                                {{ $genre->name }}
                            </option>
                        @endforeach
                    </select>
                    <small style="color: var(--text-subdued);">Giữ Ctrl (Windows) hoặc Cmd (Mac) để chọn nhiều thể loại</small>
                    @error('genre_ids')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-check" style="cursor: pointer;">
                        <input 
                            type="checkbox" 
                            name="is_premium" 
                            value="1" 
                            class="form-check-input"
                            {{ old('is_premium') ? 'checked' : '' }}
                        >
                        <span class="form-check-label">Đánh dấu là bài hát Premium</span>
                    </label>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Upload Files</h3>

                <div class="form-group">
                    <label class="form-label">File nhạc (MP3, WAV, OGG) * <small style="color: var(--text-subdued); font-weight: normal;">Max: 20MB</small></label>
                    <div class="file-upload-area" onclick="document.getElementById('file-input').click()">
                        <div class="file-upload-icon">🎵</div>
                        <div style="font-weight: 600; margin-bottom: 8px;">Click để chọn file nhạc</div>
                        <div style="font-size: 14px; color: var(--text-subdued);">MP3, WAV, OGG (tối đa 20MB)</div>
                        <div id="file-name" style="margin-top: 12px; color: var(--essential-positive); font-weight: 600;"></div>
                    </div>
                    <input 
                        type="file" 
                        id="file-input"
                        name="file" 
                        accept=".mp3,.wav,.ogg"
                        style="display: none;"
                        required
                        onchange="document.getElementById('file-name').textContent = this.files[0]?.name || ''"
                    >
                    @error('file')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Cover image (JPG, PNG, WEBP) <small style="color: var(--text-subdued); font-weight: normal;">Max: 2MB</small></label>
                    <div class="file-upload-area" onclick="document.getElementById('cover-input').click()">
                        <div class="file-upload-icon">🖼️</div>
                        <div style="font-weight: 600; margin-bottom: 8px;">Click để chọn ảnh bìa</div>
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

            <div class="form-section">
                <h3 class="form-section-title">Lời bài hát (tùy chọn)</h3>
                
                <div class="form-group">
                    <textarea 
                        name="lyrics" 
                        class="form-control @error('lyrics') is-invalid @enderror" 
                        rows="10"
                        placeholder="Nhập lời bài hát..."
                    >{{ old('lyrics') }}</textarea>
                    @error('lyrics')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 16px;">
                <button type="submit" class="btn btn-success">
                    ✅ Thêm bài hát
                </button>
                <a href="{{ route('admin.songs.index') }}" class="btn btn-secondary">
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

