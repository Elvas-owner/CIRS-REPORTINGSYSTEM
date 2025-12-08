<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIRS - User Profile</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('CSS/UserProfile.css') }}">
</head>

<body>
<header class="app-header py-3">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

        <!-- EXACT SAME BRAND AREA -->
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('Images/cirslogo.png') }}" width="40" height="40">
            <span class="fw-semibold">Community Infrastructure Reporting System</span>
        </div>

        <!-- EXACT SAME PROFILE DROPDOWN -->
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

                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>

<!-- =========================
         MAIN LAYOUT
========================= -->
<div class="container-fluid px-0">
    <div class="row g-0" style="margin-top:64px;">

        <!-- ========== SIDEBAR ========== -->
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

                <a class="nav-link active" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person"></i> Profile
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="nav-link logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </aside>



        <!-- ========== CONTENT ========== -->
        <main class="content-wrap" style="margin-left:230px;">
            <div class="container-fluid profile-panel">

                <h5 class="mb-3">Welcome back, {{ Auth::user()->first_name }}!</h5>
                <p class="text-muted mb-4">Manage your profile and settings</p>

                <!-- =========================
                     PROFILE FORM
                ========================= -->
                <h6 class="mb-4">Profile Information</h6>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ Auth::user()->email }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" name="mobile" class="form-control"
                                   value="{{ Auth::user()->mobile ?? '' }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Preferred Language</label>
                            <select name="language" class="form-select">
                                <option value="English">English</option>
                                <option value="Tagalog">Tagalog</option>
                                <option value="Bisaya">Bisaya</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="mb-4 mt-4">Change Password</h6>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="new_password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mb-4">
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        <button type="reset" class="btn btn-outline-secondary px-4">Reset Form</button>
                    </div>
                </form>



                <!-- =========================
                     REPORT SUMMARY CARDS
                ========================= -->
                <h6 class="mb-4 mt-4">Report Summary</h6>

                <div class="summary-row">
                    <div class="summary-card submitted">
                        <div class="summary-value">{{ $submitted ?? 0 }}</div>
                        <div class="small">Reports Submitted</div>
                    </div>

                    <div class="summary-card completed">
                        <div class="summary-value">{{ $completed ?? 0 }}</div>
                        <div class="small">Completed</div>
                    </div>

                    <div class="summary-card inprogress">
                        <div class="summary-value">{{ $inProgress ?? 0 }}</div>
                        <div class="small">In Progress</div>
                    </div>

                    <div class="summary-card pending">
                        <div class="summary-value">{{ $pending ?? 0 }}</div>
                        <div class="small">Pending</div>
                    </div>
                </div>

            </div>
        </main>

    </div>
</div>



<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Profile dropdown toggle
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
