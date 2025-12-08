@extends('layouts.guest')

@section('content')
<div class="content-panel p-4">
    <h3>Edit Report</h3>

    <form action="{{ route('guest.report.update', $report->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ old('title', $report->title) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input name="location" class="form-control" value="{{ old('location', $report->location) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $report->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Replace Image (optional)</label>
            <input type="file" name="image" class="form-control">
            @if($report->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $report->image) }}" style="max-width:180px; border-radius:6px;">
                </div>
            @endif
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('guest.track') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
