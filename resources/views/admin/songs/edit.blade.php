@extends('layouts.admin')

@section('title', 'Sửa Bài hát - Admin')
@section('page-title', 'Sửa Bài hát: ' . $song->title)

@section('content')
    <div style="max-width: 1000px;">
        <form action="{{ route('admin.songs.update', $song) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Thông tin cơ bản</h3>
                
                <div class="form-group">
                    <label class="form-label">Tên bài hát *</label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-control @error('title') is-invalid @enderror" 
                        value="{{ old('title', $song->title) }}"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Album</label>
                        <select name="album_id" class="form-control">
                            <option value="">-- Không chọn album --</option>
                            @foreach($albums as $album)
                                <option value="{{ $album->id }}" {{ old('album_id', $song->album_id) == $album->id ? 'selected' : '' }}>
                                    {{ $album->title }} ({{ $album->artist->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Thời lượng (giây)</label>
                        <input 
                            type="number" 
                            name="duration" 
                            class="form-control" 
                            value="{{ old('duration', $song->duration) }}"
                            min="1"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nghệ sĩ *</label>
                    <select name="artist_ids[]" class="form-control" multiple size="5">
                        @foreach($artists as $artist)
                            <option value="{{ $artist->id }}" {{ in_array($artist->id, old('artist_ids', $song->artists->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $artist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Thể loại</label>
                    <select name="genre_ids[]" class="form-control" multiple size="5">
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id }}" {{ in_array($genre->id, old('genre_ids', $song->genres->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $genre->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input 
                            type="checkbox" 
                            name="is_premium" 
                            value="1" 
                            class="form-check-input"
                            {{ old('is_premium', $song->is_premium) ? 'checked' : '' }}
                        >
                        <span class="form-check-label">Đánh dấu là bài hát Premium</span>
                    </label>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Upload Files</h3>

                <div class="form-group">
                    <label class="form-label">File nhạc hiện tại</label>
                    <div style="padding: 12px; background: var(--bg-highlight); border-radius: 8px; margin-bottom: 12px;">
                        <audio controls style="width: 100%;">
                            <source src="{{ asset('storage/' . $song->file_path) }}" type="audio/mpeg">
                        </audio>
                    </div>
                    <label class="form-label">Thay đổi file nhạc (tùy chọn)</label>
                    <div class="file-upload-area" onclick="document.getElementById('file-input').click()">
                        <div class="file-upload-icon">🎵</div>
                        <div style="font-weight: 600;">Click để thay đổi file nhạc</div>
                        <div id="file-name" style="margin-top: 12px; color: var(--essential-positive); font-weight: 600;"></div>
                    </div>
                    <input 
                        type="file" 
                        id="file-input"
                        name="file" 
                        accept=".mp3,.wav,.ogg"
                        style="display: none;"
                        onchange="document.getElementById('file-name').textContent = this.files[0]?.name || ''"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">Cover image hiện tại</label>
                    @if($song->cover_image)
                        <div style="margin-bottom: 12px;">
                            <img src="{{ asset('storage/' . $song->cover_image) }}" style="max-width: 200px; border-radius: 8px;">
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

            <div class="form-section">
                <h3 class="form-section-title">Lời bài hát</h3>
                
                <div class="form-group">
                    <textarea 
                        name="lyrics" 
                        class="form-control" 
                        rows="10"
                        placeholder="Nhập lời bài hát..."
                    >{{ old('lyrics', $song->lyrics) }}</textarea>
                </div>
            </div>

            <div style="display: flex; gap: 16px;">
                <button type="submit" class="btn btn-success">
                    💾 Lưu thay đổi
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

