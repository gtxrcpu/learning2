<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - E-Learning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--color-bg);
            overflow-x: hidden;
            color: var(--color-text);
        }

        /* Sidebar Container (Rail + Panel) */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 320px;
            /* Default expanded width */
            height: 100vh;
            background: white;
            border-right: 1px solid var(--color-border);
            display: flex;
            z-index: 1000;
            padding: 0;
            flex-direction: row;
            transition: width 0.3s ease;
        }

        /* Collapsed state class */
        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.collapsed .sidebar-panel {
            display: none;
        }

        /* Adjust main content margin when sidebar is collapsed */
        body.sidebar-collapsed .main-content {
            margin-left: 80px;
            transition: margin-left 0.3s ease;
        }

        /* Icon Rail */
        .sidebar-rail {
            width: 80px;
            height: 100%;
            background: #f9fafb;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 24px;
            gap: 24px;
            flex-shrink: 0;
            position: relative;
            /* Context for absolute items if needed */
        }

        .rail-header {
            /* Removed header container since toggle is moved */
            display: flex;
            justify-content: center;
            width: 100%;
            margin-bottom: 12px;
        }

        .rail-logo {
            width: 40px;
            height: 40px;
            background: #5b21b6;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        /* Floating Toggle Button */
        .btn-toggle-sidebar {
            position: absolute;
            right: -12px;
            top: 32px;
            width: 24px;
            height: 24px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            z-index: 1010;
            transition: all 0.2s;
            font-size: 10px;
        }

        .btn-toggle-sidebar:hover {
            color: var(--color-primary);
            border-color: var(--color-primary);
        }

        /* Rotate arrow when collapsed */
        .sidebar.collapsed .btn-toggle-sidebar i {
            transform: rotate(180deg);
        }

        .rail-item {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 18px;
        }

        .rail-item:hover {
            color: var(--color-text);
            background: var(--color-border);
        }

        .rail-item.active {
            background: white;
            color: var(--color-text);
            box-shadow: var(--shadow-sm);
        }

        /* Navigation Panel */
        .sidebar-panel {
            flex: 1;
            height: 100%;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            padding: 24px 20px;
            gap: 24px;
            background: white;
        }

        .sb-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sb-group-title {
            padding: 0 12px;
            margin-bottom: 8px;
            font-size: 16px;
            font-weight: 700;
            color: var(--color-text);
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
        }

        .sb-nav-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--color-muted);
            text-decoration: none;
            transition: all 0.2s;
            font-size: 14px;
            font-weight: 500;
        }

        .sb-nav-item:hover {
            background: var(--color-bg);
            color: var(--color-text);
        }

        .sb-nav-item.active {
            background: #f1f5f9;
            color: var(--color-text);
            font-weight: 600;
        }

        .sb-nav-item i {
            width: 24px;
            margin-right: 12px;
            font-size: 16px;
            color: inherit;
        }

        /* Rail Profile at Bottom */
        .rail-profile {
            margin-top: auto;
            padding-top: 12px;
        }

        .rail-profile-trigger {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .rail-profile-trigger:hover {
            transform: scale(1.1);
        }

        .rail-profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Hide sidebar panel profile styles - no longer needed */
        .sidebar-profile {
            display: none;
        }

        /* Header Title */
        .header-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--color-text);
            margin: 0;
        }

        /* Main Content */
        .main-content {
            margin-left: 320px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Top Header */
        .top-header {
            background: var(--color-surface);
            border-bottom: 1px solid var(--color-border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .workspace-name {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #111827;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-header {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .btn-upload {
            background: white;
            border: 1px solid var(--color-border);
            color: var(--color-text);
        }

        .btn-upload:hover {
            background: var(--color-bg);
        }

        .btn-create {
            background: var(--color-primary);
            color: white;
        }

        .btn-create:hover {
            background: var(--color-primary-600);
        }

        /* Tab Navigation */
        .tab-nav {
            background: var(--color-surface);
            padding: 0 32px;
            display: flex;
            gap: 32px;
            border-bottom: 1px solid var(--color-border);
        }

        .tab-item {
            padding: 16px 0;
            color: var(--color-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .tab-item:hover {
            color: var(--color-text);
        }

        .tab-item.active {
            color: var(--color-primary);
            border-bottom-color: var(--color-primary);
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(37, 99, 235, 0.4);
            outline-offset: 2px;
        }

        @media (max-width: 1024px) {
            .top-header {
                padding: 14px 20px;
            }

            .tab-nav {
                padding: 0 20px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }
        }
        }

        /* Mobile Toggle & Overlay */
        .mobile-toggle-btn {
            position: fixed;
            top: 14px;
            left: 14px;
            z-index: 1100;
            background: white;
            border: none;
            border-radius: 8px;
            width: 40px;
            height: 40px;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            color: var(--color-text);
            cursor: pointer;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        @media (max-width: 768px) {
            .mobile-toggle-btn {
                display: flex;
            }

            .sidebar {
                transform: translateX(-100%);
                width: 320px !important;
                /* Force full width on mobile when shown */
            }

            .sidebar.mobile-show {
                transform: translateX(0) !important;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .top-header {
                padding-left: 60px;
                /* Space for button */
            }

            .tab-nav {
                overflow-x: auto;
                flex-wrap: nowrap;
                white-space: nowrap;
                padding-bottom: 6px;
                -webkit-overflow-scrolling: touch;
            }

            .tab-nav::-webkit-scrollbar {
                height: 4px;
            }

            .tab-nav::-webkit-scrollbar-thumb {
                background: var(--color-border);
                border-radius: 4px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle-btn" id="mobileSidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Floating Toggle Button -->
        <button class="btn-toggle-sidebar" onclick="toggleSidebar()" title="Toggle Menu">
            <i class="fas fa-chevron-left"></i>
        </button>

        <!-- Icon Rail -->
        <div class="sidebar-rail">
            <div class="rail-header">
                <div class="rail-logo">
                    <i class="fas fa-shapes"></i>
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}"
                class="rail-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Home">
                <i class="fas fa-home"></i>
            </a>
            <a href="#" class="rail-item" title="Search">
                <i class="fas fa-search"></i>
            </a>
            <a href="{{ route('admin.reports.index', ['tab' => 'learners']) }}"
                class="rail-item {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}" title="Analytics">
                <i class="fas fa-chart-line"></i>
            </a>
            <a href="{{ route('admin.learning-content.index', ['tab' => 'courses']) }}"
                class="rail-item {{ request()->routeIs('admin.learning-content.index') ? 'active' : '' }}"
                title="Library">
                <i class="fas fa-book"></i>
            </a>
            <a href="{{ route('admin.reports.index', ['tab' => 'users']) }}"
                class="rail-item {{ request()->routeIs('admin.reports.index') && request('tab') === 'users' ? 'active' : '' }}"
                title="Users">
                <i class="far fa-user"></i>
            </a>
            <!-- Management Icon (Active if active in panel) -->
            <a href="{{ route('admin.learning-content.index', ['tab' => 'courses']) }}"
                class="rail-item {{ request()->routeIs('admin.learning-content.index') || request()->routeIs('admin.tugas.*') || request()->routeIs('admin.soal.*') ? 'active' : '' }}"
                title="Management">
                <i class="fas fa-chart-pie"></i>
            </a>
            <a href="{{ route('admin.tugas.index') }}"
                class="rail-item {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}" title="Tasks">
                <i class="fas fa-clipboard-check"></i>
            </a>
            <a href="{{ route('admin.courses.index') }}"
                class="rail-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" title="Courses">
                <i class="fas fa-graduation-cap"></i>
            </a>
            <a href="{{ route('admin.bundles.index') }}"
                class="rail-item {{ request()->routeIs('admin.bundles.*') ? 'active' : '' }}" title="Bundles">
                <i class="fas fa-layer-group"></i>
            </a>
            <a href="{{ route('admin.payment-dashboard.index') }}"
                class="rail-item {{ request()->routeIs('admin.payment-dashboard.*') || request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                title="Payment">
                <i class="fas fa-credit-card"></i>
            </a>

            <!-- Profile at Bottom of Rail -->
            <div class="rail-profile">
                <div class="dropdown dropup">
                    <div class="rail-profile-trigger" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                        title="{{ auth()->user()->name }}">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff"
                            alt="Profile" class="rail-profile-avatar" loading="lazy" decoding="async">
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <div class="dropdown-header">
                                <strong>{{ auth()->user()->name }}</strong>
                                <div class="small text-muted">{{ auth()->user()->email }}</div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('settings') }}"><i
                                    class="fas fa-cog me-2 text-secondary"></i>Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Navigation Panel -->
        <div class="sidebar-panel">
            <!-- Reports Section -->
            <div class="sb-group">
                <a href="{{ route('admin.reports.index', ['tab' => 'learners']) }}" class="sb-group-title">Reports</a>
                <a href="{{ route('admin.reports.index', ['tab' => 'learners']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.reports.index') && request('tab', 'learners') === 'learners' ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Learners</span>
                </a>
                <a href="{{ route('admin.reports.index', ['tab' => 'leaderboards']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.reports.index') && request('tab') === 'leaderboards' ? 'active' : '' }}">
                    <i class="fas fa-trophy"></i>
                    <span>Leaderboards</span>
                </a>
                <a href="{{ route('admin.reports.index', ['tab' => 'users']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.reports.index') && request('tab') === 'users' ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </div>

            <!-- Learning Content Section -->
            <div class="sb-group">
                <a href="{{ route('admin.learning-content.index', ['tab' => 'courses']) }}" class="sb-group-title">
                    Learning content
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 12px; color: #9ca3af;"></i>
                </a>
                <a href="{{ route('admin.learning-content.index', ['tab' => 'courses']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.learning-content.index') && request('tab', 'courses') === 'courses' ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i>
                    <span>Course</span>
                </a>
                <a href="{{ route('admin.learning-content.index', ['tab' => 'pages']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.learning-content.index') && request('tab') === 'pages' ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Page</span>
                </a>
                <a href="{{ route('admin.learning-content.index', ['tab' => 'assignments']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.learning-content.index') && request('tab') === 'assignments' ? 'active' : '' }}">
                    <i class="fas fa-file-signature"></i>
                    <span>Assignment</span>
                </a>
                <a href="{{ route('admin.tugas.index') }}"
                    class="sb-nav-item {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-question"></i>
                    <span>Tryout</span>
                </a>
                <a href="{{ route('admin.soal.index') }}"
                    class="sb-nav-item {{ request()->routeIs('admin.soal.*') ? 'active' : '' }}">
                    <i class="fas fa-list-check"></i>
                    <span>Questions</span>
                </a>
                <a href="{{ route('admin.courses.index') }}"
                    class="sb-nav-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Course Management</span>
                </a>
                <a href="{{ route('admin.bundles.index') }}"
                    class="sb-nav-item {{ request()->routeIs('admin.bundles.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i>
                    <span>Bundle / Paket</span>
                </a>
                <a href="{{ route('admin.payment-dashboard.index') }}"
                    class="sb-nav-item {{ request()->routeIs('admin.payment-dashboard.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>Payment Dashboard</span>
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="sb-nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i>
                    <span>Manajemen Order</span>
                </a>
                <a href="{{ route('admin.learning-content.index', ['tab' => 'paths']) }}"
                    class="sb-nav-item {{ request()->routeIs('admin.learning-content.index') && request('tab') === 'paths' ? 'active' : '' }}">
                    <i class="fas fa-route"></i>
                    <span>Learning Path</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div class="header-left">
                <h1 class="header-title">@yield('title', 'Admin Dashboard')</h1>
            </div>
            <div class="header-right">
                @hasSection('header_actions')
                    @yield('header_actions')
                @else
                    <a href="{{ route('admin.tugas.create') }}" class="btn-header btn-upload"
                        style="text-decoration: none;">
                        <i class="fas fa-image me-1"></i> Upload Cover
                    </a>
                    <div class="dropdown d-inline">
                        <button class="btn-header btn-create dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-plus me-1"></i> Create
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.tugas.create') }}"><i
                                        class="fas fa-book me-2"></i>Buat Tryout</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.soal.index') }}"><i
                                        class="fas fa-list-check me-2"></i>Buat Soal</a></li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tab Navigation (Can be overridden by content if needed, but useful as default) -->
        <div class="tab-nav">
            <a href="{{ route('admin.dashboard') }}"
                class="tab-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.tugas.index') }}"
                class="tab-item {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}">Tryouts</a>
            <a href="{{ route('admin.soal.index') }}"
                class="tab-item {{ request()->routeIs('admin.soal.*') ? 'active' : '' }}">Questions</a>
            <a href="{{ route('admin.reports.index') }}"
                class="tab-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">Reports</a>
            <a href="{{ route('admin.learning-content.index') }}"
                class="tab-item {{ request()->routeIs('admin.learning-content.*') ? 'active' : '' }}">Learning
                Content</a>
            <a href="{{ route('admin.courses.index') }}"
                class="tab-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">Course Management</a>
            <a href="{{ route('admin.bundles.index') }}"
                class="tab-item {{ request()->routeIs('admin.bundles.*') ? 'active' : '' }}">Bundle / Paket</a>
        </div>

        @yield('content')
    </div>

    <!-- Sidebar Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const body = document.body;
            sidebar.classList.toggle('collapsed');
            body.classList.toggle('sidebar-collapsed');

            // Optional: Save state to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebar_collapsed', isCollapsed);
        }

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('mobile-show');
            overlay.classList.toggle('show');
        }

        document.getElementById('mobileSidebarToggle').addEventListener('click', toggleMobileSidebar);
        document.getElementById('sidebarOverlay').addEventListener('click', toggleMobileSidebar);

        // Restore state on load
        document.addEventListener('DOMContentLoaded', () => {
            const isCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
            if (isCollapsed) {
                toggleSidebar();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>