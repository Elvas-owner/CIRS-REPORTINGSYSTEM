@extends('layouts.app-admin')

@section('title','User Profile')

@section('content')

<a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary mb-3">
    <i class="bi bi-arrow-left pe-1"></i> Back
</a>

<h3 class="fw-semibold mb-3">User Profile</h3>

<div class="row g-4">

    <!-- LEFT PROFILE CARD -->
    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center">

            <!-- Avatar -->
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                 style="width:80px; height:80px; background:#e9ecef; font-size:32px; font-weight:600;">
                {{ strtoupper(substr($user->first_name,0,1)) }}
            </div>

            <h4 class="fw-bold">{{ $user->first_name }} {{ $user->last_name }}</h4>
            <p class="text-muted">{{ $user->email }}</p>

            <hr>

            <!-- ROLE -->
            <p class="mb-1 text-muted small">Role</p>
            <p class="fw-semibold">{{ ucfirst($user->role) }}</p>

            <!-- JOINED DATE (SAFE FORMAT FIX) -->
            <p class="mb-1 text-muted small">Joined On</p>
            <p class="fw-semibold">
                @if($user->created_at)
                    {{ $user->created_at->format('M d, Y') }}
                @else
                    <span class="badge bg-secondary">Not Available</span>
                @endif
            </p>

        </div>
    </div>

    <!-- RIGHT DETAILS PANEL -->
    <div class="col-md-8">
        <div class="card p-4 shadow-sm">

            <h5 class="fw-semibold mb-3">Account Information</h5>

            <!-- FULL NAME -->
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Full Name:</div>
                <div class="col-md-8">{{ $user->first_name }} {{ $user->last_name }}</div>
            </div>

            <!-- EMAIL -->
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Email:</div>
                <div class="col-md-8">{{ $user->email }}</div>
            </div>

            <!-- USERNAME -->
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Username:</div>
                <div class="col-md-8">{{ $user->username ?? 'N/A' }}</div>
            </div>

            <!-- ROLE -->
            <div class="row mb-3">
                <div class="col-md-4 text-muted">Role:</div>
                <div class="col-md-8">{{ ucfirst($user->role) }}</div>
            </div>

        </div>
    </div>

</div>

@endsection
