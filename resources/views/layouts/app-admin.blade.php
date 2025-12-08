<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --cirs-primary: #1B1931;
            --cirs-bg: #F4F4F4;
            --cirs-sidebar-bg: #FFFFFF;
            --cirs-hover: #E7ECF4;
            --cirs-active: #D8DFEB;
        }

        body {
            background: var(--cirs-bg);
            margin: 0;
        }

        /* HEADER */
        .app-header {
            height: 64px;
            background: var(--cirs-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            background: var(--cirs-sidebar-bg);
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
        }

        .sidebar .nav-link {
            padding: 10px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            color: #1B1931;
            font-size: 15px;
            transition: 0.2s;
            margin-bottom: 6px;
        }

        .sidebar .nav-link:hover {
            background: var(--cirs-hover);
        }

        .sidebar .nav-link.active {
            background: var(--cirs-active);
            font-weight: 600;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.15rem;
        }

        /* LOGOUT BUTTON AT BOTTOM */
        .logout-container {
            margin-top: auto;
            padding-top: 15px;
        }

        .logout-btn {
            color: #B91C1C;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #FDE8E8;
        }

        /* PAGE CONTENT */
        .content-wrap {
            margin-left: 230px;
            margin-top: 80px;
            padding: 20px 35px;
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
                <span class="rounded-circle" style="width:28px; height:28px; background:#d1d5db;"></span>
                <span class="fw-semibold">{{ Auth::user()->name }}</span>
                <i class="bi bi-caret-down-fill"></i>
            </div>
        </div>
    </header>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <nav class="nav flex-column">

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
        </nav>

        <!-- LOGOUT (BOTTOM) -->
        <div class="logout-container">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link logout-btn border-0 bg-transparent text-start w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- PAGE CONTENT -->
    <main class="content-wrap">
        @yield('content')
    </main>

</body>
</html>
