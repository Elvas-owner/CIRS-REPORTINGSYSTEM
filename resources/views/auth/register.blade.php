@extends('layouts.auth')

@section('content')
<div class="auth-card" style="max-width: 500px;">
    <img src="{{ asset('images/cirslogo2.png') }}" alt="CIRS Logo">

    <h3 class="text-center mb-4" style="color: var(--cirs-primary);">
        Create Your Account
    </h3>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Names stacked vertically -->
        <div class="mb-3">
            <label for="first_name" class="form-label">First Name *</label>
            <input id="first_name" name="first_name" type="text" 
                   class="form-control @error('first_name') is-invalid @enderror" 
                   value="{{ old('first_name') }}" 
                   required 
                   autofocus>
            @error('first_name') 
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="middle_name" class="form-label">Middle Name (Optional)</label>
            <input id="middle_name" name="middle_name" type="text" 
                   class="form-control @error('middle_name') is-invalid @enderror" 
                   value="{{ old('middle_name') }}">
            @error('middle_name') 
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="last_name" class="form-label">Last Name *</label>
            <input id="last_name" name="last_name" type="text" 
                   class="form-control @error('last_name') is-invalid @enderror" 
                   value="{{ old('last_name') }}" 
                   required>
            @error('last_name') 
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input id="email" name="email" type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   value="{{ old('email') }}" 
                   required>
            @error('email') 
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Passwords stacked vertically -->
        <div class="mb-3">
            <label for="password" class="form-label">Password *</label>
            <input id="password" name="password" type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   required>
            @error('password') 
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <small class="text-muted">Must be at least 8 characters</small>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password *</label>
            <input id="password_confirmation" name="password_confirmation" type="password" 
                   class="form-control" 
                   required>
        </div>

        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input @error('terms') is-invalid @enderror" 
                       type="checkbox" 
                       id="terms" 
                       name="terms" 
                       required>
                <label class="form-check-label" for="terms">
                    I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                </label>
                @error('terms') 
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <button type="submit" class="auth-btn btn btn-primary w-100 mb-3">Create Account</button>

        <div class="text-center">
            <p class="mb-0">
                Already have an account? 
                <a href="{{ route('login') }}">Login Here</a>
            </p>
        </div>
    </form>
</div>
@endsection