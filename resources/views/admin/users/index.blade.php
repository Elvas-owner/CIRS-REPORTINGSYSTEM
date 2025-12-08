@extends('layouts.app-admin')

@section('title','Manage Users')

@section('content')

<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <h3 class="fw-semibold m-0">Users</h3>

    <div style="width: 260px;">
        <input type="text" id="searchUsers" class="form-control" placeholder="Search users...">
    </div>
</div>

<div class="card p-3 shadow-sm">
    <div class="list-group" id="userList">

        @foreach ($users as $u)
        <a href="{{ route('admin.users.show', $u->id) }}"
           class="list-group-item list-group-item-action user-row py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-3">

                    <!-- Avatar Circle -->
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px; background:#e9ecef; font-size:18px;">
                         {{ strtoupper(substr($u->first_name,0,1)) }}
                    </div>

                    <div>
                        <strong class="fs-6">{{ $u->first_name }} {{ $u->last_name }}</strong><br>
                        <small class="text-muted">{{ $u->email }}</small>
                    </div>
                </div>

                <div class="text-muted small">
                    <i class="bi bi-calendar-event me-1"></i>
                    Joined: {{ $u->created_at->format('M d, Y') }}
                </div>

            </div>

        </a>
        @endforeach

        @if ($users->count() === 0)
            <p class="text-center text-muted py-4">No users found.</p>
        @endif
    </div>
</div>


{{-- SEARCH SCRIPT --}}
<script>
document.getElementById('searchUsers').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('.user-row').forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

@endsection
