<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MRO Elektrik - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mro': {
                            'bg':       '#0d0b2e',
                            'sidebar':  '#100d35',
                            'card':     'rgba(255,255,255,0.05)',
                            'border':   'rgba(255,255,255,0.08)',
                            'accent':   '#6c63ff',
                            'blue':     '#4f8ef7',
                            'purple':   '#9b59b6',
                            'pink':     '#e74c8b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }

        body {
            background: linear-gradient(135deg, #0d0b2e 0%, #1a1040 50%, #0d0b2e 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, #100d38 0%, #0d0b2e 100%);
            border-right: 1px solid rgba(255,255,255,0.06);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 50;
        }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo .icon-bolt {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #f0a500, #f7c948);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .sidebar-logo span {
            color: #fff;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.3px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            border-radius: 0;
            margin: 1px 0;
            position: relative;
        }

        .nav-item:hover {
            color: #fff;
            background: rgba(255,255,255,0.06);
        }

        .nav-item.active {
            color: #fff;
            background: rgba(108, 99, 255, 0.2);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, #6c63ff, #a855f7);
            border-radius: 0 2px 2px 0;
        }

        .nav-item .nav-icon {
            width: 20px; height: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* Sidebar user profile */
        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .user-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px;
            text-align: center;
        }

        .user-avatar {
            width: 56px; height: 56px;
            border-radius: 50%;
            margin: 0 auto 8px;
            background: linear-gradient(135deg, #6c63ff, #a855f7);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            overflow: hidden;
        }

        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .user-name { color: #fff; font-weight: 600; font-size: 14px; }
        .user-role { color: rgba(255,255,255,0.45); font-size: 11px; margin-top: 2px; }

        .btn-logout {
            display: block;
            width: 100%;
            margin-top: 10px;
            padding: 7px 0;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            color: rgba(255,255,255,0.7);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(231, 76, 60, 0.2);
            border-color: rgba(231, 76, 60, 0.4);
            color: #ff6b6b;
        }

        /* Main content */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            height: 60px;
            background: rgba(13, 11, 46, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.7);
            font-size: 15px;
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 7px 14px;
            min-width: 200px;
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            width: 100%;
        }

        .search-box input::placeholder { color: rgba(255,255,255,0.3); }

        .topbar-icon {
            width: 34px; height: 34px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.55);
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .topbar-icon:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }

        .topbar-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6c63ff, #a855f7);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            cursor: pointer;
            overflow: hidden;
        }

        /* Page content area */
        .page-content {
            flex: 1;
            padding: 28px 28px 40px;
        }

        /* Page header */
        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: rgba(255,255,255,0.45);
        }

        .breadcrumb a { color: rgba(255,255,255,0.45); text-decoration: none; }
        .breadcrumb a:hover { color: rgba(255,255,255,0.7); }
        .breadcrumb .sep { font-size: 10px; }
        .breadcrumb .current { color: rgba(255,255,255,0.7); }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.07);
            margin: 0 0 24px;
        }

        /* Cards */
        .card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            padding: 20px;
        }

        /* Stat cards */
        .stat-card {
            border-radius: 14px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .stat-card.blue {
            background: linear-gradient(135deg, rgba(79,142,247,0.25) 0%, rgba(41,104,222,0.15) 100%);
            border: 1px solid rgba(79,142,247,0.3);
        }

        .stat-card.purple {
            background: linear-gradient(135deg, rgba(139,79,247,0.25) 0%, rgba(106,41,222,0.15) 100%);
            border: 1px solid rgba(139,79,247,0.3);
        }

        .stat-card.pink {
            background: linear-gradient(135deg, rgba(231,76,139,0.25) 0%, rgba(180,30,100,0.15) 100%);
            border: 1px solid rgba(231,76,139,0.3);
        }

        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .stat-card.blue .stat-icon { background: rgba(79,142,247,0.2); color: #4f8ef7; }
        .stat-card.purple .stat-icon { background: rgba(139,79,247,0.2); color: #8b4ff7; }
        .stat-card.pink .stat-icon { background: rgba(231,76,139,0.2); color: #e74c8b; }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            line-height: 1;
        }

        .stat-label {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            margin-top: 4px;
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
        }

        table.mro-table {
            width: 100%;
            border-collapse: collapse;
        }

        .mro-table thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .mro-table tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.15s;
        }

        .mro-table tbody tr:hover { background: rgba(255,255,255,0.03); }
        .mro-table tbody tr:last-child { border-bottom: none; }

        .mro-table tbody td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: rgba(255,255,255,0.75);
            vertical-align: middle;
        }

        .doc-type-badge {
            width: 34px; height: 34px;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .badge-red    { background: rgba(231,76,60,0.2);   color: #e74c3c; border: 1px solid rgba(231,76,60,0.3); }
        .badge-blue   { background: rgba(79,142,247,0.2);  color: #4f8ef7; border: 1px solid rgba(79,142,247,0.3); }
        .badge-purple { background: rgba(139,79,247,0.2);  color: #8b4ff7; border: 1px solid rgba(139,79,247,0.3); }
        .badge-pink   { background: rgba(231,76,139,0.2);  color: #e74c8b; border: 1px solid rgba(231,76,139,0.3); }

        .doc-info { display: flex; align-items: center; gap: 10px; }

        .doc-title {
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255,255,255,0.85);
        }

        .doc-subtitle {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
            margin-top: 2px;
        }

        /* Buttons */
        .btn {
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f8ef7, #6c63ff);
            color: #fff;
        }

        .btn-primary:hover { opacity: 0.85; }

        .btn-edit {
            background: rgba(79,142,247,0.15);
            color: #4f8ef7;
            border: 1px solid rgba(79,142,247,0.3);
        }

        .btn-edit:hover { background: rgba(79,142,247,0.25); }

        .btn-delete {
            background: rgba(231,76,60,0.15);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.3);
        }

        .btn-delete:hover { background: rgba(231,76,60,0.25); }

        .btn-success {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: #fff;
        }

        .btn-success:hover { opacity: 0.85; }

        .btn-secondary {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.7);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .btn-secondary:hover { background: rgba(255,255,255,0.12); }

        /* Section title */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
        }

        /* Pagination */
        .pagination-info {
            padding: 14px 16px;
            font-size: 12px;
            color: rgba(255,255,255,0.35);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .page-num {
            width: 26px; height: 26px;
            border-radius: 5px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            cursor: pointer;
            color: rgba(255,255,255,0.5);
            transition: all 0.15s;
        }

        .page-num:hover, .page-num.active {
            background: rgba(108,99,255,0.3);
            color: #fff;
        }

        /* Form styles */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,0.65);
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: rgba(108,99,255,0.5);
            background: rgba(255,255,255,0.08);
        }

        .form-control::placeholder { color: rgba(255,255,255,0.25); }

        select.form-control option { background: #1a1040; color: #fff; }

        textarea.form-control { resize: vertical; min-height: 100px; }

        .form-file {
            width: 100%;
            padding: 10px 14px;
            background: rgba(255,255,255,0.06);
            border: 2px dashed rgba(255,255,255,0.15);
            border-radius: 8px;
            color: rgba(255,255,255,0.5);
            font-size: 14px;
            cursor: pointer;
        }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: rgba(39,174,96,0.15);
            border: 1px solid rgba(39,174,96,0.3);
            color: #2ecc71;
        }

        .alert-error {
            background: rgba(231,76,60,0.15);
            border: 1px solid rgba(231,76,60,0.3);
            color: #e74c3c;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 16px;
            font-size: 12px;
            color: rgba(255,255,255,0.2);
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* File badge */
        .file-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 5px;
            font-size: 12px;
            color: rgba(255,255,255,0.6);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="icon-bolt">⚡</div>
            <span>MRO Elektrik</span>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-house"></i></div>
                <span>Dashboard</span>
            </a>
            <a href="{{ url('/sop') }}" class="nav-item {{ request()->is('sop*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-file-lines"></i></div>
                <span>SOP Elektrik</span>
            </a>
            <a href="{{ url('/puil') }}" class="nav-item {{ request()->is('puil*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-book-open"></i></div>
                <span>Standar PUIL</span>
            </a>
            <a href="{{ url('/manager') }}" class="nav-item {{ request()->is('manager*') ? 'active' : '' }}">
                <div class="nav-icon"><i class="fas fa-gear"></i></div>
                <span>Instruksi Manager</span>
            </a>
        </nav>

        <div class="sidebar-user">
            <div class="user-card">
                <div class="user-avatar">
                    <i class="fas fa-user-tie" style="color:#fff; font-size:22px;"></i>
                </div>
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">{{ Auth::user()->email }}</div>
                <a href="{{ route('profile.edit') }}" class="btn-logout"
                   style="background:rgba(108,99,255,0.15); border-color:rgba(108,99,255,0.3); color:rgba(255,255,255,0.7); margin-bottom:6px;">
                    <i class="fas fa-user-pen" style="margin-right:4px;"></i> EDIT PROFIL
                </a>
                <a href="#" class="btn-logout"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    LOGOUT
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div class="main-content">

        <!-- Page Content -->
        <div class="page-content">
            @yield('content')
        </div>

        <footer class="footer">
            Version 1.0.3
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
