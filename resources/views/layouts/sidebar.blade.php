<aside class="sidebar">
    <div class="logo">
        <h1>
            <span class="logo-icon">🎵</span>
            Spotify
        </h1>
    </div>

    <nav class="nav-menu">
        <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span>
            Trang chủ
        </a>
        <a href="{{ route('search') }}" class="nav-item {{ request()->routeIs('search') ? 'active' : '' }}">
            <span class="nav-icon">🔍</span>
            Tìm kiếm
        </a>
        @auth
        <a href="{{ route('library') }}" class="nav-item {{ request()->routeIs('library*') ? 'active' : '' }}">
            <span class="nav-icon">📚</span>
            Thư viện
        </a>
        @endauth
    </nav>

    @auth
    <nav class="nav-menu">
        <a href="{{ route('user.playlists.create') }}" class="nav-item">
            <span class="nav-icon">➕</span>
            Tạo Playlist
        </a>
        <a href="{{ route('library.liked-songs') }}" class="nav-item {{ request()->routeIs('library.liked-songs') ? 'active' : '' }}">
            <span class="nav-icon">❤️</span>
            Bài hát yêu thích
        </a>
    </nav>

    <div style="height: 1px; background: var(--decorative-subdued); margin: 16px 12px;"></div>

    <nav class="nav-menu">
        <a href="{{ route('user.history') }}" class="nav-item {{ request()->routeIs('user.history') ? 'active' : '' }}">
            <span class="nav-icon">🕐</span>
            Lịch sử nghe
        </a>
        <a href="{{ route('user.recommendations') }}" class="nav-item {{ request()->routeIs('user.recommendations') ? 'active' : '' }}">
            <span class="nav-icon">✨</span>
            Gợi ý cho bạn
        </a>
    </nav>
    @endauth

    @if(auth()->check() && auth()->user()->isAdmin())
    <nav class="nav-menu" style="margin-top: auto; padding-top: 24px; border-top: 1px solid var(--decorative-subdued);">
        <a href="{{ route('admin.dashboard') }}" class="nav-item">
            <span class="nav-icon">⚙️</span>
            Quản trị Admin
        </a>
    </nav>
    @endif
</aside>

