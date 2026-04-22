<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KlinikSehat') }}</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand: #B2D0CC;
            --brand-dark: #7BAAA5;
            --brand-light: #E0EDEC;
        }
        body { 
            background: #f4f8f7; 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: #fff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            margin: 1rem;
        }
        .auth-logo {
            color: var(--brand-dark);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .auth-title {
            font-weight: 700;
            color: #1a3c3a;
            letter-spacing: -.5px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-control {
            border: 1px solid var(--brand-light);
            border-radius: 8px;
            padding: 0.6rem 1rem;
        }
        .form-control:focus {
            border-color: var(--brand-dark);
            box-shadow: 0 0 0 3px rgba(123, 170, 165, 0.2);
        }
        .btn-brand { 
            background: var(--brand); 
            color: #1a3c3a; 
            border: none; 
            font-weight: 600; 
            border-radius: 8px;
            padding: 0.6rem 1rem;
        }
        .btn-brand:hover { 
            background: var(--brand-dark); 
            color: #fff; 
        }
        .form-label {
            font-weight: 500;
            color: #4a6965;
            font-size: 0.9rem;
        }
        .text-muted-custom {
            color: #7BAAA5 !important;
        }
        .text-brand-link {
            color: var(--brand-dark);
            text-decoration: none;
            font-weight: 500;
        }
        .text-brand-link:hover {
            color: #1a3c3a;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center">
            <i class="bi bi-hospital auth-logo"></i>
            <h2 class="auth-title">KlinikSehat</h2>
        </div>
        
        {{ $slot }}
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
