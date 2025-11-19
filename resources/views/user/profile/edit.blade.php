@extends('layouts.app')

@section('title', 'Cài đặt tài khoản')

@section('content')
    <style>
        .profile-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .profile-header {
            text-align: center;
            padding: 40px 0;
            border-bottom: 1px solid var(--decorative-subdued);
            margin-bottom: 32px;
        }
        
        .avatar-upload {
            position: relative;
            width: 200px;
            height: 200px;
            margin: 0 auto 24px;
        }
        
        .avatar-preview {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1ed760, #1db954);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        
        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            cursor: pointer;
        }
        
        .avatar-upload:hover .avatar-overlay {
            opacity: 1;
        }
        
        .settings-section {
            background: var(--bg-elevated);
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
        }
        
        .settings-section h3 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-base);
            border: 2px solid var(--decorative-subdued);
            border-radius: 4px;
            color: var(--text-base);
            font-size: 16px;
            transition: border-color 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--essential-positive);
        }
        
        .form-control.is-invalid {
            border-color: var(--essential-negative);
        }
        
        .invalid-feedback {
            color: var(--essential-negative);
            font-size: 14px;
            margin-top: 4px;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: rgba(30, 215, 96, 0.1);
            border: 1px solid var(--essential-positive);
            color: var(--essential-positive);
        }
    </style>

    <div class="profile-container">
        <div class="profile-header">
            <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 8px;">Cài đặt tài khoản</h1>
            <p style="color: var(--text-subdued);">Quản lý thông tin cá nhân của bạn</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="settings-section">
            <h3>👤 Ảnh đại diện</h3>
            <form id="avatarForm" enctype="multipart/form-data">
                @csrf
                <div class="avatar-upload">
                    <div class="avatar-preview" id="avatarPreview">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" id="avatarImage">
                        @else
                            <span id="avatarPlaceholder">👤</span>
                        @endif
                    </div>
                    <div class="avatar-overlay" onclick="document.getElementById('avatarInput').click()">
                        <div style="font-size: 32px; margin-bottom: 8px;">📷</div>
                        <div style="font-size: 14px; font-weight: 600;">Đổi ảnh đại diện</div>
                    </div>
                    <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display: none;">
                </div>
                <div style="text-align: center;">
                    @if($user->avatar)
                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteAvatar()">
                        🗑️ Xóa ảnh đại diện
                    </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="settings-section">
            <h3>📝 Thông tin cá nhân</h3>
            <form action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Tên hiển thị</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    💾 Lưu thay đổi
                </button>
            </form>
        </div>

        <div class="settings-section">
            <h3>🔒 Đổi mật khẩu</h3>
            <form action="{{ route('user.profile.update-password') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Mật khẩu hiện tại</label>
                    <input 
                        type="password" 
                        name="current_password" 
                        class="form-control @error('current_password') is-invalid @enderror"
                        required
                    >
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Mật khẩu mới</label>
                    <input 
                        type="password" 
                        name="new_password" 
                        class="form-control @error('new_password') is-invalid @enderror"
                        required
                    >
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Xác nhận mật khẩu mới</label>
                    <input 
                        type="password" 
                        name="new_password_confirmation" 
                        class="form-control"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success">
                    🔑 Đổi mật khẩu
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatarPreview');
                const placeholder = document.getElementById('avatarPlaceholder');
                let img = document.getElementById('avatarImage');
                
                if (!img) {
                    img = document.createElement('img');
                    img.id = 'avatarImage';
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    preview.appendChild(img);
                    if (placeholder) placeholder.style.display = 'none';
                }
                
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);

            uploadAvatar(file);
        });

        function uploadAvatar(file) {
            const formData = new FormData();
            formData.append('avatar', file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            fetch('{{ route("user.profile.update-avatar") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.showNotification(data.message);
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi tải ảnh lên!');
            });
        }

        function deleteAvatar() {
            if (!confirm('Bạn có chắc muốn xóa ảnh đại diện?')) return;

            fetch('{{ route("user.profile.delete-avatar") }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.showNotification(data.message);
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
@endsection

