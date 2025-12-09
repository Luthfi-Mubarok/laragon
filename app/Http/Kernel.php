<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // ... kode di atas tetap sama ...

    /**
     * The application's route middleware aliases.
     *
     * Aliases may be used instead of class names to conveniently assign
     * middleware to routes and groups.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        // ... middleware bawaan Laravel ...
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \App\Http\Middleware\RequirePassword::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,


        // PASTIKAN ANDA MEMILIKI BARIS INI (ASUMSI NAMA CLASS MIDDLWARE ANDA ADALAH CheckUserRole)
        'role' => \App\Http\Middleware\RoleMiddleware::class,
 
        // JIKA NAMA FILE MIDDELWARE ANDA BERBEDA, GANTI CheckUserRole SESUAI NAMA FILENYA!
    ];
}