<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIRS - Track Report</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('CSS/TrackReport.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

<!-- HEADER -->
<header class="app-header py-3">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('Images/cirslogo.png') }}" width="40" height="40">
            <span class="fw-semibold">Community Infrastructure Reporting System</span>
        </div>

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

        <!-- SIDEBAR -->
        <aside class="sidebar p-3">
            <nav class="nav flex-column gap-1 flex-grow-1">
                <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
                <a class="nav-link" href="{{ route('submit.report') }}"><i class="bi bi-upload"></i> Submit Report</a>
                <a class="nav-link active" href="{{ route('reports.track') }}"><i class="bi bi-bar-chart"></i> Track Report</a>
                <a class="nav-link" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profile</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="nav-link logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </aside>


        <!-- MAIN CONTENT -->
        <main class="content-wrap">
            <div class="container-fluid">
                <div class="content-panel">

                    <!-- TOOLBAR -->
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h3>Track My Report</h3>

                        <div class="d-flex gap-2">

                            <!-- SEARCH -->
                            <div class="input-group" style="max-width:360px;">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchInput" class="form-control" placeholder="Search reports...">
                            </div>

                            <!-- EXPORT TO PDF -->
                            <button class="btn btn-outline-secondary btn-sm" id="exportPDF">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </button>

                            <!-- PRINT -->
                            <button class="btn btn-outline-secondary btn-sm" id="printBtn">
                                <i class="bi bi-printer"></i> Print
                            </button>

                        </div>
                    </div>

                    <!-- STATUS FILTER -->
                    <ul class="nav status-tabs mb-3" id="statusFilter">
                        <li class="nav-item"><a class="nav-link active" data-status="all">All</a></li>
                        <li class="nav-item"><a class="nav-link" data-status="pending">Pending</a></li>
                        <li class="nav-item"><a class="nav-link" data-status="in_progress">In Progress</a></li>
                        <li class="nav-item"><a class="nav-link" data-status="completed">Resolved</a></li>
                        <li class="nav-item"><a class="nav-link" data-status="rejected">Rejected</a></li>
                    </ul>


                    <!-- TABLE -->
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Title</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                            </thead>

                            <tbody id="reportTable">
                            @forelse($reports as $report)
                                <tr>

                                    <td>#{{ str_pad($report->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $report->title }}</td>
                                    <td>{{ $report->location }}</td>

                                    <td>
                                        <span class="badge-pill 
                                            {{ $report->status === 'pending' ? 'badge-pending' :
                                               ($report->status === 'in_progress' ? 'badge-progress' :
                                               ($report->status === 'completed' ? 'badge-completed' :
                                               'badge-secondary')) }}">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    </td>

                                    <td>{{ $report->created_at->format('M d, Y') }}</td>

                                    <td class="text-center">
                                        <div class="action-buttons">

                                            <!-- VIEW -->
                                            <button class="btn-icon view-report" data-id="{{ $report->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            @php
                                                $isGuestOwner = session()->has('guest_tokens') &&
                                                         in_array($report->guest_token, session('guest_tokens', []));
                                                $isUserOwner = Auth::check() && $report->user_id === Auth::id();
                                            @endphp

                                            @if($isGuestOwner || $isUserOwner)
                                                @if($report->status !== 'completed')
                                                    <button class="btn-icon edit-report" data-id="{{ $report->id }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                @endif

                                                <button class="btn-icon delete-report" data-id="{{ $report->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <span class="text-muted small">No Access</span>
                                            @endif

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-inbox fs-1 text-muted"></i>
                                        <p>No reports found.</p>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
        </main>

    </div>
</div>


<!-- VIEW MODAL -->
<div class="modal fade" id="viewReportModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Report Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="reportDetails"></div>

        </div>
    </div>
</div>


<!-- EDIT MODAL -->
<div class="modal fade" id="editReportModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="editReportForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    <label class="fw-semibold">Title</label>
                    <input type="text" id="editTitle" name="title" class="form-control mb-3">

                    <label class="fw-semibold">Location</label>
                    <input type="text" id="editLocation" name="location" class="form-control mb-3">

                    <label class="fw-semibold">Description</label>
                    <textarea id="editDescription" name="description"
                              class="form-control mb-3" rows="4"></textarea>

                    <label class="fw-semibold">Update Image (optional)</label>
                    <input type="file" name="image" class="form-control mb-3">

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- DELETE MODAL -->
<div class="modal fade" id="deleteModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this report?
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                <form method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Delete</button>
                </form>
            </div>

        </div>
    </div>
</div>



<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(function () {

    /* ---------------------------
       VIEW REPORT
    --------------------------- */
    $('.view-report').click(function () {
        let id = $(this).data('id');

        $.get(`/reports/${id}`, function (html) {
            $('#reportDetails').html(html);
            $('#viewReportModal').modal('show');
        });
    });


    /* ---------------------------
       EDIT REPORT (LOAD DATA)
    --------------------------- */
    $('.edit-report').click(function () {
        let id = $(this).data('id');

        $.get(`/reports/${id}/edit`, function (data) {

            $('#editTitle').val(data.title);
            $('#editLocation').val(data.location);
            $('#editDescription').val(data.description);

            $('#editReportForm').attr('action', `/reports/${id}`);
            $('#editReportModal').modal('show');
        });

    });


    /* ---------------------------
       DELETE REPORT
    --------------------------- */
    $('.delete-report').click(function () {
        let id = $(this).data('id');
        $('#deleteForm').attr('action', `/reports/${id}`);
        $('#deleteModal').modal('show');
    });


    /* ---------------------------
       SEARCH REPORTS
    --------------------------- */
    $('#searchInput').on('keyup', function () {
        const term = $(this).val().toLowerCase();

        $('#reportTable tr').each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(term));
        });
    });


    /* ---------------------------
       PRINT PAGE
    --------------------------- */
    $('#printBtn').click(function () {
        window.print();
    });


    /* ---------------------------
       EXPORT PDF
    --------------------------- */
    $('#exportPDF').click(function () {
        window.location.href = "{{ route('reports.export.pdf') }}";
    });

});
</script>

</body>
</html>
