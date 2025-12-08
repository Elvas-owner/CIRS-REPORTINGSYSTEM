<div class="row">
    <div class="col-md-4 text-center mb-3">
        @if($report->photo_path)
            <img src="{{ asset('storage/' . $report->photo_path) }}" 
                 alt="Report Photo" 
                 class="img-fluid rounded" 
                 style="max-height: 200px;">
        @else
            <div class="bg-light rounded p-4">
                <i class="bi bi-image text-muted fs-1"></i>
                <p class="mt-2 text-muted">No photo uploaded</p>
            </div>
        @endif
    </div>
    
    <div class="col-md-8">
        <div class="report-detail">
            <label>Report ID</label>
            <p>#{{ str_pad($report->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>
        
        <div class="report-detail">
            <label>Title</label>
            <p>{{ $report->title }}</p>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="report-detail">
                    <label>Category</label>
                    <p>{{ ucfirst($report->category) }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="report-detail">
                    <label>Priority</label>
                    <p>
                        @php
                            $priorityClass = match($report->priority) {
                                'high' => 'text-danger',
                                'medium' => 'text-warning',
                                'low' => 'text-success',
                                default => ''
                            };
                        @endphp
                        <span class="{{ $priorityClass }} fw-bold">
                            {{ ucfirst($report->priority) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="report-detail">
            <label>Description</label>
            <p>{{ $report->description }}</p>
        </div>
        
        <div class="report-detail">
            <label>Location</label>
            <p>{{ $report->location }}</p>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="report-detail">
                    <label>Status</label>
                    <p>
                        @php
                            $badgeClass = match($report->status) {
                                'pending' => 'badge-pending',
                                'in_progress' => 'badge-progress',
                                'completed' => 'badge-completed',
                                'rejected' => 'badge-rejected',
                                default => 'badge-secondary'
                            };
                            
                            $statusText = match($report->status) {
                                'pending' => 'Pending',
                                'in_progress' => 'In Progress',
                                'completed' => 'Resolved',
                                'rejected' => 'Rejected',
                                default => ucfirst($report->status)
                            };
                        @endphp
                        <span class="badge-pill {{ $badgeClass }}">
                            {{ $statusText }}
                        </span>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="report-detail">
                    <label>Submitted Date</label>
                    <p>{{ $report->created_at->format('F d, Y h:i A') }}</p>
                </div>
            </div>
        </div>
        
        @if($report->updated_at != $report->created_at)
            <div class="report-detail">
                <label>Last Updated</label>
                <p>{{ $report->updated_at->format('F d, Y h:i A') }}</p>
            </div>
        @endif
    </div>
</div>