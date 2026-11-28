<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication') - Announcements</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bs-font-sans-serif: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --brand-primary: #d97706; /* Rich Amber Gold */
            --brand-primary-hover: #b45309; /* Deep Honey Gold */
            --brand-accent: #f59e0b;
            --brand-light: #fffbeb;
            --brand-dark: #0f172a;
        }
        body {
            font-family: var(--bs-font-sans-serif);
            background-color: #fdfdfc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            border: 1px solid #eef0f3;
            border-radius: 1.25rem;
            box-shadow: 0 10px 25px -5px rgba(217, 119, 6, 0.06), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            background: #ffffff;
            overflow: hidden;
        }
        .btn-brand {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-color: #d97706;
            color: #ffffff;
            font-weight: 600;
            padding: 0.65rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease-in-out;
        }
        .btn-brand:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border-color: #b45309;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.3);
        }
        .btn-google {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-weight: 600;
            padding: 0.65rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-google:hover {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }
        .form-control, .form-select {
            border-radius: 0.75rem;
            border: 1px solid #cbd5e1;
            padding: 0.65rem 1rem;
            font-size: 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            font-size: 1.35rem;
            box-shadow: 0 4px 10px rgba(217, 119, 6, 0.35);
        }
        .text-primary {
            color: #d97706 !important;
        }
        .btn-outline-primary {
            color: #d97706 !important;
            border-color: #d97706 !important;
        }
        .btn-outline-primary:hover, .btn-check:checked + .btn-outline-primary {
            background-color: #d97706 !important;
            border-color: #d97706 !important;
            color: #ffffff !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container py-5">
        @yield('content')
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
