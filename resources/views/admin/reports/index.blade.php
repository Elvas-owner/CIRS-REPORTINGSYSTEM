@extends('layouts.app-admin')

@section('title','Manage Reports')

@section('content')

<style>
    .status-badge {
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 30px;
        display: inline-block;
    }

    .status-pending {
        background:#FFE9A6;
        color:#8A5A00;
    }

    .status-progress {
        background:#BEE1FF;
        color:#004B73;
    }

    .status-resolved {
        background:#C7F5CC;
        color:#0F6B31;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-semibold">Manage Reports</h4>

    <form method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2"
               placeholder="Search ID, title, location..."
               value="{{ request('search') }}">

        <select name="status" class="form-select me-2">
            <option value="all">All Status</option>
            <option value="pending" @selected(request('status')=='pending')>Pending</option>
            <option value="in_progress" @selected(request('status')=='in_progress')>In Progress</option>
            <option value="resolved" @selected(request('status')=='resolved')>Resolved</option>
        </select>

        <button class="btn btn-outline-secondary">Filter</button>
    </form>
</div>

<div class="card p-3 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reports as $r)
                <tr id="report-row-{{ $r->id }}">
                    <td>#{{ $r->id }}</td>
                    <td class="fw-semibold">{{ $r->title }}</td>
                    <td>{{ $r->location }}</td>

                    <td>
                        {{-- Correct Blade component --}}
                        <x-report-status-badge :status="$r->status" :id="$r->id" />

                        <select class="form-select form-select-sm mt-1 status-dropdown"
                                data-id="{{ $r->id }}">
                            <option value="pending" @selected($r->status == 'pending')>Pending</option>
                            <option value="in_progress" @selected($r->status == 'in_progress')>In Progress</option>
                            <option value="resolved" @selected($r->status == 'resolved')>Resolved</option>
                        </select>
                    </td>

                    <td>{{ $r->created_at->format('M d, Y') }}</td>

                    <td class="text-center">
                        <a href="{{ route('admin.reports.show', $r) }}"
                           class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-eye"></i>
                        </a>

                        <form action="{{ route('admin.reports.destroy', $r) }}"
                              method="POST" class="d-inline-block"
                              onsubmit="return confirm('Delete this report?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">No reports found</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $reports->withQueryString()->links() }}
    </div>
</div>

@endsection


@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {

    $(".status-dropdown").change(function () {
      let reportId = $(this).data("id");
      let newStatus = $(this).val();

      $.ajax({
          url: "{{ url('/admin/reports') }}/" + reportId + "/status",
          method: "PUT",
          data: {
              _token: "{{ csrf_token() }}",
              status: newStatus,
          },
          success: function (response) {
              $("#status-badge-" + reportId).replaceWith(response.badge);
          },
          error: function () {
              alert("Failed to update status.");
          }
      });

    });
});
</script>
@endpush
