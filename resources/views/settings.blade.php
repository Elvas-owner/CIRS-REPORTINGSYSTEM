<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIRS - Settings</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS (reuse TrackReport style for consistency) -->
    <link rel="stylesheet" href="{{ asset('CSS/UserProfile.css') }}">
</head>

<body>
<header class="app-header py-3">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

        <!-- Brand -->
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('Images/cirslogo.png') }}" width="40" height="40">
            <span class="fw-semibold">Community Infrastructure Reporting System</span>
        </div>

        <!-- Profile Dropdown -->
        <div class="profile-dropdown" id="profileDropdown">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle profile-avatar d-flex align-items-center justify-content-center"
                      style="width:28px;height:28px;background:#d1d5db;color:#6b7280;font-weight:600;">
                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
                </span>
                <span class="fw-semibold">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                <i class="bi bi-caret-down-fill"></i>
            </div>

            <div class="dropdown-menu" id="dropdownMenu">
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person me-2"></i> Profile
                </a>

                <a class="dropdown-item" href="{{ route('settings') }}">
                    <i class="bi bi-gear me-2"></i> Settings
                </a>

                <div class="dropdown-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>


<div class="container-fluid px-0">
    <div class="row g-0" style="margin-top:64px;">

        <!-- Sidebar -->
        <aside class="sidebar p-3">
            <nav class="nav flex-column gap-1 flex-grow-1">

                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>

                <a class="nav-link" href="{{ route('submit.report') }}">
                    <i class="bi bi-upload"></i> Submit Report
                </a>

                <a class="nav-link" href="{{ route('reports.track') }}">
                    <i class="bi bi-bar-chart"></i> Track Report
                </a>

                <a class="nav-link" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person"></i> Profile
                </a>

                <a class="nav-link active" href="{{ route('settings') }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="nav-link logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </aside>



        <!-- Main Content -->
        <main class="content-wrap" style="margin-left:230px;">
            <div class="container-fluid profile-panel">

                <h5 class="mb-3">Settings</h5>
                <p class="text-muted mb-4">Manage your preferences and system options</p>

                <!-- Notification Settings -->
                <h6 class="mb-3">Notifications</h6>
                <div class="setting-card mb-4 p-3 border rounded">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifEmail">
                        <label class="form-check-label" for="notifEmail">
                            Receive Email Notifications
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifSMS">
                        <label class="form-check-label" for="notifSMS">
                            Receive SMS Alerts
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notifStatus">
                        <label class="form-check-label" for="notifStatus">
                            Report Status Updates
                        </label>
                    </div>
                </div>

                <!-- Theme Settings -->
                <h6 class="mb-3">Appearance</h6>
                <div class="setting-card mb-4 p-3 border rounded">
                    <label class="form-label">Theme Mode</label>

                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme" id="themeLight">
                            <label class="form-check-label" for="themeLight">Light Mode</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="theme" id="themeDark">
                            <label class="form-check-label" for="themeDark">Dark Mode</label>
                        </div>
                    </div>
                </div>

                <!-- Privacy -->
                <h6 class="mb-3">Privacy</h6>
                <div class="setting-card mb-4 p-3 border rounded">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="locationToggle">
                        <label class="form-check-label" for="locationToggle">
                            Allow Automatic Location Detection
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="analyticsToggle">
                        <label class="form-check-label" for="analyticsToggle">
                            Allow anonymous usage analytics
                        </label>
                    </div>
                </div>

                <!-- Save Button -->
                <button class="btn btn-primary px-4">Save Settings</button>

            </div>
        </main>

    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // SAME dropdown behavior as your other pages
    document.getElementById("profileDropdown").addEventListener("click", function (e) {
        e.stopPropagation();
        document.getElementById("dropdownMenu").style.display =
            document.getElementById("dropdownMenu").style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function () {
        document.getElementById("dropdownMenu").style.display = "none";
    });
</script>

</body>
</html>
