<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nexed Academy')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        :root {
            --color-primary: #2563eb;
            --color-primary-600: #1d4ed8;
            --color-accent: #f59e0b;
            --color-success: #16a34a;
            --color-danger: #dc2626;
            --color-bg: #f8fafc;
            --color-surface: #ffffff;
            --color-text: #0f172a;
            --color-muted: #64748b;
            --color-border: #e2e8f0;
            --shadow-sm: 0 4px 12px rgba(15, 23, 42, 0.08);
            --shadow-md: 0 10px 30px rgba(15, 23, 42, 0.12);
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
        }

        body {
            background-color: var(--color-bg);
            margin: 0;
            padding: 0;
            color: var(--color-text);
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #1e40af;
            padding: 20px 0;
            z-index: 1000;
            box-shadow: 4px 0 12px rgba(15, 23, 42, 0.12);
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.35s;
        }

        .sidebar-close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            z-index: 1001;
        }

        .sidebar-close-btn:hover, .sidebar-close-btn:focus-visible {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.1);
        }

        .sidebar-logo {
            padding: 0 20px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-logo img {
            max-width: 120px;
            height: auto;
        }

        .sidebar-logo h4 {
            color: white;
            font-weight: 700;
            margin-top: 10px;
            font-size: 20px;
        }

        .user-info {
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.1);
            margin: 0 10px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #1e40af;
        }

        .user-details h6 {
            margin: 0;
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .user-details small {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
        }

        .sidebar-nav {
            padding: 0;
        }

        .sidebar-nav .nav-item {
            list-style: none;
        }

        .sidebar-nav .nav-link {
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-weight: 500;
        }

        .sidebar-nav .nav-link i {
            width: 20px;
            text-align: center;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: #93c5fd;
        }

        .sidebar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-left-color: white;
            font-weight: 600;
        }

        .sidebar-section {
            padding: 20px 20px 10px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-section h6 {
            color: rgba(255, 255, 255, 0.6);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .logout-btn {
            margin: 20px 10px;
            padding: 12px;
            background: var(--color-danger);
            color: white;
            border: none;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: calc(100% - 20px);
        }

        .logout-btn:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .content-header {
            background: var(--color-surface);
            padding: 20px 30px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            margin-bottom: 30px;
        }

        .content-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: var(--color-text);
        }

        .content-header p {
            margin: 5px 0 0;
            color: var(--color-muted);
            font-size: 14px;
        }

        /* Alert Messages */
        .alert {
            border-radius: var(--radius-md);
            border: none;
            box-shadow: var(--shadow-sm);
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(37, 99, 235, 0.4);
            outline-offset: 2px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                visibility: hidden;
            }

            .sidebar.show {
                transform: translateX(0);
                visibility: visible;
            }

            .sidebar-close-btn {
                display: flex; /* Show close button on mobile */
            }

            .main-content {
                margin-left: 0;
                padding-bottom: 90px;
                /* Space for bottom nav */
            }

            .sidebar-toggle-btn {
                display: flex !important; /* Re-activate hamburger */
            }
        }

        @media (max-width: 1024px) {
            .main-content {
                padding: 24px;
            }
        }

        /* Mobile Sidebar Toggle */
        .sidebar-toggle-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: white;
            border: none;
            border-radius: 8px;
            width: 44px;
            height: 44px;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            color: var(--color-text);
            cursor: pointer;
            transition: all 0.3s;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(2px);
            z-index: 999;
            opacity: 0;
            pointer-events: none; /* Allows CSS opacity transition */
            transition: opacity 0.35s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        /* ===== BOTTOM NAVIGATION BAR (Mobile Only) ===== */
        .bottom-navbar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-top: 1px solid rgba(226, 232, 240, 0.6);
            padding: 6px 0 calc(6px + env(safe-area-inset-bottom, 0px));
            box-shadow: 0 -4px 30px rgba(15, 23, 42, 0.08);
        }

        .bottom-navbar-inner {
            display: flex;
            justify-content: space-around;
            align-items: center;
            max-width: 500px;
            margin: 0 auto;
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            text-decoration: none;
            color: var(--color-muted);
            font-size: 10px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 12px;
            transition: all 0.25s ease;
            position: relative;
            min-width: 56px;
        }

        .bottom-nav-item i {
            font-size: 20px;
            transition: all 0.25s ease;
        }

        .bottom-nav-item.active {
            color: var(--color-primary);
        }

        .bottom-nav-item.active i {
            transform: scale(1.15);
        }

        .bottom-nav-item.active::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: var(--color-primary);
            border-radius: 0 0 4px 4px;
        }

        .bottom-nav-item:hover {
            color: var(--color-primary);
            background: rgba(37, 99, 235, 0.06);
        }

        @media (max-width: 768px) {
            .bottom-navbar {
                display: block;
            }

            .main-content {
                padding-top: 20px;
            }
        }

        @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>
    <!-- Mobile Toggle Button -->
    <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="sidebar">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar" aria-label="Menu Utama" aria-hidden="false">
        <button id="sidebarClose" class="sidebar-close-btn" aria-label="Tutup Menu Navigasi">
            <i class="fas fa-times"></i>
        </button>
        <div class="sidebar-logo">
            <h4>Nexed Academy</h4>
        </div>
        @auth
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'K', 0, 1)) }}
            </div>
            <div class="user-details">
                <h6>{{ auth()->user()->name ?? 'Kampus Kerens' }}</h6>
                <small>{{ auth()->user()->email ?? 'lamongan' }}</small>
            </div>
        </div>
        @endauth
        <ul class="sidebar-nav">
            <li class="nav-item"><a href="{{ route('admin.dashboard') }}"
        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Pusat</span></a></li><li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-building"></i><span>Daftar Institusi</span></a></li><li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-clipboard-list"></i><span>Daftar Ujianku</span></a></li><li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-user-cog"></i><span>Daftar Operator</span></a></li></ul><div class="sidebar-section"><h6>Pembelajaran</h6><ul class="sidebar-nav"><li class="nav-item"><a href="{{ route('admin.tugas.index') }}"
        class="nav-link {{ request()->routeIs('admin.tugas.*') || request()->routeIs('admin.soal.*') ? 'active' : '' }}"><i class="fas fa-tasks"></i><span>Tugas</span></a></li></ul></div>@auth <form action="{{ route('logout') }}" method="POST">@csrf <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i>Keluar </button></form>@endauth </nav><!-- Main Content --><div class="main-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fas fa-check-circle me-2"></i>{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        @yield('content')
        </div>< !-- Bottom Navigation Bar (Mobile Only) --><nav class="bottom-navbar"><div class="bottom-navbar-inner"><a href="{{ route('admin.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i><span>Pusat</span></a><a href="{{ route('admin.tugas.index') }}" class="bottom-nav-item {{ request()->routeIs('admin.tugas.*') || request()->routeIs('admin.soal.*') ? 'active' : '' }}"><i class="fas fa-tasks"></i><span>Tugas</span></a><a href="/" class="bottom-nav-item"><i class="fas fa-graduation-cap"></i><span>Belajar</span></a><a href="#" class="bottom-nav-item"><i class="fas fa-user"></i><span>Profil</span></a></div></nav>< !-- Bootstrap JS --><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>< !-- jQuery --><script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>@stack('scripts')<script>
            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.getElementById('sidebar');
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebarClose = document.getElementById('sidebarClose');
                const sidebarOverlay = document.getElementById('sidebarOverlay');

                function openSidebar() {
                    sidebar.classList.add('show');
                    sidebarOverlay.classList.add('show');
                    if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'true');
                    sidebar.setAttribute('aria-hidden', 'false');
                    
                    // Trap focus
                    if (sidebarClose) sidebarClose.focus();
                    document.body.style.overflow = 'hidden'; // prevent background scrolling
                }

                function closeSidebar() {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                    if (sidebarToggle) {
                        sidebarToggle.setAttribute('aria-expanded', 'false');
                        sidebarToggle.focus();
                    }
                    sidebar.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }

                if (sidebarToggle) {
                    sidebarToggle.addEventListener('click', openSidebar);
                }

                if (sidebarClose) {
                    sidebarClose.addEventListener('click', closeSidebar);
                }

                if (sidebarOverlay) {
                    sidebarOverlay.addEventListener('click', closeSidebar);
                }

                // Keyboard Navigation (Escape to close)
                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape' && sidebar.classList.contains('show')) {
                        closeSidebar();
                    }
                });

                // Swipe Gestures
                let touchStartX = 0;
                let touchEndX = 0;

                document.addEventListener('touchstart', e => {
                    touchStartX = e.changedTouches[0].screenX;
                }, {passive: true});

                document.addEventListener('touchend', e => {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                }, {passive: true});

                function handleSwipe() {
                    // Swipe left to close
                    if (touchEndX < touchStartX - 50 && sidebar.classList.contains('show')) {
                        closeSidebar();
                    }
                    // Swipe right from edge to open
                    if (touchEndX > touchStartX + 50 && !sidebar.classList.contains('show') && touchStartX < 30) {
                        // Only open if hamburger menu is visible (mobile view)
                        const toggleDisplay = window.getComputedStyle(sidebarToggle).display;
                        if (toggleDisplay !== 'none') {
                            openSidebar();
                        }
                    }
                }
            });
        </script>
    </body>
</html>