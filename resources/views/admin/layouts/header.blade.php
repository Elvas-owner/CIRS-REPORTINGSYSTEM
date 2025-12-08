<header class="app-header py-3">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between" style="height: 100%;">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/cirslogo.png') }}" alt="CIRS Logo" width="40" height="40">
            <span class="fw-semibold">Community Infrastructure Reporting System</span>
        </div>
        <div class="profile-dropdown" id="profileDropdown">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle d-flex align-items-center justify-content-center" 
                      style="width:28px;height:28px;background:#d1d5db;color:#6b7280;font-weight:600;">
                    {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}
                </span>
                <span id="headerUsername" class="fw-semibold">
                    {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                </span>
                <i class="bi bi-caret-down-fill" style="font-size:.8rem;color:#fff;"></i>
            </div>
            <div class="dropdown-menu" id="dropdownMenu" style="display: none; position: absolute; right: 0; background: white; min-width: 180px;">
                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                    <i class="bi bi-person me-2"></i>Profile
                </a>
                <a class="dropdown-item" href="#">
                    <i class="bi bi-gear me-2"></i>Settings
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger" style="background: none; border: none; width: 100%; text-align: left;">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>