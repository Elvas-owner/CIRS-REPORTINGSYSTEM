<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Admin') - {{ config('app.name') }}</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
        --cirs-primary:#1B1931;
        --cirs-accent:#3454D1;
        --cirs-bg:#F5F6FA;
        --cirs-surface:#ffffff;
        --cirs-text-dark:#1f2937;
        --cirs-text-muted:#6b7280;
        --sidebar-width:240px;
    }

    body {
        background: var(--cirs-bg);
        padding-top: 70px;
        font-family: "Inter", sans-serif;
    }

    /* HEADER */
    .app-header {
        background: var(--cirs-primary);
        height: 70px;
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 2000;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .header-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
    }

    .header-profile:hover { opacity: 0.9; cursor: pointer; }

    /* SIDEBAR */
    .sidebar {
        position: fixed;
        top: 70px;
        left: 0;
        width: var(--sidebar-width);
        bottom: 0;
        background:#fff;
        border-right:1px solid #e5e7eb;
        padding: 1rem;
        overflow-y: auto;
    }

    .nav-link {
        color: var(--cirs-text-muted);
        font-weight: 500;
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nav-link:hover {
        background: #eef2ff;
        color: var(--cirs-accent);
    }

    .nav-link.active {
        background: var(--cirs-accent);
        color: #fff;
        font-weight: 600;
    }

    /* CONTENT WRAPPER */
    .content-wrap {
        margin-left: var(--sidebar-width);
        padding: 2rem;
    }

    /* DASHBOARD CARDS */
    .dashboard-card {
        background: var(--cirs-surface);
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        text-align: center;
        transition: .2s;
    }
    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }

    .dashboard-card .icon {
        font-size: 2rem;
        color: var(--cirs-accent);
        margin-bottom: 8px;
    }

    /* TABLE */
    table th {
        font-weight: 600;
        color: var(--cirs-text-muted);
        background:#f0f2f5 !important;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #eee;
    }
  </style>
</head>

<body>

<!-- HEADER -->
<header class="app-header">
  <div class="container-fluid d-flex justify-content-between align-items-center px-3">
      <div class="d-flex align-items-center gap-2">
          <img src="{{ asset('images/cirslogo.png') }}" width="40" height="40">
          <span class="header-title">Community Infrastructure Reporting System</span>
      </div>

      <div class="dropdown">
        <div class="d-flex align-items-center gap-2 text-white header-profile" data-bs-toggle="dropdown">
          <span class="rounded-circle d-flex align-items-center justify-content-center"
                style="width:34px;height:34px;background:#d1d5db;color:#1f2937;font-weight:600;">
            {{ strtoupper(substr(auth()->user()->first_name ?? 'A',0,1)) }}
          </span>
          <span class="fw-semibold">{{ auth()->user()->first_name }}</span>
          <i class="bi bi-caret-down-fill"></i>
        </div>

        <ul class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="{{ route('admin.profile') }}">
              <i class="bi bi-person me-2"></i>Profile
            </a>

            <a class="dropdown-item" href="{{ route('admin.users.index') }}">
              <i class="bi bi-people me-2"></i>Manage Users
            </a>

            <hr class="dropdown-divider">

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="dropdown-item text-danger">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
              </button>
            </form>
        </ul>
      </div>
  </div>
</header>

<!-- SIDEBAR -->
<aside class="sidebar">
    <nav class="nav flex-column gap-1">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">
           <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
           href="{{ route('admin.reports.index') }}">
           <i class="bi bi-file-earmark-text"></i> Manage Reports
        </a>

        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
           href="{{ route('admin.users.index') }}">
           <i class="bi bi-people"></i> Manage Users
        </a>

        <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
           href="{{ route('admin.profile') }}">
           <i class="bi bi-person"></i> Profile
        </a>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="content-wrap">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
