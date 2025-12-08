<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        // If user is already logged in
        if (Auth::guard($guard)->check()) {

            $user = Auth::user();

            // SUPERADMIN
            if ($user->role === 'superadmin') {
                return redirect()->route('superadmin.dashboard');
            }

            // ADMIN
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // NORMAL USER
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
