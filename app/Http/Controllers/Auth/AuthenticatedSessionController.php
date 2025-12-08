<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show login form
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Validate & authenticate credentials
        $request->authenticate();

        // Regenerate session to prevent fixation
        $request->session()->regenerate();

        // Update login timestamp
        auth()->user()->update([
            'last_login_at' => now(),
        ]);

        $user = auth()->user();

        // SUPERADMIN ROLE
        if ($user->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }

        // ADMIN ROLE
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // DEFAULT: NORMAL USER
        return redirect()->route('dashboard');
    }

    /**
     * Logout user
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
