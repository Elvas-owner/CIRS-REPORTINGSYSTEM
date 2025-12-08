@extends('layouts.app-admin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    /* STATUS BADGE BASE */
    .status-badge {
        padding: 6px 14px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    /* STATUS COLORS */
    .status-pending {
        background-color: #FFE8A3;
        color: #946200;
    }

    .status-progress {
        background-color: #B6E2FF;
        color: #005A8C;
    }

    .status-resolved {
        background-color: #C8F7C5;
        color: #0A6B18;
    }
</style>

<div class="container-fluid">

    <!-- PAGE TITLE -->
    <h3 class="fw-semibold mb-3" style="color: var(--cirs-primary);">Dashboard Overview</h3>

    <!-- STAT CARDS -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card p-4 shadow-sm stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $total }}</h4>
                        <p class="text-muted small mb-0">Total Reports</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $pending }}</h4>
                        <p class="text-muted small mb-0">Pending</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $inProgress }}</h4>
                        <p class="text-muted small mb-0">In Progress</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-box me-3">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $resolved }}</h4>
                        <p class="text-muted small mb-0">Resolved</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- USER ACTIVITY -->
    <h5 class="fw-semibold mb-3" style="color: var(--cirs-primary);">User Activity</h5>

    <div class="card p-3 shadow-sm mb-4 d-flex align-items-center" style="max-width: 350px;">
        <i class="bi bi-people-fill me-3" style="font-size: 1.6rem; color: var(--cirs-primary);"></i>
        <div>
            <h5 class="fw-bold mb-0">{{ $usersCount }}</h5>
            <span class="text-muted small">Registered Users</span>
        </div>
    </div>

    <!-- RECENT REPORTS -->
    <h5 class="fw-semibold mb-3" style="color: var(--cirs-primary);">Recent Reports</h5>

    <div class="card p-3 shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentReports as $r)
                    <tr>
                        <td>#{{ $r->id }}</td>
                        <td class="fw-semibold">{{ $r->title }}</td>
                        <td>{{ $r->location }}</td>

                        <td>
                          <span class="status-badge 
                              {{ 
                                  $r->status == 'pending' ? 'status-pending' :
                                  ($r->status == 'in_progress' ? 'status-progress' : 'status-resolved') 
                              }}">
                              {{ ucwords(str_replace('_',' ', $r->status)) }}
                          </span>
                        </td>

                        <td>{{ $r->created_at->format('M d, Y') }}</td>

                        <td class="text-center">
                            <a href="{{ route('admin.reports.show', $r) }}" class="text-secondary">
                                <i class="bi bi-eye fs-5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No reports found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- REGISTERED USERS -->
    <h5 class="fw-semibold mb-3" style="color: var(--cirs-primary);">Registered Users</h5>

    <div class="card p-3 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Date Registered</th>
                        <th>Last Login</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentUsers as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->first_name }} {{ $u->last_name }}</td>
                        <td>{{ $u->created_at->format('M d, Y') }}</td>
                        <td>{{ optional($u->last_login)->format('M d, Y h:i A') ?? '-' }}</td>
                        <td>{{ $u->email }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted">No registered users found.</td></tr>
                    @endforelse
                </tbody>
            
            </table>
        </div>
    </div>

</div>

@endsection
