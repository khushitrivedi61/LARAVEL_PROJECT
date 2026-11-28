<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Announcements</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --bs-font-sans-serif: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --brand-primary: #d97706; /* Rich Amber Gold */
            --brand-primary-hover: #b45309; /* Deep Honey Gold */
            --brand-accent: #f59e0b; /* Warm Golden Yellow */
            --brand-light: #fffbeb; /* Cream / Warm Light */
            --brand-subtle: #fef3c7; /* Amber Tint */
            --brand-dark: #0f172a;
            --sidebar-width: 260px;
        }
        body {
            font-family: var(--bs-font-sans-serif);
            background-color: #fdfdfc;
            color: #1e293b;
            min-height: 100vh;
        }
        /* Layout Grid */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.3s ease-in-out;
            background-color: #ffffff;
        }
        .main-wrapper {
            flex-grow: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 0 0 25px rgba(0, 0, 0, 0.15);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(15, 23, 42, 0.4);
                backdrop-filter: blur(2px);
                z-index: 1035;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
        /* Nav Links */
        .sidebar .nav-link {
            color: #475569;
            font-weight: 500;
            padding: 0.6rem 0.85rem;
            border-radius: 0.65rem;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            transition: all 0.15s ease-in-out;
        }
        .sidebar .nav-link:hover {
            color: #b45309;
            background-color: #fffbeb;
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.28);
        }
        /* Cards & Components */
        .card-custom {
            border: 1px solid #eef0f3;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card-custom:hover {
            border-color: #e2e8f0;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(217, 119, 6, 0.08);
        }
        /* Brand Icon Box */
        .brand-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(217, 119, 6, 0.35);
        }
        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fef3c7;
            color: #92400e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            border: 1px solid #fde68a;
        }
        /* Pinned announcement highlight */
        .announcement-card.pinned {
            border-left: 4px solid #f59e0b !important;
            background-color: #fffdf7;
        }
        /* Button styling */
        .btn-brand {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-color: #d97706;
            color: #ffffff;
            font-weight: 600;
            border-radius: 0.65rem;
        }
        .btn-brand:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            border-color: #b45309;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.3);
        }

        /* Golden Yellow Theme Overrides */
        .text-primary {
            color: #d97706 !important;
        }
        .btn-primary {
            background-color: #d97706 !important;
            border-color: #d97706 !important;
            color: #ffffff !important;
            font-weight: 600;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #b45309 !important;
            border-color: #b45309 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25) !important;
        }
        .btn-outline-primary {
            color: #d97706 !important;
            border-color: #d97706 !important;
            font-weight: 600;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: #d97706 !important;
            border-color: #d97706 !important;
            color: #ffffff !important;
        }
        .bg-primary {
            background-color: #d97706 !important;
        }
        .bg-primary-subtle {
            background-color: #fef3c7 !important;
            color: #92400e !important;
        }
        .border-primary {
            border-color: #d97706 !important;
        }
        .border-primary-subtle {
            border-color: #fde68a !important;
        }
        .progress-bar.bg-primary {
            background: linear-gradient(90deg, #f59e0b, #d97706) !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2) !important;
        }
        .badge.bg-primary-subtle {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            border-color: #fde68a !important;
        }
        .badge.bg-primary {
            background-color: #d97706 !important;
            color: #ffffff !important;
        }
        a.text-primary:hover {
            color: #b45309 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="app-wrapper">
        <!-- Sidebar Partial -->
        @include('partials.sidebar')

        <!-- Main Content Area -->
        <div class="main-wrapper">
            <!-- Navbar Partial -->
            @include('partials.navbar')

            <!-- Page Content -->
            <main class="p-3 p-md-4 flex-grow-1">
                @include('partials.alerts')
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span>&copy; {{ date('Y') }} <strong>Announcements</strong> – Smart Classroom & Announcement Management System.</span>
                    <span class="badge bg-light text-secondary border">Role: {{ ucfirst(Auth::user()->role) }}</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vanilla JS for Sidebar Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebarNav');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });
    </script>
    @stack('scripts')
</body>
</html>
