<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FusionSight') }} - {{ $title ?? 'Authentication' }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-blue: #1E3A8A;
            --secondary-blue: #2563EB;
            --light-blue: #60A5FA;
            --bg-body: #F5F7FB;
            --card-bg: #FFFFFF;
            --accent: #FACC15;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --border: #E5E7EB;
            --danger: #EF4444;
            --success: #10B981;
        }

        body.dark {
            --primary-blue: #3B82F6;
            --secondary-blue: #60A5FA;
            --light-blue: #93C5FD;
            --bg-body: #0F172A;
            --card-bg: #1E293B;
            --text-dark: #F1F5F9;
            --text-light: #94A3B8;
            --border: #334155;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--bg-body) 0%, #E8EEF9 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }

        body.dark {
            background: linear-gradient(135deg, var(--bg-body) 0%, #0B1120 100%);
        }

        .auth-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(2px);
            transition: transform 0.3s ease;
        }

        .auth-card:hover {
            transform: translateY(-5px);
        }

        .gradient-brand {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .form-control, .form-select {
            background: var(--card-bg);
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 12px 16px;
            color: var(--text-dark);
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            background: var(--card-bg);
        }

        .btn-primary-gradient {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
        }

        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(30, 58, 138, 0.3);
            background: linear-gradient(135deg, var(--secondary-blue), var(--primary-blue));
        }

        .btn-outline-accent {
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 10px 20px;
            color: var(--text-dark);
            background: transparent;
        }

        .btn-outline-accent:hover {
            border-color: var(--secondary-blue);
            background: rgba(37, 99, 235, 0.05);
        }

        .alert-custom {
            border-radius: 16px;
            border-left: 4px solid;
        }

        .alert-danger-custom {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: var(--danger);
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--accent), var(--secondary-blue));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .dark-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--card-bg);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 1000;
        }

        .dark-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                {{ $slot }}
            </div>
        </div>
    </div>

    <!-- Dark Mode Toggle -->
    <div class="dark-toggle" @click="darkMode = !darkMode; document.body.classList.toggle('dark')">
        <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-stars-fill'" style="font-size: 1.5rem; color: var(--secondary-blue);"></i>
    </div>

    <script>
        // Initialize dark mode
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
