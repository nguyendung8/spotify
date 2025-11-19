<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Spotify')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admin-layout {
            display: grid;
            grid-template-areas: 
                "sidebar main";
            grid-template-columns: 280px 1fr;
            height: 100vh;
            gap: 0;
            padding: 0;
        }
        
        .admin-sidebar {
            grid-area: sidebar;
            background-color: var(--bg-elevated);
            padding: 24px 12px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 24px;
            border-right: 1px solid var(--decorative-subdued);
        }
        
        .admin-main {
            grid-area: main;
            background-color: var(--bg-base);
            overflow-y: auto;
            position: relative;
        }
        
        .admin-header {
            background: var(--bg-elevated);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--decorative-subdued);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .admin-content {
            padding: 32px;
        }
        
        .stat-card {
            background: var(--bg-elevated);
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--decorative-subdued);
        }
        
        .stat-card-title {
            font-size: 14px;
            color: var(--text-subdued);
            margin-bottom: 8px;
        }
        
        .stat-card-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-base);
        }
        
        .stat-card-icon {
            font-size: 24px;
            margin-bottom: 12px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }
        
        .data-table {
            background: var(--bg-elevated);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--decorative-subdued);
        }
        
        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--decorative-subdued);
        }
        
        .table-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-base);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: var(--bg-highlight);
        }
        
        th {
            padding: 12px 24px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-subdued);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 16px 24px;
            border-top: 1px solid var(--decorative-subdued);
            color: var(--text-base);
        }
        
        tr:hover {
            background: var(--bg-highlight);
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: rgba(30, 215, 96, 0.15);
            color: var(--essential-positive);
        }
        
        .badge-danger {
            background: rgba(241, 94, 108, 0.15);
            color: var(--essential-negative);
        }
        
        .badge-warning {
            background: rgba(255, 164, 43, 0.15);
            color: var(--essential-warning);
        }
        
        .badge-info {
            background: rgba(61, 145, 244, 0.15);
            color: var(--essential-announcement);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-danger {
            background-color: var(--essential-negative);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d14d5a;
        }
        
        .form-section {
            background: var(--bg-elevated);
            padding: 32px;
            border-radius: 12px;
            border: 1px solid var(--decorative-subdued);
            margin-bottom: 24px;
        }
        
        .form-section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            color: var(--text-base);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .file-upload-area {
            border: 2px dashed var(--decorative-subdued);
            border-radius: 8px;
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .file-upload-area:hover {
            border-color: var(--essential-positive);
            background: var(--bg-highlight);
        }
        
        .file-upload-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        @include('layouts.admin-sidebar')

        <div class="admin-main">
            <div class="admin-header">
                <h1 style="font-size: 24px; font-weight: 700;">@yield('page-title', 'Admin Panel')</h1>
                
                <div style="display: flex; align-items: center; gap: 16px;">
                    <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                        🏠 Về trang chủ
                    </a>
                    <div class="user-menu">
                        <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>

            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger" style="background-color: rgba(241, 94, 108, 0.15); color: var(--essential-negative); border: 1px solid var(--essential-negative);">
                        {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>

