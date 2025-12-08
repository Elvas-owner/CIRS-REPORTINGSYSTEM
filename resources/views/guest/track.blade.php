@extends('layouts.guest')

@section('content')

<div class="content-panel">

    {{-- HEADER + SEARCH --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Track My Report</h3>

        <div class="input-group" style="max-width:280px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Search reports...">
        </div>
    </div>

    {{-- STATUS FILTER --}}
    <ul class="nav status-tabs mb-3" id="statusTabs">
        <li class="nav-item"><a class="nav-link active" data-status="all">All</a></li>
        <li class="nav-item"><a class="nav-link" data-status="pending">Pending</a></li>
        <li class="nav-item"><a class="nav-link" data-status="in_progress">In Progress</a></li>
        <li class="nav-item"><a class="nav-link" data-status="completed">Completed</a></li>
    </ul>

    {{-- REPORT TABLE --}}
    <div class="table-responsive">
        <table class="table align-middle" id="guestReportsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title / Image</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($reports as $report)
                <tr data-status="{{ $report->status }}">

                    {{-- ID + Ownership --}}
                    <td>
                        #{{ str_pad($report->id, 6, '0', STR_PAD_LEFT) }}
                        <span class="badge bg-primary ms-2">You</span>
                    </td>

                    {{-- TITLE + IMAGE --}}
                    <td>
                        <strong>{{ $report->title }}</strong>

                        @if($report->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $report->image) }}"
                                 style="max-width:140px; max-height:100px; object-fit:cover; border-radius:6px;">
                        </div>
                        @endif
                    </td>

                    <td>{{ $report->location }}</td>

                    <td>
                        <span class="badge 
                            @if($report->status=='pending') bg-warning text-dark
                            @elseif($report->status=='in_progress') bg-info
                            @elseif($report->status=='completed') bg-success
                            @endif">
                            {{ ucfirst($report->status) }}
                        </span>
                    </td>

                    <td>{{ $report->created_at->format('M d, Y') }}</td>

                    <td class="text-center">
                        <a href="{{ route('guest.report.edit', $report->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('guest.report.delete', $report->id) }}" method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No reports yet.
                        <a href="{{ route('guest.submit') }}">Submit your first report</a>
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

{{-- JS --}}
<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const term = this.value.toLowerCase();
    document.querySelectorAll('#guestReportsTable tbody tr').forEach(function (row) {
        row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
    });
});

// STATUS FILTER
document.querySelectorAll('#statusTabs .nav-link').forEach(tab => {
    tab.addEventListener('click', function () {
        document.querySelector('#statusTabs .active').classList.remove('active');
        this.classList.add('active');

        const status = this.dataset.status;

        document.querySelectorAll('#guestReportsTable tbody tr').forEach(row => {
            row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
        });
    });
});
</script>

@endsection
