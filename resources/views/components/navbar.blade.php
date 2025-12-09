<nav class="bg-white shadow p-4 flex justify-between">
    <div class="font-bold text-lg">TiketPesawat</div>

    <div class="flex gap-4 items-center">
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
            <a href="{{ route('profile.edit') }}">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button>Logout</button>
            </form>
        @else
            <a href="/login">Login</a>
        @endauth
    </div>
</nav>
