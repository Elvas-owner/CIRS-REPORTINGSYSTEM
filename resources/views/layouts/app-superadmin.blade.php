<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CIRS Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --cirs-primary: #1B1931;
            --cirs-bg: #F4F4F4;
            --cirs-sidebar-bg: #FFFFFF;
            --cirs-hover: #E4E9F2;
            --cirs-active: #D8DFEB;
        }

        body { background: var(--cirs-bg); margin: 0; }

        /* HEADER */
        .app-header {
            height: 64px;
            background: var(--cirs-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000;
        }

        .sidebar {
            width: 230px;
            background: var(--cirs-sidebar-bg);
            position: fixed;
            top: 64px; bottom: 0; left: 0;
            padding: 25px 15px;
            border-right: 1px solid #e5e7eb;
        }

        .sidebar .nav-link {
            padding: 10px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            color: #1B1931;
            font-size: 15px;
            transition: 0.2s;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .sidebar .nav-link:hover { background: var(--cirs-hover); }
        .sidebar .nav-link.active {
            background: var(--cirs-active);
            font-weight: 600;
        }

        .content-wrap {
            margin-left: 230px;
            margin-top: 80px;
            padding: 20px 35px;
        }
        .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--cirs-primary);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        }
        .section-title i {
            margin-right: 8px;
        }

        /* Table container */
        .log-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 32px;
        }

        /* Table style */
        .table th {
            background: #f8fafc;
            color: #6b7280;
            font-weight: 600;
            font-size: 14px;
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
        }
        .table td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f2f5;
        }

        /* Hover effect & active row */
        .admin-row:hover {
            background-color: #f8fafc;
            cursor: pointer;
        }

        /* Status badges - same as system logs */
        .status-success {
            background: #dcfce7;
            color: #065f46;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Action icons to match system logs */
        .action-icon {
            border: none;
            background: none;
            color: #6b7280;
            font-size: 20px;
            cursor: pointer;
            padding: 0 6px;
            transition: 0.2s;
        }
        .action-icon:hover {
            color: var(--cirs-primary);
            transform: scale(1.1);
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="app-header">
        <div class="d-flex align-items-center gap-3">
            <img src="/Images/cirslogo.png" width="40">
            <span class="fw-semibold fs-5">Community Infrastructure Reporting System</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-bell fs-5"></i>

            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle" style="width:28px;height:28px;background:#d1d5db;"></span>
                <span class="fw-semibold">{{ Auth::user()->name }}</span>
                <i class="bi bi-caret-down-fill"></i>
            </div>
        </div>
    </header>

        <!-- SIDEBAR -->
        <aside class="sidebar d-flex flex-column">

        <nav class="nav flex-column flex-grow-1">

            {{-- SUPERADMIN MENU --}}
            @if(Auth::user()->role === 'superadmin')

                <a class="nav-link {{ request()->routeIs('superadmin.dashboard*') ? 'active' : '' }}"
                    href="{{ route('superadmin.dashboard') }}">
                    <i class="bi bi-house-door"></i> Home
                </a>

                <a class="nav-link {{ request()->routeIs('superadmin.accounts') ? 'active' : '' }}"
                    href="{{ route('superadmin.accounts') }}">
                    <i class="bi bi-people"></i> Admin Accounts
                </a>

                <a class="nav-link {{ request()->routeIs('superadmin.logs') ? 'active' : '' }}"
                    href="{{ route('superadmin.logs') }}">
                    <i class="bi bi-graph-up"></i> System Logs
                </a>

                <a class="nav-link {{ request()->routeIs('superadmin.settings') ? 'active' : '' }}"
                    href="{{ route('superadmin.settings') }}">
                    <i class="bi bi-gear"></i> Settings
                </a>

            @endif


            {{-- ADMIN MENU --}}
            @if(Auth::user()->role === 'admin')

                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>

                <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}"
                    href="{{ route('admin.reports.index') }}">
                    <i class="bi bi-file-earmark-text"></i> Reports
                </a>

                <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people"></i> Users
                </a>

                <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
                    href="{{ route('admin.profile') }}">
                    <i class="bi bi-person"></i> Profile
                </a>

            @endif

        </nav>

        <!-- LOGOUT BUTTON FIXED AT BOTTOM -->
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="btn btn-outline-danger w-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </aside>



    <!-- PAGE CONTENT -->
    <main class="content-wrap">
        @yield('content')
    </main>

</body>
</html>
