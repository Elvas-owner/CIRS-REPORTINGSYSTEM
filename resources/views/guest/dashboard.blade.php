@extends('layouts.guest')

@section('content')

<div class="container-fluid">

  <div class="welcome-banner mb-4">
    <h2>Welcome, Guest</h2>
    <p>You are viewing public reports and community updates.</p>
  </div>

  <!-- Dashboard Cards -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-md-3">
      <div class="dashboard-card">
        <span class="icon"><i class="bi bi-file-earmark-text"></i></span>
        <span class="stat">{{ $totalReports ?? 0 }}</span>
        <span class="label">Total Reports</span>
      </div>
    </div>

    <div class="col-12 col-md-3">
      <div class="dashboard-card">
        <span class="icon"><i class="bi bi-hourglass-split"></i></span>
        <span class="stat">{{ $pendingReports ?? 0 }}</span>
        <span class="label">Pending</span>
      </div>
    </div>

    <div class="col-12 col-md-3">
      <div class="dashboard-card">
        <span class="icon"><i class="bi bi-clock-history"></i></span>
        <span class="stat">{{ $inProgressReports ?? 0 }}</span>
        <span class="label">In Progress</span>
      </div>
    </div>

    <div class="col-12 col-md-3">
      <div class="dashboard-card">
        <span class="icon"><i class="bi bi-check-circle"></i></span>
        <span class="stat">{{ $completedReports ?? 0 }}</span>
        <span class="label">Completed</span>
      </div>
    </div>
  </div>

  <!-- Reports Table -->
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

      <tbody>
        @forelse ($reports ?? [] as $report)
          <tr>
            <td>{{ $report->id }}</td>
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
              <span class="badge-pill 
                @if($report->status == 'Pending') badge-pending 
                @elseif($report->status == 'In Progress') badge-progress
                @elseif($report->status == 'Completed') badge-completed
                @endif">
                {{ $report->status }}
              </span>
            </td>
            <td>{{ $report->created_at->format('m/d/Y') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-muted">
              No reports available.
            </td>
          </tr>
        @endforelse
      </tbody>

    </table>
  </div>

</div>

@endsection
