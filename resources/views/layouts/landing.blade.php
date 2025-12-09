<!DOCTYPE html>
<html>
<head>
    <title>Traveloka Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: #f4f7fb;">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">✈️ LutsalAirlines</a>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.pesanan') }}">Pesanan Saya</a>
                    </li>
                    <li class="nav-item">
                        <form action="/logout" method="POST">@csrf
                            <button class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="btn btn-primary" href="/login">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <div>
        @yield('content')
    </div>

</body>
</html>
