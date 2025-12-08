<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CIRS - Guest</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS (same as user dashboard) -->
    <link rel="stylesheet" href="{{ asset('CSS/Home.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/SubmitReport.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/TrackReport.css') }}">
</head>

<body>

<!-- HEADER -->
<header class="app-header py-3">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('Images/cirslogo.png') }}" alt="CIRS Logo" width="40">
            <span class="fw-semibold">Community Infrastructure Reporting System</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle" 
                  style="width:28px;height:28px;background:#d1d5db;"></span>
            <span class="fw-semibold">Guest</span>
        </div>

    </div>
</header>

<div class="container-fluid px-0">
    <div class="row g-0" style="margin-top:64px;">

        <!-- SIDEBAR -->
        <aside class="sidebar p-3">
            <nav class="nav flex-column gap-1 flex-grow-1">

                <a class="nav-link {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}"
                href="{{ route('guest.dashboard') }}">
                    <i class="bi bi-house-door"></i> Home
                </a>

                <a class="nav-link {{ request()->routeIs('guest.submit') ? 'active' : '' }}"
                href="{{ route('guest.submit') }}">
                    <i class="bi bi-upload"></i> Submit Report
                </a>

                <a class="nav-link {{ request()->routeIs('guest.track') ? 'active' : '' }}"
                href="{{ route('guest.track') }}">
                    <i class="bi bi-bar-chart"></i> Track Report
                </a>
            </nav>

            <a class="nav-link logout mt-auto" href="{{ url('/') }}">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="content-wrap">
            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
