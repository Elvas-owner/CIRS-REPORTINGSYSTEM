@extends('layouts.app-superadmin')

@section('title', 'System Logs')

@section('content')

<style>
/* --- your full CSS preserved exactly --- */
:root {
    --cirs-primary: #1B1931;
    --cirs-bg: #F4F4F4;
    --cirs-surface: #ffffff;
    --cirs-muted: #6c757d;
}
.section-title{
    font-size:1.25rem;font-weight:600;color:var(--cirs-primary);
    margin-bottom:24px;display:flex;align-items:center;
}
.log-table{background:white;border-radius:12px;
    border:1px solid #e5e7eb;margin-bottom:32px;overflow:hidden;}
.table th{
    background:#f8fafc;font-weight:600;font-size:14px;color:#6b7280;
}
.status-success{background:#dcfce7;color:#065f46;padding:4px 12px;border-radius:20px;}
.status-failed{background:#fee2e2;color:#991b1b;padding:4px 12px;border-radius:20px;}
.status-logout{background:#f3f4f6;color:#6b7280;padding:4px 12px;border-radius:20px;}
.status-assigned{background:#dcfce7;color:#065f46;padding:4px 12px;border-radius:20px;}
.status-rejected{background:#fee2e2;color:#991b1b;padding:4px 12px;border-radius:20px;}
.status-update{background:#f3f4f6;color:#6b7280;padding:4px 12px;border-radius:20px;}
.page{display:none;}
.page.active{display:block;}
.back-arrow{cursor:pointer;font-size:20px;color:var(--cirs-primary);margin-right:12px;}
</style>


<!-- 🔥 SYSTEM LOGS PAGE -->
<div id="system-logs-page" class="page active">

    <div class="section-title">Login Activity Logs</div>

    <div class="log-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Timestamps</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>IP Address</th>
                </tr>
            </thead>

            <tbody>
                @forelse($loginLogs as $log)
                    <tr class="log-row" 
                        data-type="login"
                        data-time="{{ $log->created_at }}"
                        data-name="{{ $log->name }}"
                        data-role="{{ ucfirst($log->role) }}"
                        data-action="{{ $log->action }}"
                        data-ip="{{ $log->ip_address }}"
                    >
                        <td>{{ $log->created_at->format('M d, h:i A') }}</td>
                        <td>{{ $log->name }}</td>
                        <td>{{ ucfirst($log->role) }}</td>
                        <td>
                            @if($log->action === 'success')
                                <span class="status-success">Login Successful</span>
                            @elseif($log->action === 'failed')
                                <span class="status-failed">Login Failed</span>
                            @else
                                <span class="status-logout">Logout</span>
                            @endif
                        </td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No login logs available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <div class="section-title">Report Action Logs</div>

    <div class="log-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Timestamps</th>
                    <th>Name</th>
                    <th>Report ID</th>
                    <th>Action</th>
                    <th>Notes</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reportLogs as $log)
                    <tr class="log-row"
                        data-type="report"
                        data-time="{{ $log->created_at }}"
                        data-name="{{ $log->admin_name }}"
                        data-report="{{ $log->report_id }}"
                        data-action="{{ $log->action }}"
                        data-notes="{{ $log->notes }}"
                    >
                        <td>{{ $log->created_at->format('M d, h:i A') }}</td>
                        <td>{{ $log->admin_name }}</td>
                        <td>{{ $log->report_id }}</td>

                        <td>
                            @if($log->action === 'assigned')
                                <span class="status-assigned">Assigned</span>
                            @elseif($log->action === 'rejected')
                                <span class="status-rejected">Rejected</span>
                            @else
                                <span class="status-update">Status Update</span>
                            @endif
                        </td>

                        <td>{{ $log->notes }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No report logs available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>


<!-- 🔥 LOGIN DETAILS PAGE -->
<div id="login-details-page" class="page">
    <div class="section-title">
        <i class="bi bi-arrow-left back-arrow" onclick="showPage('system-logs')"></i>
        Login Activity Details
    </div>

    <div class="log-table p-4">
        <div class="row mb-3">
            <div class="col-md-3"><strong>Timestamp:</strong></div>
            <div class="col-md-9" id="detail-timestamp"></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3"><strong>User:</strong></div>
            <div class="col-md-9" id="detail-user"></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3"><strong>Role:</strong></div>
            <div class="col-md-9" id="detail-role"></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3"><strong>Action:</strong></div>
            <div class="col-md-9" id="detail-action"></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3"><strong>IP Address:</strong></div>
            <div class="col-md-9" id="detail-ip"></div>
        </div>
    </div>
</div>


<!-- 🔥 REPORT DETAILS PAGE -->
<div id="report-details-page" class="page">
    <div class="section-title">
        <i class="bi bi-arrow-left back-arrow" onclick="showPage('system-logs')"></i>
        Report Action Details
    </div>

    <div class="log-table p-4">
        <div class="row mb-3">
            <div class="col-md-3"><strong>Timestamp:</strong></div>
            <div class="col-md-9" id="report-detail-time"></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Admin:</strong></div>
            <div class="col-md-9" id="report-detail-admin"></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Report ID:</strong></div>
            <div class="col-md-9" id="report-detail-id"></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Action:</strong></div>
            <div class="col-md-9" id="report-detail-action"></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Notes:</strong></div>
            <div class="col-md-9" id="report-detail-notes"></div>
        </div>
    </div>
</div>



<script>
/* PAGE SWITCHING */
function showPage(page) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById(page + '-page').classList.add('active');
}

/* CLICK ROW TO SHOW DETAILS */
document.querySelectorAll('.log-row').forEach(row => {
    row.addEventListener('click', () => {
        const type = row.dataset.type;

        if (type === 'login') {
            document.getElementById('detail-timestamp').textContent = row.dataset.time;
            document.getElementById('detail-user').textContent = row.dataset.name;
            document.getElementById('detail-role').textContent = row.dataset.role;
            document.getElementById('detail-action').innerHTML = row.children[3].innerHTML;
            document.getElementById('detail-ip').textContent = row.dataset.ip;

            showPage('login-details');
        }

        if (type === 'report') {
            document.getElementById('report-detail-time').textContent = row.dataset.time;
            document.getElementById('report-detail-admin').textContent = row.dataset.name;
            document.getElementById('report-detail-id').textContent = row.dataset.report;
            document.getElementById('report-detail-action').innerHTML = row.children[3].innerHTML;
            document.getElementById('report-detail-notes').textContent = row.dataset.notes;

            showPage('report-details');
        }
    });
});
</script>

@endsection
