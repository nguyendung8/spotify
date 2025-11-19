@extends('layouts.admin')

@section('title', 'Export Dữ liệu - Admin')
@section('page-title', 'Export Dữ liệu')

@section('content')
    <div style="max-width: 1000px;">
        <div style="margin-bottom: 32px;">
            <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">Export Dữ liệu</h2>
            <p style="color: var(--text-subdued);">Xuất dữ liệu thống kê dưới dạng CSV</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
            <div class="form-section" style="text-align: center;">
                <div style="font-size: 64px; margin-bottom: 16px;">👥</div>
                <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Dữ liệu Người dùng</h3>
                <p style="color: var(--text-subdued); margin-bottom: 24px; font-size: 14px;">
                    Export thông tin tất cả người dùng: tên, email, role, playlist count, listening count, ngày tạo
                </p>
                <a href="{{ route('admin.export.download', 'users') }}" class="btn btn-success btn-block">
                    📥 Tải xuống CSV
                </a>
            </div>

            <div class="form-section" style="text-align: center;">
                <div style="font-size: 64px; margin-bottom: 16px;">🎵</div>
                <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Dữ liệu Bài hát</h3>
                <p style="color: var(--text-subdued); margin-bottom: 24px; font-size: 14px;">
                    Export thông tin tất cả bài hát: title, artists, album, genres, duration, premium status, play count
                </p>
                <a href="{{ route('admin.export.download', 'songs') }}" class="btn btn-success btn-block">
                    📥 Tải xuống CSV
                </a>
            </div>

            <div class="form-section" style="text-align: center;">
                <div style="font-size: 64px; margin-bottom: 16px;">📊</div>
                <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 12px;">Thống kê Lượt nghe</h3>
                <p style="color: var(--text-subdued); margin-bottom: 24px; font-size: 14px;">
                    Export thống kê lượt nghe theo bài hát: song ID, title, artists, total play count
                </p>
                <a href="{{ route('admin.export.download', 'listening-stats') }}" class="btn btn-success btn-block">
                    📥 Tải xuống CSV
                </a>
            </div>
        </div>


        <div class="form-section" style="background: rgba(30, 215, 96, 0.1); border: 1px solid var(--essential-positive);">
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 12px; color: var(--essential-positive);">
                💡 Mẹo
            </h3>
            <p style="color: var(--text-subdued); margin: 0;">
                Bạn có thể sử dụng các file CSV này để:<br>
                • Phân tích hành vi người dùng<br>
                • Tạo báo cáo thống kê<br>
                • Backup dữ liệu định kỳ<br>
                • Import vào các công cụ phân tích khác (Power BI, Tableau, v.v.)<br>
                • So sánh dữ liệu theo thời gian
            </p>
        </div>
    </div>
@endsection

