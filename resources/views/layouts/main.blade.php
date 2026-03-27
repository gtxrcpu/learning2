<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nexed Academy - E-Learning Platform')</title>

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
            background: var(--color-bg);
            margin: 0;
            padding: 0;
            color: var(--color-text);
        }

        /* Header - Enhanced */
        .main-header {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 0;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--color-border);
        }

        .nav-row {
            border-top: 1px solid var(--color-border);
            padding: 0;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            color: var(--color-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .logo:hover {
            transform: translateY(-1px);
        }

        .nav-menu {
            display: flex;
            gap: 0;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-menu li {
            margin: 0;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--color-muted);
            font-weight: 500;
            padding: 14px 24px;
            display: block;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            font-size: 14px;
            position: relative;
        }

        .nav-menu a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 80%;
            height: 3px;
            background: var(--color-primary);
            border-radius: 3px 3px 0 0;
            transition: transform 0.3s ease;
        }

        .nav-menu a:hover::before,
        .nav-menu a.active::before {
            transform: translateX(-50%) scaleX(1);
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--color-text);
        }

        .search-bar {
            position: relative;
            width: 500px;
            max-width: 100%;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: 2px solid var(--color-border);
            border-radius: var(--radius-md);
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            height: 48px;
        }

        .search-bar input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
            transform: translateY(-1px);
        }

        .ask-ai-btn {
            position: absolute;
            left: 6px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--color-primary);
            color: white;
            border: none;
            padding: 0 16px;
            height: 36px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);
            z-index: 2;
        }

        .ask-ai-btn:hover {
            transform: translateY(-50%) scale(1.02);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }

        .search-icon-btn {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--color-primary);
            color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .search-icon-btn:hover {
            background: var(--color-primary-600);
            transform: translateY(-50%) scale(1.05);
        }

        .user-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .icon-btn {
            background: var(--color-bg);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            font-size: 18px;
            color: var(--color-muted);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-btn:hover {
            background: var(--color-border);
            color: var(--color-text);
            transform: translateY(-2px);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--color-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .user-avatar:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        /* Main Content - Enhanced Fluid Layout */
        .main-container {
            max-width: 100%;
            margin: 0;
            padding: 24px 40px;
            width: 100%;
            background: var(--color-bg);
        }

        .content-wrapper {
            display: flex;
            gap: 40px;
            max-width: 1800px;
            /* Prevent it from getting TOO wide on ultrawide monitors */
            margin: 0 auto;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            /* Fix flexbox overflow issues */
        }

        .sidebar {
            width: 320px;
            flex-shrink: 0;
        }

        /* Welcome Section - Upgraded */
        .welcome-section {
            margin-bottom: 36px;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--color-text);
            letter-spacing: -0.5px;
        }

        .welcome-subtitle {
            color: var(--color-muted);
            font-size: 15px;
            margin-bottom: 0;
        }

        /* Stats Cards - Premium Design */
        .stats-cards {
            display: flex;
            gap: 20px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: var(--color-surface);
            padding: 24px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
            transition: all 0.3s ease;
            border: 1px solid var(--color-border);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--color-primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-icon {
            font-size: 32px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--color-text);
            letter-spacing: -0.5px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--color-muted);
            font-weight: 500;
        }

        /* Feature Banner - Modern */
        .feature-banner {
            background: #ecfdf3;
            padding: 24px 28px;
            border-radius: 16px;
            margin-bottom: 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #bbf7d0;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .feature-banner:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .new-badge {
            background: var(--color-success);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.3);
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--color-text);
            letter-spacing: -0.3px;
        }

        .view-all {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .view-all:hover {
            background: rgba(37, 99, 235, 0.1);
            color: var(--color-primary-600);
        }

        /* Course Cards - Premium */
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            /* Wider Minimum Width */
            gap: 28px;
            margin-bottom: 40px;
        }

        .course-card {
            background: var(--color-surface);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--color-border);
        }

        .course-card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
            transform: translateY(-6px);
        }

        .course-image {
            width: 100%;
            height: 200px;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            position: relative;
            color: var(--color-primary);
        }

        .materials-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .course-body {
            padding: 24px;
        }

        .course-type {
            font-size: 12px;
            color: var(--color-primary);
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .course-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--color-text);
            margin-bottom: 16px;
            line-height: 1.4;
            letter-spacing: -0.2px;
        }

        .course-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tag {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            background: var(--color-bg);
            color: var(--color-muted);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tag:hover {
            background: var(--color-border);
            color: var(--color-text);
        }

        /* Sidebar Widgets - Enhanced */
        .widget {
            background: var(--color-surface);
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 20px;
            border: 1px solid var(--color-border);
            transition: all 0.3s ease;
        }

        .widget:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .widget-title {
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--color-text);
            font-size: 15px;
            letter-spacing: -0.2px;
        }

        .widget-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
            padding: 12px;
            background: var(--color-bg);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .widget-stat:hover {
            background: var(--color-border);
        }

        .widget-icon {
            font-size: 28px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .progress-bar {
            background: var(--color-border);
            height: 10px;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .progress-fill {
            background: var(--color-primary);
            height: 100%;
            border-radius: 10px;
            transition: width 0.6s ease;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
        }

        /* Buttons - Premium */
        .btn-primary {
            background: var(--color-primary);
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        .btn-success {
            background: var(--color-success);
            border: none;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(22, 163, 74, 0.4);
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(37, 99, 235, 0.4);
            outline-offset: 2px;
        }

        /* Profile Dropdown Animations */
        .dropdown-menu {
            animation: dropdownFadeIn 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-origin: top right;
        }

        @keyframes dropdownFadeIn {
            0% {
                opacity: 0;
                transform: scale(0.9) translateY(-10px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .dropdown-item {
            transition: all 0.2s ease;
        }

        .dropdown-item:active {
            transform: scale(0.98);
        }

        .profile-chevron {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [aria-expanded="true"] .profile-chevron {
            transform: rotate(-180deg);
        }

        @media (max-width: 1024px) {
            .main-container {
                padding: 20px 24px;
            }

            .content-wrapper {
                gap: 24px;
            }

            .course-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 16px;
            }

            .content-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .stats-cards {
                flex-direction: column;
            }

            .feature-banner {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .search-bar {
                width: 100%;
            }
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

        /* ===== MOBILE-FIRST RESPONSIVE ===== */
        @media (max-width: 768px) {

            /* Show bottom nav */
            .bottom-navbar {
                display: block;
            }

            /* Hide desktop nav row */
            .nav-row {
                display: none !important;
            }

            /* Simplified mobile header */
            .main-header {
                padding: 0;
                box-shadow: 0 1px 4px rgba(15, 23, 42, 0.06);
            }

            .desktop-search {
                display: none;
            }

            /* 
            Icon Buttons are now kept visible on mobile by default.
            Chat and Notification icons stick together seamlessly.
            */

            .user-actions .d-none {
                display: none !important;
            }

            /* Content needs bottom padding for nav bar */
            .main-container {
                padding: 16px 16px 90px 16px;
            }

            .content-wrapper {
                flex-direction: column;
                gap: 24px;
            }

            .sidebar {
                width: 100%;
            }

            .stats-cards {
                flex-direction: column;
            }

            .feature-banner {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .course-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .welcome-title {
                font-size: 24px;
            }

            .section-title {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .logo span {
                font-size: 18px;
            }

            .main-container {
                padding: 12px 12px 90px 12px;
            }

            .stat-card {
                padding: 16px;
            }

            .course-body {
                padding: 16px;
            }

            .widget {
                padding: 16px;
                border-radius: 14px;
            }
        }
    </style>

    <style>
        /* ===== GLOBAL NAVBAR LIVE SEARCH ===== */
        .global-search-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
            z-index: 3000;
            overflow: hidden;
            animation: dropIn 0.18s ease;
            max-height: 380px;
            overflow-y: auto;
            text-align: left;
        }

        .global-search-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 18px;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: inherit;
            transition: background 0.12s;
        }

        .global-search-item:last-child {
            border-bottom: none;
        }

        .global-search-item:hover {
            background: #f8fafc;
        }

        .gs-thumb {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7c3aed;
            font-size: 18px;
        }

        .gs-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .gs-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.3;
        }

        .gs-meta {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .gs-no-result {
            padding: 24px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        @keyframes ring-bell {
            0% {
                transform: rotate(0);
            }

            10% {
                transform: rotate(15deg);
            }

            20% {
                transform: rotate(-10deg);
            }

            30% {
                transform: rotate(10deg);
            }

            40% {
                transform: rotate(-5deg);
            }

            50% {
                transform: rotate(2deg);
            }

            60% {
                transform: rotate(-1deg);
            }

            70% {
                transform: rotate(0);
            }

            100% {
                transform: rotate(0);
            }
        }

        .bell-ringing i {
            animation: ring-bell 1s ease 1;
            color: var(--primary-accent, #7c3aed) !important;
            display: inline-block;
        }

        .notification-active::after {
            content: '';
            position: absolute;
            top: 2px;
            right: 4px;
            width: 8px;
            height: 8px;
            background-color: #ef4444;
            border-radius: 50%;
            border: 2px solid white;
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container-fluid px-3 px-md-4">
            <!-- Top Row: Logo, Search, Actions -->
            <div class="d-flex align-items-center justify-content-between py-3">
                <a href="/" class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Nexed Academy</span>
                </a>

                <div class="d-flex align-items-center gap-3">
                    <div class="search-bar desktop-search position-relative">
                        <input type="search" placeholder="Search courses..." id="desktopGlobalSearchInput"
                            autocomplete="off">
                        <button class="search-icon-btn">
                            <i class="fas fa-search"></i>
                        </button>
                        <div class="global-search-dropdown" id="desktopGlobalSearchDropdown" style="display:none;">
                        </div>
                    </div>

                    <div class="user-actions">
                        @php
                            $cartItems = auth()->check() ? auth()->user()->cartItems()->with('course')->get() : collect();
                            $cartCount = auth()->check() ? $cartItems->count() : 0;
                        @endphp
                        <div class="dropdown" id="cartDropdownContainer">
                            <button class="icon-btn position-relative" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside" style="border:none;">
                                <i class="fas fa-shopping-cart"></i>
                                @if($cartCount > 0)
                                    <span class="position-absolute translate-middle badge rounded-pill bg-danger"
                                        style="top: 8px; right: -12px; font-size: 9px; padding: 3px 5px;">
                                        {{ $cartCount }}
                                        <span class="visually-hidden">items in cart</span>
                                    </span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end mt-2 border-0 shadow-lg p-0" style="width: 360px; border-radius: 16px; overflow: hidden;">
                                <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between text-dark">
                                    <h6 class="mb-0 fw-bold" style="font-size: 15px;">Keranjang Belanja <span class="badge bg-primary ms-1" style="font-size:10px">{{ $cartCount }}</span></h6>
                                    <a href="{{ route('cart.index') }}" class="text-primary text-decoration-none small fw-bold">Detail</a>
                                </div>
                                <div class="bg-light custom-scrollbar" style="max-height: 380px; overflow-y: auto;">
                                    @if($cartCount > 0)
                                        @php $cartSubtotal = 0; @endphp
                                        <div class="d-flex flex-column p-2 gap-2">
                                            @foreach($cartItems as $item)
                                                @php 
                                                                                            $price = $item->course->price ?? 149000;
                                                    $cartSubtotal += $price; 
                                                @endphp
                                                <div class="d-flex gap-3 position-relative bg-white p-2 rounded-3" style="box-shadow: 0 2px 8px rgba(0,0,0,0.02); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)';" onmouseout="this.style.transform='translateY(0)';">
                                                    <img src="{{ $item->course->cover_url ?? asset('assets/img/default-cover.jpg') }}" alt="Course Cover" style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px; flex-shrink: 0; background: #e2e8f0;">
                                                    <div class="flex-grow-1 min-w-0 d-flex flex-column justify-content-center pe-4">
                                                        <h6 class="mb-1 text-truncate fw-bold text-dark" style="font-size: 13.5px; line-height: 1.3;">{{ $item->course->judul }}</h6>
                                                        <div class="text-primary fw-bold" style="font-size: 13px;">Rp {{ number_format($price, 0, ',', '.') }}</div>
                                                    </div>
                                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="position-absolute align-self-center pe-2" style="right: 5px; top: 50%; transform: translateY(-50%);">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn p-1 text-muted border-0 bg-transparent btn-trash-hover" title="Hapus" style="transition: color 0.1s;" onmouseover="this.classList.remove('text-muted'); this.classList.add('text-danger');" onmouseout="this.classList.add('text-muted'); this.classList.remove('text-danger');">
                                                            <i class="far fa-trash-alt" style="font-size: 14px;"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="d-flex flex-column align-items-center justify-content-center text-center p-4 py-5 bg-white">
                                            <div style="width: 65px; height: 65px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                                <i class="fas fa-shopping-cart text-slate-400 fs-3 opacity-50"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">Keranjang Kosong</h6>
                                            <p class="text-secondary mb-3" style="font-size: 12.5px;">Yuk mulai cari kelas terbaik dan isi keranjang ini.</p>
                                            <a href="{{ url('/catalog') }}" class="btn btn-sm btn-primary px-4 fw-bold" style="border-radius: 20px;">Cari Kelas</a>
                                        </div>
                                    @endif
                                </div>
                                @if($cartCount > 0)
                                    <div class="p-3 bg-white border-top shadow-sm position-relative z-index-1">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-secondary small fw-semibold">Total Tagihan</span>
                                            <span class="fs-5 fw-black text-dark">Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</span>
                                        </div>
                                        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 fw-bold border-0 d-block text-center text-white text-decoration-none" style="background: #2563eb; border-radius: 12px; padding: 12px 0;">
                                            Checkout Sekarang
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <button class="icon-btn position-relative" id="chatbotToggleBtn" title="Asisten Belajar">
                            <i class="far fa-comment-dots"></i>
                        </button>
                        <div class="dropdown" id="notifDropdownContainer">
                            <button class="icon-btn position-relative" id="globalNotifBtn" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                <i class="far fa-bell" id="globalNotifIcon"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end mt-2 border-0 shadow-lg p-0" style="width: 320px; border-radius: 12px; overflow: hidden;">
                                <div class="p-3 bg-primary text-white d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0 fw-bold">Notifikasi</h6>
                                    <i class="fas fa-cog" style="font-size: 14px; cursor: pointer;" title="Pengaturan Notifikasi"></i>
                                </div>
                                <div id="notifEnableBanner" class="bg-light p-2 text-center" style="display: none; border-bottom: 1px solid #e2e8f0;">
                                    <span class="small text-muted mb-1 d-block">Aktifkan notifikasi desktop?</span>
                                    <button class="btn btn-sm btn-outline-primary py-1 px-3 w-100 fw-bold" style="border-radius: 8px; font-size: 12px;" id="enableNotifBtn">Tentu, Aktifkan</button>
                                </div>
                                <div class="custom-scrollbar" style="max-height: 320px; overflow-y: auto;">
                                    <a href="#" class="dropdown-item p-3 border-bottom d-flex gap-3 align-items-start" style="white-space: normal; transition: background 0.2s;">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                            <i class="fas fa-gift"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 text-dark fs-6 fw-bold" style="line-height: 1.2;">Diskon Special 50%!</h6>
                                            <p class="mb-0 text-muted small" style="line-height: 1.4;">Nikmati potongan 50% untuk pembelian Bundle Course Mastery khusus untuk Anda minggu ini.</p>
                                            <small class="text-primary mt-1 d-block fw-bold" style="font-size: 11px;">Baru saja</small>
                                        </div>
                                    </a>
                                    <a href="#" class="dropdown-item p-3 border-bottom d-flex gap-3 align-items-start" style="white-space: normal; transition: background 0.2s;">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 text-dark fs-6 fw-bold" style="line-height: 1.2;">Pembayaran Berhasil</h6>
                                            <p class="mb-0 text-muted small" style="line-height: 1.4;">Pembelian modul ReactJS Masterclass telah berhasil dikonfirmasi dan dapat diakses.</p>
                                            <small class="text-muted mt-1 d-block" style="font-size: 11px;">2 Hari yang lalu</small>
                                        </div>
                                    </a>
                                    <a href="#" class="dropdown-item p-3 d-flex gap-3 align-items-start" style="white-space: normal; transition: background 0.2s;">
                                        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 text-dark fs-6 fw-bold" style="line-height: 1.2;">Fitur Baru Hadir</h6>
                                            <p class="mb-0 text-muted small" style="line-height: 1.4;">Cek fitur AI yang baru saja rilis di dashboard kamu bulan ini.</p>
                                            <small class="text-muted mt-1 d-block" style="font-size: 11px;">1 Minggu lalu</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="p-2 border-top text-center bg-light">
                                    <a href="#" class="text-primary fw-bold text-decoration-none" style="font-size: 13px;">Lihat Semua Notifikasi</a>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown">
                            <div class="d-flex align-items-center gap-2" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false" style="cursor: pointer;">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff"
                                    alt="Profile" class="rounded-3" width="40" height="40" loading="lazy"
                                    decoding="async">
                                <div class="d-none d-md-block text-start">
                                    <div style="font-size: 14px; font-weight: 600; color: #1e293b; line-height: 1.2;">
                                        {{ Str::limit(auth()->user()->name, 15) }}
                                    </div>
                                    <div style="font-size: 11px; color: #64748b;">Student</div>
                                </div>
                                <i class="fas fa-chevron-down ms-1 text-muted profile-chevron"
                                    style="font-size: 12px;"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end mt-2 border-0 shadow-lg p-2"
                                style="border-radius: 12px; min-width: 200px;">
                                <li>
                                    <div class="dropdown-header px-2 py-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                                                <div class="small text-muted">{{ auth()->user()->email }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-2">
                                </li>
                                <li><a class="dropdown-item rounded px-2 py-2" href="{{ route('settings') }}"><i
                                            class="fas fa-cog me-2 text-secondary" style="width: 20px;"></i>Settings</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-2">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded px-2 py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2" style="width: 20px;"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Search Bar (Only visible on mobile) -->
            <div class="d-block d-md-none pb-3 px-1">
                <div class="search-bar position-relative w-100">
                    <input type="search" id="mobileGlobalSearchInput" placeholder="Search courses..." class="w-100 bg-light border-0"
                        style="border-radius: 12px; height: 44px; padding: 10px 45px 10px 16px;" autocomplete="off">
                    <button class="search-icon-btn" style="height: 32px; width: 32px; right: 6px;">
                        <i class="fas fa-search" style="font-size: 13px;"></i>
                    </button>
                    <div class="global-search-dropdown" id="mobileGlobalSearchDropdown" style="display:none;"></div>
                </div>
            </div>

            <!-- Bottom Row: Navigation -->
            <div class="nav-row" id="navRow">
                <ul class="nav-menu">
                    <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('my-learning') }}"
                            class="{{ request()->routeIs('my-learning') ? 'active' : '' }}">My Learning</a></li>
                    <li><a href="/catalog" class="{{ request()->is('catalog') ? 'active' : '' }}">Catalog</a></li>
                    <li><a href="/favorites" class="{{ request()->is('favorites') ? 'active' : '' }}">Favorites <span
                                class="badge bg-secondary ms-1">1</span></a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-container">
        @yield('content')
    </div>

    <!-- Bottom Navigation Bar (Mobile Only) -->
    <nav class="bottom-navbar">
        <div class="bottom-navbar-inner">
            <a href="/" class="bottom-nav-item {{ request()->is('/') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('my-learning') }}"
                class="bottom-nav-item {{ request()->routeIs('my-learning') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i>
                <span>Learning</span>
            </a>
            <a href="/catalog" class="bottom-nav-item {{ request()->is('catalog') ? 'active' : '' }}">
                <i class="fas fa-compass"></i>
                <span>Catalog</span>
            </a>

            <a href="/favorites" class="bottom-nav-item {{ request()->is('favorites') ? 'active' : '' }}">
                <i class="fas fa-heart"></i>
                <span>Favorites</span>
            </a>
            <a href="{{ route('leaderboard') }}"
                class="bottom-nav-item {{ request()->routeIs('leaderboard') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i>
                <span>Ranking</span>
            </a>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    @stack('scripts')
    
    {{-- ===== GLOBAL COURSE SEARCH JS ===== --}}
    @php
        // Only queries courses if the user is authenticated (student usually)
        $globalSearchCourses = collect();
        if (auth()->check()) {
            $globalSearchCourses = \App\Models\Tugas::with('sesi')
                ->where('status', true)
                ->where('tipe', 'latihan')
                ->get()
                ->map(fn($c) => [
                    'id' => $c->id,
                    'title' => $c->judul,
                    'url' => route('course.show', $c->id),
                    'thumb' => $c->cover_image ? $c->cover_url : null,
                    'soal' => $c->sesi ? $c->sesi->sum('jumlah_soal') : 0,
                ])->values();
        }
    @endphp

    @auth
        <script>
        // Notification Bell Logic
        document.addEventListener('DOMContentLoaded', () => {
            const notifBtn = document.getElementById('globalNotifBtn');
            const enableBanner = document.getElementById('notifEnableBanner');
            const enableBtn = document.getElementById('enableNotifBtn');

            if (notifBtn) {
                // Set unread red dot if permission not yet granted
                if (window.Notification && Notification.permission !== "granted" && Notification.permission !== "denied") {
                     notifBtn.classList.add('notification-active');
                     if(enableBanner) enableBanner.style.display = 'block';
                }

                notifBtn.addEventListener('show.bs.dropdown', () => {
                    // Remove red dot active state when opening drop down
                    notifBtn.classList.remove('notification-active');
                    notifBtn.classList.remove('bell-ringing');
                });

                if(enableBtn) {
                    enableBtn.addEventListener('click', async () => {
                        if (!("Notification" in window)) {
                            alert("Browser ini tidak mendukung notifikasi desktop.");
                            return;
                        }

                        if (Notification.permission !== "denied") {
                            const permission = await Notification.requestPermission();
                            if (permission === "granted") {
                                enableBanner.style.display = 'none';
                                new Notification("Nexed Academy", {
                                    body: "Yeeay! Notifikasi berhasil diaktifkan!",
                                    icon: "https://ui-avatars.com/api/?name=Nexed&background=2563eb&color=fff"
                                });
                            }
                        } else {
                            alert("Izin notifikasi telah ditolak sebelumnya. Silakan izinkan melalui pengaturan situs di browser Anda.");
                        }
                    });
                }
            }
        });

        (function() {
            const COURSES = {!! json_encode($globalSearchCourses) !!};

            function escHtml(s) {
                return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            function highlight(text, query) {
                if (!query) return escHtml(text);
                const idx = text.toLowerCase().indexOf(query.toLowerCase());
                if (idx === -1) return escHtml(text);
                return escHtml(text.slice(0, idx))
                    + '<mark style="background:#ede9fe;color:#6d28d9;border-radius:3px;padding:0 2px;">' + escHtml(text.slice(idx, idx + query.length)) + '</mark>'
                    + escHtml(text.slice(idx + query.length));
            }

            function buildDropdownHtml(query) {
                const q = query.trim().toLowerCase();
                const matches = COURSES.filter(c => c.title.toLowerCase().includes(q)).slice(0, 6);

                if (!matches.length) {
                    return '<div class="gs-no-result"><i class="fas fa-search-minus me-2"></i>Tidak ada course yang cocok</div>';
                }

                return matches.map(c => `
                    <a class="global-search-item" href="${escHtml(c.url)}" role="option">
                        <div class="gs-thumb">
                            ${c.thumb ? `<img src="${escHtml(c.thumb)}" alt="" loading="lazy">` : '<i class="fas fa-laptop-code"></i>'}
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div class="gs-title">${highlight(c.title, query.trim())}</div>
                            <div class="gs-meta"><i class="fas fa-cubes me-1"></i>${c.soal} Soal</div>
                        </div>
                    </a>
                `).join('');
            }

            function setupSearch(inputId, dropdownId) {
                const input = document.getElementById(inputId);
                const dropdown = document.getElementById(dropdownId);
                if (!input || !dropdown) return;

                let hideTimer;

                input.addEventListener('input', () => {
                    const val = input.value;
                    if (!val.trim()) {
                        dropdown.style.display = 'none';
                        return;
                    }
                    dropdown.innerHTML = buildDropdownHtml(val);
                    dropdown.style.display = 'block';
                });

                input.addEventListener('focus', () => {
                    const val = input.value;
                    if (val.trim()) {
                        dropdown.innerHTML = buildDropdownHtml(val);
                        dropdown.style.display = 'block';
                    }
                });

                input.addEventListener('blur', () => {
                    hideTimer = setTimeout(() => { dropdown.style.display = 'none'; }, 200);
                });

                dropdown.addEventListener('mousedown', () => clearTimeout(hideTimer));

                input.addEventListener('keydown', e => {
                    if (e.key === 'Escape') {
                        input.value = '';
                        dropdown.style.display = 'none';
                        input.blur();
                    }
                });
            }

            setupSearch('desktopGlobalSearchInput', 'desktopGlobalSearchDropdown');
            setupSearch('mobileGlobalSearchInput', 'mobileGlobalSearchDropdown');
        })();
        </script>
    @endauth

    <!-- Chatbot Component -->
    @include('components.chatbot')
</body>

</html>