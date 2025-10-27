<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Email Marketing System') }}</title>

    <!--  Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #4e73df;
            color: #ffffff;
            padding: 15px 0;
            text-align: center;
        }

        header h1 {
            font-size: 1.8rem;
            font-weight: 600;
            margin: 0;
        }

        .guest-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 15px;
        }

        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        .auth-title {
            text-align: center;
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 10px;
        }

        .auth-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            border-color: #4e73df;
        }

        footer {
            text-align: center;
            font-size: 0.9rem;
            color: #6c757d;
            padding: 10px 0;
        }
    </style>
</head>
<body>

    <!-- Top Header -->
    <header>
        <h1>POST MARK</h1>
    </header>

    <div class="guest-container">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} Email Marketing System. All rights reserved.
    </footer>

</body>
</html>
