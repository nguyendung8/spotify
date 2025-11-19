@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-icon">👥</div>
            <div class="stat-card-title">Tổng người dùng</div>
            <div class="stat-card-value">{{ number_format($stats['total_users']) }}</div>
            <div style="font-size: 12px; color: var(--text-subdued); margin-top: 8px;">
                +{{ $stats['new_users_this_month'] }} tháng này
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">🎵</div>
            <div class="stat-card-title">Tổng bài hát</div>
            <div class="stat-card-value">{{ number_format($stats['total_songs']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">💿</div>
            <div class="stat-card-title">Tổng album</div>
            <div class="stat-card-value">{{ number_format($stats['total_albums']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">🎤</div>
            <div class="stat-card-title">Tổng nghệ sĩ</div>
            <div class="stat-card-value">{{ number_format($stats['total_artists']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">🏷️</div>
            <div class="stat-card-title">Thể loại</div>
            <div class="stat-card-value">{{ number_format($stats['total_genres']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">📚</div>
            <div class="stat-card-title">Playlist công khai</div>
            <div class="stat-card-value">{{ number_format($stats['total_playlists']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">▶️</div>
            <div class="stat-card-title">Lượt nghe</div>
            <div class="stat-card-value">{{ number_format($stats['total_plays']) }}</div>
        </div>

        <div class="stat-card" style="background: linear-gradient(135deg, #1ed760, #1db954);">
            <div class="stat-card-icon">📈</div>
            <div class="stat-card-title" style="color: rgba(255,255,255,0.9);">Trung bình/ngày</div>
            <div class="stat-card-value">{{ $stats['total_plays'] > 0 ? number_format($stats['total_plays'] / 30) : 0 }}</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">
        <div class="data-table">
            <div class="table-header">
                <h3 class="table-title">🔥 Top 10 Bài hát phổ biến</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Bài hát</th>
                        <th>Nghệ sĩ</th>
                        <th>Lượt nghe</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topSongs as $index => $song)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $song->title }}</td>
                        <td>{{ $song->artists->pluck('name')->join(', ') }}</td>
                        <td><span class="badge badge-success">{{ number_format($song->listening_history_count) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-subdued);">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="data-table">
            <div class="table-header">
                <h3 class="table-title">⭐ Top 10 Nghệ sĩ được follow</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nghệ sĩ</th>
                        <th>Followers</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topArtists as $index => $artist)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $artist->name }}</td>
                        <td><span class="badge badge-info">{{ number_format($artist->followers_count) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--text-subdued);">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <div class="data-table">
            <div class="table-header">
                <h3 class="table-title">🆕 Người dùng mới</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Ngày tham gia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-warning' : 'badge-info' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td style="font-size: 12px; color: var(--text-subdued);">
                            {{ $user->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-subdued);">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="data-table">
            <div class="table-header">
                <h3 class="table-title">🎵 Bài hát mới thêm</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Bài hát</th>
                        <th>Nghệ sĩ</th>
                        <th>Album</th>
                        <th>Ngày thêm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSongs as $song)
                    <tr>
                        <td>{{ $song->title }}</td>
                        <td>{{ $song->artists->pluck('name')->join(', ') }}</td>
                        <td>{{ $song->album->title ?? '-' }}</td>
                        <td style="font-size: 12px; color: var(--text-subdued);">
                            {{ $song->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-subdued);">Chưa có dữ liệu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

