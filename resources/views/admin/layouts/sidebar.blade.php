<aside class="sidebar p-3">
    <nav class="nav flex-column gap-1">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
           href="{{ route('admin.dashboard') }}">
            <i class="bi bi-house-door"></i> Dashboard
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