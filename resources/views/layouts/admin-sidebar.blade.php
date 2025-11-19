<aside class="admin-sidebar">
    <div class="logo">
        <h1 style="color: var(--essential-positive);">
            <span class="logo-icon">⚙️</span>
            Admin Panel
        </h1>
    </div>

    <nav class="nav-menu">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">📊</span>
            Dashboard
        </a>
        
        <a href="{{ route('admin.songs.index') }}" class="nav-item {{ request()->routeIs('admin.songs.*') ? 'active' : '' }}">
            <span class="nav-icon">🎵</span>
            Quản lý Bài hát
        </a>
        
        <a href="{{ route('admin.albums.index') }}" class="nav-item {{ request()->routeIs('admin.albums.*') ? 'active' : '' }}">
            <span class="nav-icon">💿</span>
            Quản lý Album
        </a>
        
        <a href="{{ route('admin.artists.index') }}" class="nav-item {{ request()->routeIs('admin.artists.*') ? 'active' : '' }}">
            <span class="nav-icon">🎤</span>
            Quản lý Nghệ sĩ
        </a>
        
        <a href="{{ route('admin.genres.index') }}" class="nav-item {{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">
            <span class="nav-icon">🏷️</span>
            Quản lý Thể loại
        </a>
        
        <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="nav-icon">👥</span>
            Quản lý Người dùng
        </a>
        
        <a href="{{ route('admin.playlists.index') }}" class="nav-item {{ request()->routeIs('admin.playlists.*') ? 'active' : '' }}">
            <span class="nav-icon">📚</span>
            Quản lý Playlist
        </a>
    </nav>

    <nav class="nav-menu" style="margin-top: auto; padding-top: 24px; border-top: 1px solid var(--decorative-subdued);">
        <a href="{{ route('admin.export') }}" class="nav-item">
            <span class="nav-icon">📥</span>
            Export Dữ liệu
        </a>
    </nav>
</aside>

