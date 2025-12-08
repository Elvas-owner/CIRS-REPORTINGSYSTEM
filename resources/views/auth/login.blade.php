@extends('layouts.auth')  

@section('content')
<div class="login-card">
    <img src="{{ asset('images/cirslogo2.png') }}" alt="CIRS Logo">

    <h3 class="text-center mb-4" style="color: var(--cirs-primary);">
        Login to Your Account
    </h3>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus>
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required>
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="mb-0 form-check-label">
                <input type="checkbox" name="remember" class="form-check-input"> Remember me
            </label>
            <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>

        <button type="submit" class="login-btn btn btn-primary w-100">Log In</button>

        <button type="button"
                onclick="location.href='{{ route('guest.dashboard') }}'"
                class="btn btn-outline-secondary w-100 mt-2">
            Continue as Guest
        </button>
        
        <div class="text-center mt-3">
            Don't have an account?
            <a href="{{ route('register') }}">Register Here</a>
        </div>
    </form>
</div>
@endsection