<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CIRS - Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Your external CSS -->
  <link rel="stylesheet" href="{{ asset('CSS/Home.css') }}">
</head>

<body>

<!-- HEADER -->
<header class="app-header py-3">
  <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

    <div class="d-flex align-items-center gap-2">
      <img src="{{ asset('Images/cirslogo.png') }}" alt="CIRS Logo" width="40" height="40">
      <span class="fw-semibold">Community Infrastructure Reporting System</span>
    </div>

    @auth
    <div class="profile-dropdown" id="profileDropdown">
      <div class="d-flex align-items-center gap-2">
        <span class="rounded-circle d-flex align-items-center justify-content-center"
              style="width:28px;height:28px;background:#d1d5db;color:#6b7280;font-weight:600;">
          {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
        </span>
        <span id="headerUsername" class="fw-semibold">
          {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
        </span>
        <i class="bi bi-caret-down-fill"></i>
      </div>

      <div class="dropdown-menu" id="dropdownMenu" style="display: none;">
        <a class="dropdown-item" href="{{ route('profile.edit') }}">
          <i class="bi bi-person me-2"></i> Profile
        </a>

        <a class="dropdown-item" href="{{ route('settings') }}">
          <i class="bi bi-gear me-2"></i> Settings
        </a>

        <div class="dropdown-divider"></div>

        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
          @csrf
          <a class="dropdown-item text-danger" href="#"
             onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
          </a>
        </form>
      </div>
    </div>
    @endauth

  </div>
</header>

<div class="container-fluid px-0">
  <div class="row g-0" style="margin-top:64px;">

    <!-- SIDEBAR -->
    <aside class="sidebar p-3">
      <nav class="nav flex-column gap-1 flex-grow-1">

        <a class="nav-link active" href="{{ route('dashboard') }}">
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

      </nav>

      <form method="POST" action="{{ route('logout') }}" id="sidebarLogoutForm">
        @csrf
        <a class="nav-link logout mt-auto" href="#"
           onclick="event.preventDefault(); document.getElementById('sidebarLogoutForm').submit();">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="content-wrap" style="margin-left:230px;">
      <div class="container-fluid">

        <!-- WELCOME BANNER -->
        <div class="welcome-banner mb-4">
          <h2 class="greeting">
            Hi, <span id="bannerName">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
          </h2>
          <p>Thanks for helping improve your community!</p>
        </div>

        <!-- DASHBOARD CARDS -->
        <div class="row g-3 mb-4">

          <div class="col-md-3">
            <div class="dashboard-card">
              <span class="icon"><i class="bi bi-file-earmark-text"></i></span>
              <span class="stat">{{ $total }}</span>
              <span class="label">Total Reports</span>
            </div>
          </div>

          <div class="col-md-3">
            <div class="dashboard-card">
              <span class="icon"><i class="bi bi-hourglass-split"></i></span>
              <span class="stat">{{ $pending }}</span>
              <span class="label">Pending</span>
            </div>
          </div>

          <div class="col-md-3">
            <div class="dashboard-card">
              <span class="icon"><i class="bi bi-clock-history"></i></span>
              <span class="stat">{{ $progress }}</span>
              <span class="label">In Progress</span>
            </div>
          </div>

          <div class="col-md-3">
            <div class="dashboard-card">
              <span class="icon"><i class="bi bi-check-circle"></i></span>
              <span class="stat">{{ $completed }}</span>
              <span class="label">Completed</span>
            </div>
          </div>

        </div>

        <!-- REPORTS TABLE -->
        <div class="table-responsive mb-4">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Report ID</th>
                <th>Title</th>
                <th>Location</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>

            <tbody id="reportTableBody">
              @forelse($latestReports as $report)
              <tr>
                <td>#{{ str_pad($report->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td>
                    {{ $report->title }}

                    <!-- WHO SUBMITTED THE REPORT -->
                    @if($report->user_id === Auth::id())
                        <span class="badge bg-primary ms-2">You</span>
                    @elseif($report->user_id === null)
                        <span class="badge bg-secondary ms-2">Guest</span>
                    @else
                        <span class="badge bg-dark ms-2">Other User</span>
                    @endif
                </td>
                <td>{{ $report->location }}</td>

                <td>
                  <span class="badge 
                    @if($report->status == 'pending') bg-warning 
                    @elseif($report->status == 'in_progress') bg-info 
                    @elseif($report->status == 'completed') bg-success 
                    @else bg-secondary @endif">
                    {{
                      $report->status === 'in_progress' ? 'In Progress' :
                      ($report->status === 'completed' ? 'Completed' :
                      ucfirst($report->status))
                    }}
                  </span>
                </td>

                <td>{{ $report->created_at->format('M d, Y') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">
                  No reports yet.
                  <a href="{{ route('submit.report') }}">Submit your first report!</a>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>
    </main>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const profileDropdown = document.getElementById('profileDropdown');
  const dropdownMenu = document.getElementById('dropdownMenu');

  if (profileDropdown) {
    profileDropdown.addEventListener('click', function (e) {
      e.stopPropagation();
      dropdownMenu.style.display =
        dropdownMenu.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', function () {
      dropdownMenu.style.display = 'none';
    });
  }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
