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
            <div class="user-dropdown">
                <button class="user-menu-button" onclick="toggleUserDropdown()">
                    <div class="user-avatar-img">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                        @else
                            <span>{{ substr(auth()->user()->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span style="font-size: 12px;">▼</span>
                </button>
                
                <div class="user-dropdown-menu" id="userDropdownMenu">
                    <a href="{{ route('user.profile.edit') }}" class="dropdown-item">
                        ⚙️ Cài đặt tài khoản
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            🚪 Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        @endguest
    </div>
</header>

<script>
function toggleUserDropdown() {
    const menu = document.getElementById('userDropdownMenu');
    menu.classList.toggle('show');
}

document.addEventListener('click', function(e) {
    const dropdown = document.querySelector('.user-dropdown');
    if (dropdown && !dropdown.contains(e.target)) {
        document.getElementById('userDropdownMenu').classList.remove('show');
    }
});
</script>

