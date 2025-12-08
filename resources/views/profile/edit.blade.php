@extends('layouts.dashboard')

@section('content')

<div class="content-panel p-4">
    <h3 class="mb-4">Edit Report</h3>

    <form method="POST" action="{{ route('reports.update', $report->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $report->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ $report->location }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ $report->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-primary">Update Report</button>
        <a href="{{ route('reports.track') }}" class="btn btn-secondary">Cancel</a>

    </form>
</div>

@endsection
