<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show profile edit page.
     */
    public function edit()
    {
        $user = Auth::user();

        // REAL REPORT COUNTS
        $submitted  = Report::where('user_id', $user->id)->count();
        $completed  = Report::where('user_id', $user->id)->where('status', 'completed')->count();
        $inProgress = Report::where('user_id', $user->id)->where('status', 'in_progress')->count();
        $pending    = Report::where('user_id', $user->id)->where('status', 'pending')->count();

        return view('userprofile', compact(
            'user',
            'submitted',
            'completed',
            'inProgress',
            'pending'
        ));
    }

    /**
     * Update profile details.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate basic info
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // Split "Full Name" into first & last
        $parts = preg_split('/\s+/', trim($request->name), 2);
        $user->first_name = $parts[0] ?? $user->first_name;
        $user->last_name  = $parts[1] ?? $user->last_name;

        // Update email
        $user->email = $request->email;

        // Optional fields
        $user->mobile = $request->mobile ?? $user->mobile;
        $user->language = $request->language ?? $user->language;

        // Handle password change if current password is provided
        if ($request->filled('current_password')) {

            // Verify old password
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Incorrect current password.']);
            }

            // Validate new password
            $request->validate([
                'new_password' => 'required|confirmed|min:6'
            ]);

            // Save new password
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
