<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();

        // Show reports from: YOU + GUESTS ONLY
        $latestReports = Report::whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        // Count total of: YOU + GUEST
        $total = Report::whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->count();

        $pending = Report::where(function ($q) use ($user) {
                $q->whereNull('user_id')->orWhere('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->count();

        $progress = Report::where(function ($q) use ($user) {
                $q->whereNull('user_id')->orWhere('user_id', $user->id);
            })
            ->where('status', 'in_progress')
            ->count();

        $completed = Report::where(function ($q) use ($user) {
                $q->whereNull('user_id')->orWhere('user_id', $user->id);
            })
            ->where('status', 'completed')
            ->count();

        return view('dashboard', compact(
            'latestReports',
            'total',
            'pending',
            'progress',
            'completed'
        ));
    }
}
