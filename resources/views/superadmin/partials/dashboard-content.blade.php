<div class="container-fluid">
    <div class="mb-3 greeting" style="font-weight: 600;">Welcome back, Super Admin!</div>

    <!-- System Overview Cards -->
    <div class="section-title"><i class="bi bi-bar-chart"></i> System Overview</div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-box">
                <span class="icon"><i class="bi bi-file-earmark-text"></i></span>
                <span class="value">3</span>
                <span class="label">Total Reports</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box">
                <span class="icon"><i class="bi bi-person-badge"></i></span>
                <span class="value">2</span>
                <span class="label">Active Admins</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-box">
                <span class="icon"><i class="bi bi-person"></i></span>
                <span class="value">4</span>
                <span class="label">Registered Users</span>
            </div>
        </div>
    </div>

    <!-- Admin Table -->
    <div class="section-title"><i class="bi bi-person-lines-fill"></i> Admin Account Management</div>
    <div class="table-responsive mb-4">
        <table class="table align-middle">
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
                <tr>
                    <td>#A001</td>
                    <td>Trexie Loui</td>
                    <td>trexia@gmail.com</td>
                    <td>Admin</td>
                    <td><span class="status-active">Active</span></td>
                    <td class="text-center">
                        <a href="#" class="text-secondary"><i class="bi bi-eye"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-pause-circle"></i></a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- System Logs -->
    <div class="section-title"><i class="bi bi-graph-up"></i> System Logs</div>
    <div class="d-flex flex-wrap mb-4">
        <div class="system-log-card"><i class="bi bi-box-arrow-in-right"></i> Login Attempts</div>
        <div class="system-log-card"><i class="bi bi-pencil-square"></i> Report Edits</div>
        <div class="system-log-card"><i class="bi bi-activity"></i> Admin Actions</div>
    </div>

    <!-- Settings -->
    <div class="section-title"><i class="bi bi-gear"></i> Settings</div>
    <div class="settings-card">
        <i class="bi bi-person-gear"></i> Role Permission<br>
        <span class="text-muted">Manage admin roles and access levels</span>
    </div>
</div>
