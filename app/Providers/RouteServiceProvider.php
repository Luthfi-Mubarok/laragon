<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Usually the dashboard or homepage.
     *
     * @var string
     */
    // Ganti definisi HOME di sini menjadi fungsi
    public const HOME = '/'; // Ganti agar defaultnya ke halaman utama

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    // TAMBAHKAN FUNGSI INI
    public static function customRedirect(Request $request)
    {
        // Periksa apakah pengguna sudah login
        if (auth()->check()) {
            // Dapatkan role pengguna
            $role = auth()->user()->role; 

            // Logika pengalihan berdasarkan role
            if ($role === 'admin') {
                return '/admin/dashboard'; // Arahkan admin ke dashboard admin
            }
            // Pengalihan default untuk pelanggan atau role lainnya
            return '/'; // Arahkan pelanggan ke halaman utama (frontend)
        }
        
        // Default jika belum login
        return '/';
    }
}