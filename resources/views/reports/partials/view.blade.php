<div class="p-3">

    <h5>{{ $report->title }}</h5>
    <p><strong>Location:</strong> {{ $report->location }}</p>
    <p><strong>Description:</strong> {{ $report->description }}</p>

    <p>
        <strong>Status:</strong> 
        <span class="badge bg-info">{{ ucfirst($report->status) }}</span>
    </p>

    <p><strong>Date Created:</strong> {{ $report->created_at->format('M d, Y') }}</p>

    @if($report->image)
        <div class="text-center mt-3">
            <img src="{{ asset('storage/' . $report->image) }}" 
                alt="Report Image"
                style="max-width: 100%; width: 600px; height: auto; border-radius: 8px; object-fit: contain;">
        </div>
    @else
        <p class="text-muted">No image uploaded.</p>
    @endif




</div>
