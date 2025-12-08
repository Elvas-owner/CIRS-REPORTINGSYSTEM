<header class="app-header py-3">
  <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

    <!-- Logo + Title -->
    <div class="d-flex align-items-center gap-2 brand-container">
      <img src="{{ asset('Images/cirslogo.png') }}" alt="CIRS Logo" width="40" height="40">
      <span class="fw-semibold brand-text">Community Infrastructure Reporting System</span>
    </div>

    @auth
    <!-- PROFILE DROPDOWN -->
    <div class="profile-dropdown" id="profileDropdown">
      <div class="d-flex align-items-center gap-2 profile-info">
        <span class="rounded-circle profile-avatar d-flex align-items-center justify-content-center">
          {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
        </span>
        <span class="fw-semibold profile-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
        <i class="bi bi-caret-down-fill"></i>
      </div>

      <!-- DROPDOWN MENU -->
      <div class="dropdown-menu" id="dropdownMenu">
        <a class="dropdown-item" href="{{ route('profile.edit') }}">
          <i class="bi bi-person me-2"></i> Profile
        </a>

        <a class="dropdown-item" href="#">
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

<script>
document.addEventListener("DOMContentLoaded", function () {
    const dropdown = document.getElementById("profileDropdown");
    const menu = document.getElementById("dropdownMenu");

    if (dropdown) {
        dropdown.addEventListener("click", function (e) {
            e.stopPropagation();
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        });
    }

    document.addEventListener("click", () => {
        menu.style.display = "none";
    });
});
</script>
