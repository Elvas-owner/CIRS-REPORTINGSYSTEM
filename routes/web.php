<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\GuestController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

// Super Admin
use App\Http\Controllers\SuperAdminController;


/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/
Route::view('/', 'landing')->name('landing');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');


/*
|--------------------------------------------------------------------------
| GUEST (NO LOGIN)
|--------------------------------------------------------------------------
*/
Route::prefix('guest')->name('guest.')->group(function () {
    Route::get('/dashboard', [GuestController::class, 'dashboard'])->name('dashboard');
    Route::get('/submit', [GuestController::class, 'submit'])->name('submit');
    Route::post('/report/store', [GuestController::class, 'store'])->name('report.store');
    Route::get('/track', [GuestController::class, 'track'])->name('track');

    Route::get('/reports/{report}/edit', [GuestController::class, 'edit'])->name('report.edit');
    Route::put('/reports/{report}', [GuestController::class, 'update'])->name('report.update');
    Route::delete('/reports/{report}', [GuestController::class, 'delete'])->name('report.delete');
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| NORMAL USERS (LOGGED IN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Submit Reports
    Route::view('/submit-report', 'submitreport')->name('submit.report');
    Route::post('/submit-report', [ReportController::class, 'store'])->name('report.store');

    // Reports
    Route::get('/reports/track', [ReportController::class, 'track'])->name('reports.track');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});


/*
|--------------------------------------------------------------------------
| ADMIN (role: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

        // Chart data
        Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])
            ->name('dashboard.chartData');

        // Reports
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
        Route::delete('/reports/{report}', [AdminReportController::class, 'destroy'])->name('reports.destroy');
        Route::put('/admin/reports/{report}/status', [ReportController::class, 'updateStatus'])
            ->name('admin.reports.updateStatus');
            
        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');

        // Profile (FINAL clean version)
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    });


/*
|--------------------------------------------------------------------------
| SUPER ADMIN (role: superadmin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard.page');

        // Admin Accounts
        Route::get('/admin-accounts', [SuperAdminController::class, 'adminAccounts'])->name('accounts');

        // Logs
        Route::get('/system-logs', [SuperAdminController::class, 'systemLogs'])->name('logs');

        // Settings
        Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');

        // View admin
        Route::get('/admin/{id}', [SuperAdminController::class, 'view'])->name('admin.view');

        // Suspend / Activate (form posts)
        Route::post('/admin/{id}/suspend', [SuperAdminController::class, 'suspend'])->name('admin.suspend');
        Route::post('/admin/{id}/activate', [SuperAdminController::class, 'activate'])->name('admin.activate');

        // AJAX Toggle Status (NEW)
        Route::post('/admin/{id}/toggle-status', [SuperAdminController::class, 'toggleStatus'])
            ->name('admin.toggleStatus');
    });


/*
|--------------------------------------------------------------------------
| EXPORT PDF
|--------------------------------------------------------------------------
*/
Route::get('/reports/export/pdf', [ReportController::class, 'exportPDF'])
    ->middleware('auth')
    ->name('reports.export.pdf');
