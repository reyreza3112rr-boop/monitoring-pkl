<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Monitoring Karyawan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            min-width: 220px;
            max-width: 220px;
            background: #0d6efd;
            color: white;
            min-height: 100vh;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
        }
        .content {
            padding: 20px;
            width: 100%;
        }
        .topbar {
            background: white;
            padding: 10px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar Kiri -->
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center mb-4">Monitoring Karyawan</h4>
        <ul class="nav nav-pills flex-column">
            @auth
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            </li>
            @if(Auth::user()->role == 'admin')
            <li class="nav-item">
                <a href="{{ route('departemen.index') }}" class="nav-link {{ request()->is('departemen*') ? 'active' : '' }}">Departemen</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->is('karyawan*') ? 'active' : '' }}">Karyawan</a>
            </li>
            @endif
            <li class="nav-item">
                <a href="{{ route('log.index') }}" class="nav-link {{ request()->is('log*') ? 'active' : '' }}">Log Keluar Masuk</a>
            </li>
            @endauth
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="content flex-grow-1">
        <!-- Topbar -->
        <div class="topbar mb-3">
            <span>@yield('title', 'Dashboard')</span>
            <div>
                @auth
                <span class="me-3">{{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-sm btn-outline-danger">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @endauth
            </div>
        </div>

        <!-- Main Content -->
        <div>
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>