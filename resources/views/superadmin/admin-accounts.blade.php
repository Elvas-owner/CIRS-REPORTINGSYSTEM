@extends('layouts.app-superadmin')

@section('title','Admin Accounts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="section-title">
        <i class="bi bi-people"></i> Admin Accounts
    </div>

    <!-- Search Bar -->
    <div style="width: 280px;">
        <input type="text" id="searchInput" class="form-control"
               placeholder="Search admin...">
    </div>
</div>

<!-- Table Container -->
<div class="log-table">
    <table class="table mb-0 align-middle" id="adminTable">
        <thead>
            <tr>
                <th>Admin ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($admins as $admin)
            <tr class="admin-row">
                <td>#A{{ str_pad($admin->id, 3, '0', STR_PAD_LEFT) }}</td>

                <td>{{ $admin->name }}</td>
                <td>{{ $admin->email }}</td>

                <!-- ROLE WITH ICON -->
                <td>
                    @php
                        $roles = [
                            'superadmin' => ['icon'=>'bi-shield-lock', 'label'=>'Super Admin'],
                            'admin'      => ['icon'=>'bi-person-badge', 'label'=>'Admin'],
                            'staff'      => ['icon'=>'bi-person', 'label'=>'Staff']
                        ];
                        $role = $roles[$admin->role] ?? ['icon'=>'bi-person','label'=>ucfirst($admin->role)];
                    @endphp

                    <i class="bi {{ $role['icon'] }} me-1"></i> {{ $role['label'] }}
                </td>

                <!-- STATUS -->
                <td>
                    @if ($admin->status === 'active')
                        <span class="status-success">Active</span>
                    @else
                        <span class="status-rejected">Suspended</span>
                    @endif
                </td>

                <!-- ACTIONS -->
                <td class="text-center text-nowrap">
                    <!-- View -->
                    <a href="{{ route('superadmin.admin.view', $admin->id) }}"
                       class="action-icon me-3" title="View">
                        <i class="bi bi-eye"></i>
                    </a>

                    <!-- Suspend / Activate -->
                    <button class="action-icon toggle-status-btn"
                            data-id="{{ $admin->id }}"
                            data-status="{{ $admin->status }}"
                            title="{{ $admin->status === 'active' ? 'Suspend' : 'Activate' }}">
                        <i class="bi {{ $admin->status == 'active' ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">No admin accounts found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- SUCCESS MESSAGE -->
<div id="alertMessage" 
     class="alert alert-success mt-3 d-none text-center fw-semibold">
</div>

@endsection

@section('scripts')
<script>
/* -------------------------------------------
   🔎 LIVE SEARCH FILTER
--------------------------------------------*/
document.getElementById("searchInput").addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll("#adminTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
    });
});

/* -------------------------------------------
   ⚡ AJAX SUSPEND / ACTIVATE (NO RELOAD)
--------------------------------------------*/
document.querySelectorAll(".toggle-status-btn").forEach(button => {
    button.addEventListener("click", async function () {

        let adminId = this.dataset.id;
        let currentStatus = this.dataset.status;
        let newStatus = currentStatus === "active" ? "suspended" : "active";

        // AJAX REQUEST
        let response = await fetch(`/superadmin/admin/${adminId}/toggle-status`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ status: newStatus })
        });

        let result = await response.json();

        if (result.success) {
            // Update Button Icon
            this.innerHTML = newStatus === "active" 
                ? '<i class="bi bi-pause-circle"></i>' 
                : '<i class="bi bi-play-circle"></i>';

            this.dataset.status = newStatus;

            // Update Status Badge
            let statusCell = this.closest("tr").querySelector("td:nth-child(5)");
            statusCell.innerHTML = newStatus === "active"
                ? '<span class="status-success">Active</span>'
                : '<span class="status-rejected">Suspended</span>';

            // Show Success Alert
            showSuccess(result.message);
        }
    });
});

/* -------------------------------------------
   🎉 SUCCESS MESSAGE
--------------------------------------------*/
function showSuccess(message) {
    let alertBox = document.getElementById("alertMessage");
    alertBox.textContent = message;
    alertBox.classList.remove("d-none");

    setTimeout(() => {
        alertBox.classList.add("d-none");
    }, 2000);
}
</script>
@endsection
