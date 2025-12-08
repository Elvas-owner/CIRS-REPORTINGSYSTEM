@extends('layouts.app-admin')

@section('title', 'My Profile')

@section('content')

<h3 class="fw-semibold mb-4" style="color: var(--cirs-primary);">My Profile</h3>

<div class="row g-4">

    <!-- LEFT PROFILE CARD -->
    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center">

            <!-- Avatar -->
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                 style="width:100px; height:100px; background:#e9ecef; font-size:38px;">
                {{ strtoupper(substr(Auth::user()->first_name,0,1)) }}
            </div>

            <h4 class="fw-bold mb-0">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h4>
            <p class="text-muted">{{ Auth::user()->email }}</p>

            <div class="mt-3">
                <span class="badge bg-primary px-3 py-2">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>

            <hr class="my-4">

            <!-- Activity -->
            <p class="mb-1 text-muted small">Account Created</p>
            <p class="fw-semibold">
                {{ Auth::user()->created_at->format('M d, Y') }}
            </p>

            <p class="mb-1 text-muted small">Last Login</p>
            <p class="fw-semibold">
                {{ optional(Auth::user()->last_login)->format('M d, Y h:i A') ?? 'No login recorded' }}
            </p>

        </div>
    </div>

    <!-- RIGHT DETAILS CARD -->
    <div class="col-md-8">

        <div class="card p-4 shadow-sm">
            <h5 class="fw-semibold mb-3">Account Information</h5>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4 text-muted">First Name</div>
                    <div class="col-md-8">
                        <input type="text" name="first_name" class="form-control"
                               value="{{ Auth::user()->first_name }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 text-muted">Last Name</div>
                    <div class="col-md-8">
                        <input type="text" name="last_name" class="form-control"
                               value="{{ Auth::user()->last_name }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 text-muted">Email</div>
                    <div class="col-md-8">
                        <input type="email" name="email" class="form-control"
                               value="{{ Auth::user()->email }}">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 text-muted">Username</div>
                    <div class="col-md-8">
                        <input type="text" name="username" class="form-control"
                               value="{{ Auth::user()->username }}">
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="fw-semibold mb-3">Change Password</h5>

                <div class="row mb-3">
                    <div class="col-md-4 text-muted">Current Password</div>
                    <div class="col-md-8">
                        <input type="password" name="current_password" class="form-control">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 text-muted">New Password</div>
                    <div class="col-md-8">
                        <input type="password" name="new_password" class="form-control">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 text-muted">Confirm Password</div>
                    <div class="col-md-8">
                        <input type="password" name="new_password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="text-end">
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>

    </div>

</div>

@endsection
