@extends('layouts.app')

@section('title', 'Chỉnh sửa Playlist')

@section('content')
    <style>
        .edit-playlist-container {
            max-width: 600px;
            margin: 80px auto;
            text-align: center;
        }
        
        .playlist-icon {
            width: 200px;
            height: 200px;
            margin: 0 auto 32px;
            background: linear-gradient(135deg, #1ed760, #1db954);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            box-shadow: 0 8px 24px rgba(30, 215, 96, 0.3);
        }
    </style>

    <div class="edit-playlist-container">
        <div class="playlist-icon">📚</div>
        <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 16px;">Chỉnh sửa playlist</h1>
        <p style="color: var(--text-subdued); margin-bottom: 48px;">Cập nhật thông tin playlist của bạn</p>

        <form action="{{ route('user.playlists.update', $playlist) }}" method="POST" style="text-align: left;">
            @csrf
            @method('PUT')

            <div class="form-group" style="margin-bottom: 24px;">
                <label class="form-label" style="display: block; margin-bottom: 8px;">Tên playlist *</label>
                <input 
                    type="text" 
                    name="title" 
                    class="form-control @error('title') is-invalid @enderror" 
                    value="{{ old('title', $playlist->title) }}"
                    required
                    style="font-size: 16px; padding: 16px;"
                >
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check" style="margin-bottom: 32px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input 
                        type="checkbox" 
                        name="is_public" 
                        value="1" 
                        class="form-check-input"
                        {{ old('is_public', $playlist->is_public) ? 'checked' : '' }}
                        style="width: 20px; height: 20px;"
                    >
                    <span style="font-size: 16px;">
                        <strong>Công khai</strong>
                        <span style="display: block; font-size: 14px; color: var(--text-subdued); margin-top: 4px;">
                            Mọi người có thể xem playlist này
                        </span>
                    </span>
                </label>
            </div>

            <div style="display: flex; gap: 16px;">
                <button type="submit" class="btn btn-success" style="flex: 1; font-size: 18px; padding: 14px;">
                    💾 Lưu thay đổi
                </button>
                <a href="{{ route('user.playlists.show', $playlist) }}" class="btn btn-secondary" style="flex: 1; font-size: 18px; padding: 14px;">
                    Hủy
                </a>
            </div>
        </form>
    </div>
@endsection

