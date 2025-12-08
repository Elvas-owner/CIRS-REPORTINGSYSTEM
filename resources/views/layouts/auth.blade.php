<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Your custom styles -->
        <style>
            :root {
                --cirs-primary: #1B1931;
            }
            
            .auth-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #f8f9fa;
                padding: 20px;
            }
            
            /* Card styles for both login and register */
            .auth-card, .login-card {
                background: white;
                border-radius: 12px;
                padding: 40px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                width: 100%;
            }
            
            /* Login card - smaller */
            .login-card {
                max-width: 400px;
            }
            
            /* Auth card - can be wider for registration */
            .auth-card {
                max-width: 500px;
            }
            
            .auth-card img, .login-card img {
                display: block;
                margin: 0 auto 30px auto;
                max-width: 120px;
            }
            
            .auth-btn, .login-btn {
                background-color: var(--cirs-primary);
                border: none;
                padding: 12px;
                font-weight: 500;
                border-radius: 8px;
            }
            
            .auth-btn:hover, .login-btn:hover {
                background-color: #0a0a1a;
            }
            
            a {
                color: var(--cirs-primary);
                text-decoration: none;
                font-weight: 500;
            }
            
            a:hover {
                text-decoration: underline;
            }
            
            /* Form styling */
            .form-label {
                font-weight: 500;
                margin-bottom: 8px;
                color: #333;
                display: block;
            }
            
            .form-control, .form-select {
                padding: 10px 12px;
                border: 1px solid #dee2e6;
                border-radius: 8px;
                width: 100%;
                font-size: 1rem;
            }
            
            .form-control:focus, .form-select:focus {
                border-color: var(--cirs-primary);
                box-shadow: 0 0 0 0.2rem rgba(27, 25, 49, 0.25);
                outline: none;
            }
            
            .text-danger {
                font-size: 0.875rem;
                margin-top: 4px;
                display: block;
            }
            
            .form-check-label {
                font-size: 0.9rem;
            }
            
            .text-muted {
                font-size: 0.85rem;
                color: #6c757d;
                display: block;
                margin-top: 4px;
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            @yield('content')
        </div>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>