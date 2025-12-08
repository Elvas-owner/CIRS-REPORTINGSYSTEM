<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function dashboard(): View
    {
        $total = Report::count();
        $pending = Report::where('status', 'pending')->count();
        $inProgress = Report::where('status', 'in_progress')->count();
        $resolved = Report::whereIn('status', ['completed', 'resolved'])->count();

        $usersCount = User::where('role', '<>', 'admin')->count();
        $recentReports = Report::latest()->take(5)->get();
        $recentUsers = User::where('role', '<>', 'admin')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'total', 'pending', 'inProgress', 'resolved',
            'usersCount', 'recentReports', 'recentUsers'
        ));
    }

    public function getChartData()
    {
        return response()->json([
            'pending' => Report::where('status', 'pending')->count(),
            'in_progress' => Report::where('status', 'in_progress')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'reports_per_day' => Report::selectRaw('DATE(created_at) as date, COUNT(*) as total')
                ->groupBy('date')->orderBy('date', 'ASC')->get(),
        ]);
    }

    public function toggleStatus($id, Request $request)
    {
        $admin = User::findOrFail($id);
        $admin->status = $request->status;
        $admin->save();

        return response()->json([
            'success' => true,
            'message' => "Admin status updated to '{$request->status}'.",
        ]);
    }

    /* ------------------------------
       📌 ADMIN PROFILE
    ------------------------------*/
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'username'   => 'required|string|max:255|unique:users,username,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password'     => 'nullable|min:6|confirmed',
        ]);

        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->email      = $request->email;
        $user->username   = $request->username;

        if ($request->filled('current_password')) {
            if (!\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Incorrect current password.']);
            }
            $user->password = bcrypt($request->new_password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}
