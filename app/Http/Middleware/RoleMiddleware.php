<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $roles)
    {
        // Not logged in → redirect to login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Convert "admin,superadmin" to array
        $allowedRoles = explode(',', $roles);

        // If the user does NOT have any allowed role → 403
        if (!in_array(Auth::user()->role, $allowedRoles)) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
