<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: #0b2e4e;
            color: white;
            padding-top: 30px;
        }
        .sidebar a {
            color: #c8d6e5;
            display: block;
            padding: 12px 20px;
            margin: 4px 0;
            border-radius: 8px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #1e496b;
            color: white;
        }
        .content {
            margin-left: 260px;
            padding: 30px;
        }
        .navbar-custom {
            background: #0b2e4e;
        }
        .header-title {
            font-weight: bold;
            font-size: 26px;
        }
    </style>

</head>
<body>

<div class="sidebar">
    <h4 class="text-center">✈ Admin Panel</h4>
    <hr style="border-color:#4a6fa1;">

    <a href="{{ route('admin.dashboard') }}">
        <i class="fa fa-home me-2"></i> Dashboard
    </a>

    <a href="{{ route('admin.tiket.index') }}">
        <i class="fa fa-ticket me-2"></i> Kelola Tiket
    </a>

    <a href="{{ route('admin.logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit()">
        <i class="fa fa-sign-out-alt me-2"></i> Logout
    </a>

    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
