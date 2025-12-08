<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIRS - Forgot Password</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --cirs-primary: #1B1931;
            --cirs-secondary: #D9D9D9;
            --cirs-bg: #F4F4F4;
            --cirs-surface: #FFFFFF;
            --cirs-muted: #6c757d;
            --cirs-success: #28a745;
            --cirs-danger: #dc3545;
        }

        body {
            background-color: var(--cirs-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .cirs-auth-container {
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
        }

        .cirs-auth-card {
            background: var(--cirs-surface);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(27, 25, 49, 0.12);
            border: 1px solid var(--cirs-secondary);
            overflow: hidden;
        }

        .cirs-auth-header {
            background: var(--cirs-primary);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .cirs-auth-logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cirs-auth-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .cirs-auth-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .cirs-auth-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .cirs-auth-body {
            padding: 40px;
        }

        .cirs-auth-info {
            background: #f8f9fa;
            border-left: 4px solid var(--cirs-primary);
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.95rem;
            color: var(--cirs-muted);
        }

        .form-label {
            font-weight: 600;
            color: var(--cirs-primary);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control {
            border: 2px solid var(--cirs-secondary);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--cirs-primary);
            box-shadow: 0 0 0 0.25rem rgba(27, 25, 49, 0.15);
        }

        .cirs-btn-primary {
            background: var(--cirs-primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px 24px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .cirs-btn-primary:hover {
            background: #151325;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(27, 25, 49, 0.2);
        }

        .cirs-btn-primary:active {
            transform: translateY(0);
        }

        .cirs-auth-footer {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid var(--cirs-secondary);
            margin-top: 32px;
            font-size: 0.9rem;
            color: var(--cirs-muted);
        }

        .cirs-auth-link {
            color: var(--cirs-primary);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .cirs-auth-link:hover {
            color: #151325;
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 16px;
            margin-bottom: 24px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--cirs-success);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--cirs-danger);
        }

        .text-danger {
            color: var(--cirs-danger);
            font-size: 0.85rem;
            margin-top: 6px;
            display: block;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--cirs-primary);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #151325;
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .cirs-auth-container {
                max-width: 100%;
            }
            
            .cirs-auth-header {
                padding: 24px 20px;
            }
            
            .cirs-auth-body {
                padding: 30px 20px;
            }
            
            .cirs-auth-logo {
                width: 60px;
                height: 60px;
            }
            
            .cirs-auth-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="cirs-auth-container">
        <div class="cirs-auth-card">
            <!-- Header -->
            <div class="cirs-auth-header">
                <div class="cirs-auth-logo">
                    <img src="{{ asset('images/cirslogo.png') }}" alt="CIRS Logo">
                </div>
                <h1 class="cirs-auth-title">Forgot Password</h1>
                <p class="cirs-auth-subtitle">Community Infrastructure Reporting System</p>
            </div>
            <!-- Body -->
            <div class="cirs-auth-body">
                <!-- Back link -->
                <a href="{{ route('login') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Back to Login
                </a>

                <!-- Info Message -->
                <div class="cirs-auth-info">
                    <i class="bi bi-info-circle me-2"></i>
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope me-1"></i>
                            {{ __('Email Address') }}
                        </label>
                        <input 
                            id="email" 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                            placeholder="Enter your email address"
                        >
                        @error('email')
                            <span class="text-danger">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="cirs-btn-primary">
                            <i class="bi bi-send"></i>
                            {{ __('Email Password Reset Link') }}
                        </button>
                    </div>
                </form>

                <!-- Footer -->
                <div class="cirs-auth-footer">
                    <p>
                        Remember your password? 
                        <a href="{{ route('login') }}" class="cirs-auth-link">Login here</a>
                    </p>
                    <p class="mt-2">
                        Need an account? 
                        <a href="{{ route('register') }}" class="cirs-auth-link">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional, for any interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Focus on email input when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            if (emailInput && !emailInput.value) {
                emailInput.focus();
            }
        });
    </script>
</body>
</html>