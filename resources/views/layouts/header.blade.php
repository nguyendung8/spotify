<header class="top-bar">
    <form action="{{ route('search') }}" method="GET" class="search-box">
        <span>🔍</span>
        <input type="text" name="q" placeholder="Bạn muốn nghe gì?" value="{{ request('q') }}">
    </form>

    <div class="auth-buttons">
        @guest
            <a href="{{ route('register') }}" class="btn btn-secondary">Đăng ký</a>
            <a href="{{ route('login') }}" class="btn btn-primary">Đăng nhập</a>
        @else
            <div class="user-menu">
                <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <span>{{ auth()->user()->name }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary">Đăng xuất</button>
            </form>
        @endguest
    </div>
</header>

