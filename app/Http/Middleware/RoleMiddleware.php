<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // cek role sesuai string
        if (Auth::user()->role !== $role) {
            abort(403, 'User does not have the right roles.');
        }

        return $next($request);
    }
}
