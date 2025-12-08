@extends('layouts.app-admin')

@section('title','Report Details')

@section('content')
<div class="card p-3">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h4>{{ $report->title }}</h4>
      <div class="text-muted">{{ $report->location }}</div>
      <div class="mt-2">{{ $report->description }}</div>
    </div>
    <div class="text-end">
      <div class="mb-2">Status:
        <form method="POST" action="{{ route('admin.reports.updateStatus', $report) }}" class="d-inline">
          @csrf @method('PUT')
          <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
            <option value="pending" @selected($report->status=='pending')>Pending</option>
            <option value="in_progress" @selected($report->status=='in_progress')>In Progress</option>
            <option value="completed" @selected($report->status=='completed')>Completed</option>
            <option value="rejected" @selected($report->status=='rejected')>Rejected</option>
          </select>
        </form>
      </div>
      <div class="small text-muted">Submitted: {{ $report->created_at->format('M d, Y H:i') }}</div>
    </div>
  </div>

  @if($report->image)
    <div class="mt-3">
      <img src="{{ asset('storage/' . $report->image) }}" alt="report image" style="max-width:100%;border-radius:8px">
    </div>
  @endif

  <div class="mt-3">
    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Back</a>
    <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
      @csrf @method('DELETE')
      <button class="btn btn-danger">Delete</button>
    </form>
  </div>
</div>
@endsection
