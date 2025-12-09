<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f8f9fa; }
        .sidebar { height: 100vh; background: #0d6efd; color: white; }
        .sidebar a { color: white; padding: 10px; display: block; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <h4>ADMIN</h4>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.tiket.index') }}">Data Tiket</a>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Logout
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
        </form>
    </div>

    <!-- CONTENT -->
    <div class="p-4 flex-fill">
        @yield('content')
    </div>

</div>

</body>
</html>
