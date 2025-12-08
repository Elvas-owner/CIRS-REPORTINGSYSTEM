@extends('layouts.app-superadmin')

@section('content')
<div class="container mt-4">

    <h3>Admin Details</h3>

    <div class="card p-4">
        <h5><strong>Name:</strong> {{ $admin->first_name }} {{ $admin->last_name }}</h5>
        <p><strong>Email:</strong> {{ $admin->email }}</p>
        <p><strong>Role:</strong> {{ ucfirst($admin->role) }}</p>
        <p><strong>Status:</strong> 
            <span class="status-{{ $admin->status }}">{{ ucfirst($admin->status) }}</span>
        </p>

        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary mt-3">Back</a>
    </div>

</div>
@endsection
