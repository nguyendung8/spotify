@extends('layouts.app')

@section('title', 'Nghệ sĩ theo dõi - Thư viện')

@section('content')
    <div style="margin-bottom: 32px;">
        <a href="{{ route('library') }}" class="btn btn-secondary btn-sm" style="margin-bottom: 16px;">← Quay lại</a>
        <h1 style="font-size: 48px; font-weight: 900; margin-bottom: 8px;">Nghệ sĩ theo dõi</h1>
        <p style="color: var(--text-subdued);">{{ $artists->total() }} nghệ sĩ</p>
    </div>

    @if($artists->count() > 0)
        <div class="cards-grid">
            @foreach($artists as $artist)
                <div class="card">
                    <div class="card-image" style="border-radius: 50%;">
                        @if($artist->avatar)
                            <img src="{{ asset('storage/' . $artist->avatar) }}" alt="{{ $artist->name }}" style="border-radius: 50%;">
                        @else
                            👤
                        @endif
                    </div>
                    <div class="card-title">{{ $artist->name }}</div>
                    <div class="card-subtitle">
                        {{ $artist->songs_count }} bài hát • {{ $artist->albums_count }} album
                    </div>
                </div>
            @endforeach
        </div>

        @if($artists->hasPages())
        <div style="margin-top: 32px; display: flex; justify-content: center;">
            {{ $artists->links() }}
        </div>
        @endif
    @else
        <div style="text-align: center; padding: 80px 20px; color: var(--text-subdued);">
            <div style="font-size: 64px; margin-bottom: 16px;">👤</div>
            <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 12px;">Chưa theo dõi nghệ sĩ nào</h2>
            <p>Khám phá và theo dõi nghệ sĩ yêu thích của bạn!</p>
            <a href="{{ route('home') }}" class="btn btn-success" style="margin-top: 24px;">
                🏠 Khám phá nghệ sĩ
            </a>
        </div>
    @endif
@endsection

