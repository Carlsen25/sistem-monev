<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SiMoEv - Monitoring & Evaluasi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #0d1117;
            color: #e6edf3;
            font-size: 14px;
        }
        .sidebar {
            position: fixed; left: 0; top: 0; bottom: 0;
            width: 260px; background: #161b22;
            border-right: 1px solid #30363d;
        }
        .sidebar-header {
            padding: 18px 20px;
            border-bottom: 1px solid #30363d;
            font-size: 18px;
            font-weight: bold;
        }
        .sidebar-header span { color: #2f81f7; }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 20px; color: #8b949e;
            text-decoration: none;
        }
        .nav-item:hover { background: #21262d; color: #e6edf3; }
        .nav-item.active { background: rgba(47,129,247,0.12); color: #2f81f7; }
        .nav-section {
            padding: 12px 20px 4px;
            font-size: 11px; font-weight: 600;
            color: #6e7681; text-transform: uppercase;
        }
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar {
            height: 56px; background: #161b22;
            border-bottom: 1px solid #30363d;
            display: flex; align-items: center;
            justify-content: space-between; padding: 0 24px;
        }
        .content { padding: 24px; }
        .card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            padding: 14px 20px;
            border-bottom: 1px solid #30363d;
            font-weight: 600;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 20px;
        }
        .stat-label {
            font-size: 11px;
            color: #8b949e;
            text-transform: uppercase;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-top: 8px;
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            color: #8b949e;
            border-bottom: 1px solid #30363d;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #21262d;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-blue { background: rgba(47,129,247,0.12); color: #2f81f7; }
        .badge-green { background: rgba(63,185,80,0.12); color: #3fb950; }
        .badge-amber { background: rgba(210,153,34,0.12); color: #d29922; }
        .badge-gray { background: rgba(139,148,158,0.12); color: #8b949e; }
        .badge-purple { background: rgba(137,87,229,0.12); color: #8957e5; }
        .badge-red { background: rgba(248,81,73,0.12); color: #f85149; }
        .progress-bar {
            height: 6px;
            background: #30363d;
            border-radius: 3px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: #2f81f7;
            border-radius: 3px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary { background: #2f81f7; color: white; }
        .btn-primary:hover { background: #1f6feb; }
        .btn-outline {
            background: transparent;
            border: 1px solid #30363d;
            color: #8b949e;
        }
        .btn-outline:hover { background: #21262d; color: #e6edf3; }
        .form-control {
            width: 100%;
            padding: 8px 12px;
            background: #0d1117;
            border: 1px solid #30363d;
            border-radius: 6px;
            color: #e6edf3;
            font-size: 14px;
        }
        .form-control:focus {
            outline: none;
            border-color: #2f81f7;
        }
        .alert-success {
            background: rgba(63,185,80,0.12);
            border: 1px solid #3fb950;
            color: #3fb950;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            width: 500px;
            max-width: 90%;
            max-height: 85vh;
            overflow-y: auto;
        }
        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #30363d;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-body { padding: 20px; }
        .modal-footer {
            padding: 12px 20px;
            border-top: 1px solid #30363d;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .text-muted { color: #8b949e; }
        .cursor-pointer { cursor: pointer; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">Si<span>MoEv</span></div>
        <div class="nav-section">Utama</div>
        <a href="{{ url('/') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">📊 Dashboard</a>
        <div class="nav-section">Kegiatan</div>
        <a href="{{ route('kegiatan.index') }}" class="nav-item {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">📋 Daftar Kegiatan</a>
        <a href="{{ route('monitoring') }}" class="nav-item {{ request()->routeIs('monitoring') ? 'active' : '' }}">📈 Monitoring Progres</a>
        <a href="{{ route('evaluasi.index') }}" class="nav-item {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}">✅ Evaluasi Kegiatan</a>
        <div class="nav-section">Laporan</div>
        <a href="{{ route('laporan') }}" class="nav-item {{ request()->routeIs('laporan') ? 'active' : '' }}">📄 Laporan & Statistik</a>
        @if(Auth::user() && Auth::user()->role == 'admin')
        <div class="nav-section">Administrasi</div>
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">👥 Manajemen Pengguna</a>
        @endif
        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 16px 20px; border-top: 1px solid #30363d;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 32px; height: 32px; background: rgba(137,87,229,0.12); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <div style="flex:1;">
                    <div>{{ Auth::user()->name ?? 'User' }}</div>
                    <div style="font-size: 11px; color: #8b949e;">
                        @if(Auth::user()->role == 'admin') Admin
                        @elseif(Auth::user()->role == 'pimpinan') Pimpinan
                        @else Panitia @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #8b949e; cursor: pointer; font-size: 18px;">🚪</button>
                </form>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="topbar">
            <div>SiMoEv / <span style="color:#2f81f7;">@yield('title')</span></div>
            <div id="clock" style="font-family: monospace; color: #8b949e;"></div>
        </div>
        <div class="content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
    <script>
        setInterval(function() {
            var clock = document.getElementById('clock');
            if (clock) {
                clock.textContent = new Date().toLocaleTimeString('id-ID');
            }
        }, 1000);
    </script>
    @stack('scripts')
</body>
</html>