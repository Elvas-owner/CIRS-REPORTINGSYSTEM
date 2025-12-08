@extends('layouts.app-superadmin')

@section('title','Dashboard')

@section('content')

<style>
    /* Titles */
    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--cirs-primary);
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Overview Cards */
    .stats-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: .2s ease;
    }
    .stats-card:hover {
        background: #f9fafb;
    }

    .stats-icon {
        width: 48px;
        height: 48px;
        background: #eef2f7;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        color: var(--cirs-primary);
    }

    .stats-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--cirs-primary);
    }

    .stats-label {
        color: #6b7280;
        font-size: 14px;
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 12px;
        padding: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* Table styling */
    table thead th {
        background: #f8fafc;
        font-size: 14px;
        padding: 14px;
        color: #4b5563;
        border-bottom: 1px solid #e5e7eb;
    }

    table tbody td {
        padding: 14px;
        font-size: 14px;
        color: #374151;
    }

    table tbody tr:hover {
        background: #f3f4f6;
        cursor: pointer;
    }

    /* Status badges */
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-active {
        background: #dcfce7;
        color: #166534;
    }
    .status-suspended {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Action icons */
    .action-btn {
        color: #6b7280;
        margin: 0 6px;
        font-size: 17px;
        transition: .2s ease;
    }
    .action-btn:hover {
        color: var(--cirs-primary);
    }

    /* System log preview cards */
    .quick-log-card {
        background: #fff;
        padding: 14px 18px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        margin-right: 12px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: .2s ease;
    }
    .quick-log-card:hover {
        background: #f3f4f6;
    }

    /* Settings card row */
    .settings-card {
        background: white;
        padding: 18px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        margin-top: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        cursor: pointer;
        transition: .2s;
    }
    .settings-card:hover {
        background: #f9fafb;
    }
</style>



<!-- GREETING -->
<h4 class="fw-semibold mb-4" style="color: var(--cirs-primary)">
    Welcome back, Super Admin!
</h4>



<!-- SYSTEM OVERVIEW -->
<div class="section-title"><i class="bi bi-bar-chart"></i> System Overview</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div>
                <div class="stats-value">{{ $totalReports }}</div>
                <div class="stats-label">Total Reports</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-person-badge"></i>
            </div>
            <div>
                <div class="stats-value">{{ $activeAdmins }}</div>
                <div class="stats-label">Active Admins</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="stats-value">{{ $registeredUsers }}</div>
                <div class="stats-label">Registered Users</div>
            </div>
        </div>
    </div>

</div>



<!-- ADMIN MANAGEMENT -->
<div class="section-title"><i class="bi bi-person-lines-fill"></i> Admin Account Management</div>

<div class="table-card mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Admin ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($admins as $admin)
                <tr>
                    <td>#A{{ str_pad($admin->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ ucfirst($admin->role) }}</td>
                    <td>
                        <span class="status-badge status-{{ $admin->status }}">
                            {{ ucfirst($admin->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('superadmin.admin.view',$admin->id) }}" class="action-btn">
                            <i class="bi bi-eye"></i>
                        </a>

                        @if ($admin->status === 'active')
                        <form action="{{ route('superadmin.admin.suspend',$admin->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="action-btn border-0 bg-transparent">
                                <i class="bi bi-pause-circle"></i>
                            </button>
                        </form>
                        @else
                        <form action="{{ route('superadmin.admin.activate',$admin->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="action-btn border-0 bg-transparent">
                                <i class="bi bi-play-circle"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No admin accounts found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>



<!-- SYSTEM LOGS PREVIEW -->
<div class="section-title"><i class="bi bi-graph-up"></i> System Logs</div>

<div class="d-flex flex-wrap mb-4">
    <div class="quick-log-card">
        <i class="bi bi-box-arrow-in-right"></i> Login Attempts
    </div>

    <div class="quick-log-card">
        <i class="bi bi-pencil-square"></i> Report Edits
    </div>

    <div class="quick-log-card">
        <i class="bi bi-activity"></i> Admin Actions
    </div>
</div>



<!-- SETTINGS PREVIEW -->
<div class="section-title"><i class="bi bi-gear"></i> Settings</div>

<div class="settings-card">
    <i class="bi bi-person-gear me-2"></i> Role Permission  
    <br>
    <span class="text-muted">Manage admin roles and access levels</span>
</div>

@endsection
