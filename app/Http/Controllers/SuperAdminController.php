<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;

// Prevents crash if models do not exist yet
use Illuminate\Support\Facades\Schema;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $totalReports = Report::count();

        $activeAdmins = User::where('role', 'admin')
            ->where('status', 'active')
            ->count();

        $registeredUsers = User::where('role', 'user')->count();

        $admins = User::where('role', 'admin')->get();

        return view('superadmin.dashboard', compact(
            'totalReports',
            'activeAdmins',
            'registeredUsers',
            'admins'
        ));
    }


    /* ------------------------------
        ADMIN DETAILS
    -------------------------------*/
    public function view($id)
    {
        $admin = User::findOrFail($id);
        return view('superadmin.admin-view', compact('admin'));
    }

    public function suspend($id)
    {
        $admin = User::findOrFail($id);
        $admin->status = 'suspended';
        $admin->save();

        return back()->with('success', 'Admin suspended successfully');
    }

    public function activate($id)
    {
        $admin = User::findOrFail($id);
        $admin->status = 'active';
        $admin->save();

        return back()->with('success', 'Admin activated successfully');
    }


    /* ------------------------------
        ADMIN ACCOUNTS PAGE
    -------------------------------*/
    public function adminAccounts()
    {
        $admins = User::where('role', 'admin')->get();
        return view('superadmin.admin-accounts', compact('admins'));
    }


    /* ------------------------------
        SYSTEM LOGS PAGE
        (SAFE EVEN WITHOUT MODELS)
    -------------------------------*/
    public function systemLogs()
    {
        // DEFAULT EMPTY VALUES
        $loginLogs      = [];
        $reportLogs     = [];
        $adminActions   = [];

        // If the tables exist, load them
        if (Schema::hasTable('login_logs')) {
            $loginLogs = \DB::table('login_logs')->latest()->get();
        }

        if (Schema::hasTable('report_edit_logs')) {
            $reportLogs = \DB::table('report_edit_logs')->latest()->get();
        }

        if (Schema::hasTable('admin_action_logs')) {
            $adminActions = \DB::table('admin_action_logs')->latest()->get();
        }

        return view('superadmin.system-logs', compact('loginLogs', 'reportLogs', 'adminActions'));
    }


    /* ------------------------------
        SETTINGS PAGE
        (SAFE EVEN WITHOUT ROLES TABLE)
    -------------------------------*/
    public function settings()
    {
        $roles = [];
        $permissions = [];

        if (Schema::hasTable('roles')) {
            $roles = \DB::table('roles')->get();
        }

        if (Schema::hasTable('permissions')) {
            $permissions = \DB::table('permissions')->get();
        }

        return view('superadmin.settings', compact('roles', 'permissions'));
    }
}
