@extends('layouts.main')

@section('title', 'Catalog')

@push('styles')
    <style>
        /* Base Variables & Utilities */
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #64748b;
            --dark: #0f172a;
            --surface: #ffffff;
            --background: #f8fafc;
            --border-color: #e2e8f0;
            --spacing-md: 24px;
            --radius-lg: 20px;
            --radius-md: 14px;
            --transition-spring: cubic-bezier(0.175, 0.885, 0.32, 1.275);
            --transition-smooth: cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* Typography & Hierarchy */
        .section-title {
            font-size: clamp(20px, 3vw, 24px);
            font-weight: 700;
            color: var(--dark);
            margin-bottom: var(--spacing-md);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::before {
            content: '';
            display: block;
            width: 4px;
            height: 24px;
            background: var(--primary);
            border-radius: 4px;
        }

        /* Catalog Hero Area */
        .catalog-hero {
            background: #ffffff;
            border-radius: var(--radius-lg);
            padding: clamp(30px, 6vw, 40px);
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }

        .hero-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .shape-blob {
            position: absolute;
            z-index: 1;
            opacity: 0.8;
            animation: organicFloat 15s infinite cubic-bezier(0.4, 0, 0.2, 1);
        }

        .shape-blob.primary {
            top: -20%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: #e0e7ff;
            /* Solid very light indigo */
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        }

        .shape-blob.secondary {
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: #f1f5f9;
            /* Solid light slate */
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation-delay: -5s;
            animation-duration: 20s;
            animation-direction: reverse;
        }

        .shape-blob.accent {
            top: 30%;
            left: 30%;
            width: 300px;
            height: 300px;
            background: #dbeafe;
            /* Solid light blue */
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: -2s;
            animation-duration: 12s;
            opacity: 0.6;
        }

        @keyframes organicFloat {

            0%,
            100% {
                transform: translate(0, 0) scale(1) rotate(0deg);
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            }

            33% {
                transform: translate(3%, 3%) scale(1.02) rotate(3deg);
                border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%;
            }

            66% {
                transform: translate(-3%, 5%) scale(0.98) rotate(-3deg);
                border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%;
            }
        }

        .catalog-hero-content {
            position: relative;
            z-index: 2;
        }

        .catalog-hero-title {
            font-size: clamp(32px, 5vw, 42px);
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .catalog-hero p {
            color: var(--secondary) !important;
        }

        /* Search & Filter Bar */
        .catalog-search-wrapper {
            background: var(--surface);
            padding: 6px;
            border-radius: 99px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
            border: 1px solid var(--border-color);
            max-width: 600px;
            margin-bottom: 20px;
            transition: all 0.3s var(--transition-smooth);
        }

        .catalog-search-wrapper:focus-within {
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.1);
        }

        .catalog-search-wrapper input {
            border: none;
            background: transparent;
            padding: 12px 20px;
            width: 100%;
            outline: none;
            color: var(--dark);
            font-weight: 500;
        }

        .catalog-search-wrapper input::placeholder {
            color: #94a3b8;
        }

        .catalog-search-wrapper .search-icon {
            color: #94a3b8;
            padding-left: 16px;
        }

        /* Filter Chips Container */
        .filter-scroll-container {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 12px;
            margin-bottom: 24px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            /* Firefox */
        }

        .filter-scroll-container::-webkit-scrollbar {
            display: none;
            /* Chrome/Safari */
        }

        .filter-chip {
            white-space: nowrap;
            padding: 10px 20px;
            border-radius: 99px;
            font-size: 14px;
            font-weight: 600;
            color: var(--secondary);
            background: var(--surface);
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .filter-chip:hover {
            border-color: #cbd5e1;
            background: #f1f5f9;
            color: var(--dark);
        }

        .filter-chip.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
        }

        /* Responsive Grid System for Cards */
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: var(--spacing-md);
            margin-bottom: 40px;
        }

        @media (min-width: 1200px) {
            .catalog-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* Elevated Card Component */
        .course-card {
            background: var(--surface);
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: transform 0.3s var(--transition-smooth), box-shadow 0.3s var(--transition-smooth);
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            border-color: #c7d2fe;
        }

        .course-thumb-container {
            position: relative;
            height: 180px;
            background: #f1f5f9;
            overflow: hidden;
        }

        .course-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s var(--transition-smooth);
        }

        .course-card:hover .course-thumb-img {
            transform: scale(1.05);
        }

        .course-thumb-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #cbd5e1;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        }

        /* Badges & Tags Overlays */
        .badge-status {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            backdrop-filter: blur(4px);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            z-index: 2;
        }

        .badge-status.unlocked {
            background: rgba(16, 185, 129, 0.9);
            color: white;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
        }

        .badge-status.locked {
            background: rgba(15, 23, 42, 0.75);
            color: white;
        }

        .badge-floating {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: white;
            color: var(--dark);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 2;
        }

        /* Card Details */
        .course-details {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .course-meta-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .course-type {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--primary);
            background: #eef2ff;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .course-institution {
            font-size: 12px;
            font-weight: 600;
            color: #94a3b8;
        }

        .course-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.4;
            margin-bottom: 16px;
            /* Line truncation for consistency */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .course-stats {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--secondary);
            font-size: 13px;
            font-weight: 500;
        }

        .course-action {
            margin-top: auto;
        }

        .btn-catalog {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.2s;
            text-align: center;
            display: block;
            text-decoration: none;
        }

        .btn-locked {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
            border: 1px solid #e2e8f0;
        }

        .btn-unlocked {
            background: var(--primary);
            color: white;
            border: 1px solid var(--primary);
        }

        .btn-unlocked:hover {
            background: var(--primary-hover);
            color: white;
        }

        /* Feedback Section Shapes */
        .feedback-wrapper {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: clamp(24px, 4vw, 32px) clamp(24px, 5vw, 40px);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            margin-top: 40px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s var(--transition-smooth);
        }

        .feedback-wrapper:hover {
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
            transform: translateY(-2px);
        }

        .feedback-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--primary), #3b82f6, #0ea5e9);
        }

        /* Information Guide Section */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .info-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 24px;
            display: flex;
            gap: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            transition: all 0.2s var(--transition-smooth);
        }

        .info-card:hover {
            border-color: #cbd5e1;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
        }

        .info-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .icon-blue {
            background: #eef2ff;
            color: #4f46e5;
        }

        .icon-emerald {
            background: #ecfdf5;
            color: #10b981;
        }

        .icon-amber {
            background: #fffbeb;
            color: #d97706;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-fluid px-4 py-4 max-w-7xl mx-auto" style="max-width: 1400px; margin: 0 auto;">

            <!-- Hero Section with Organic Blob Shapes -->
            <div class="catalog-hero">
                <!-- Animated Background Shapes -->
                <div class="hero-shapes">
                    <div class="shape-blob primary"></div>
                    <div class="shape-blob secondary"></div>
                    <div class="shape-blob accent"></div>
                </div>

                <!-- Glass Content Wrapper -->
                <div class="catalog-hero-content">
                    <h1 class="catalog-hero-title mb-2">Explore the Catalog</h1>
                    <p class="mb-4" style="font-size: 16px;">Discover and manage your learning resources, modules,
                        and tryouts.</p>

                    <div class="catalog-search-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="catalogSearch" placeholder="Search by title, category, or institution..."
                            aria-label="Search catalog">
                    </div>
                </div>
            </div>

            <!-- Special Bundles Section -->
            @if(isset($catalogBundles) && $catalogBundles->count() > 0)
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title mb-0" style="color: #4f46e5;"><i class="fas fa-cubes me-2"></i> Paket Bundle Terbaik</h2>
            </div>
            
            <div class="catalog-grid mb-5">
                @foreach($catalogBundles as $bundle)
                    <div class="catalog-item">
                        <article class="course-card d-flex flex-column h-100 position-relative" style="border: 2px solid #c7d2fe; box-shadow: 0 4px 15px rgba(79, 70, 229, 0.1);">
                            <div class="course-thumb-container">
                                <div class="badge-status" style="background: #4f46e5; color: white; top:12px; left:12px;"><i class="fas fa-layer-group"></i> {{ $bundle->courses->count() }} Modul</div>
                                @if($bundle->discount_percent > 0)
                                    <div class="badge-status" style="background: #ef4444; color: white; top:12px; right:12px;"><i class="fas fa-fire me-1"></i> Hemat {{ $bundle->discount_percent }}%</div>
                                @endif
                                
                                @if($bundle->cover_image)
                                    <img src="{{ $bundle->cover_url }}" alt="{{ $bundle->nama }} cover" class="course-thumb-img" loading="lazy">
                                @else
                                    <div class="course-thumb-placeholder" style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color:#4f46e5;">
                                        <i class="fas fa-boxes opacity-50"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="course-details flex-grow-1">
                                <div class="course-meta-top">
                                    <span class="course-type" style="background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5;"><i class="fas fa-star me-1"></i> BUNDLE</span>
                                </div>
                                <h3 class="course-title">{{ $bundle->nama }}</h3>
                                <div class="course-stats align-items-center" style="margin-bottom: 20px;">
                                    <div class="stat-item text-danger text-decoration-line-through me-2" style="font-size: 13px;">{{ $bundle->formatted_harga_normal }}</div>
                                    <div class="stat-item m-0 p-0" style="color:#10b981; font-weight:800; font-size:18px;">{{ $bundle->formatted_harga_bundle }}</div>
                                </div>
                            </div>
                            
                            <div class="course-action p-3 pt-0 mt-auto" style="border-top: none;">
                                <form action="{{ route('checkout.bundle.buy-now', $bundle->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit"
                                        class="btn rounded-pill w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2 text-white"
                                        style="font-size:14px; background: linear-gradient(135deg, #4f46e5, #6366f1); border: none; transition: all 0.2s; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);">
                                        <i class="fas fa-shopping-cart"></i> Checkout Bundle
                                    </button>
                                </form>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            @endif

            <!-- Filter Navigation -->
            <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                <h2 class="section-title mb-0">Browse Content</h2>
                <div class="text-muted fw-semibold small">Showing <span
                        id="visibleCount">{{ $catalogCourses->count() }}</span> items</div>
            </div>

            <div class="filter-scroll-container">
                <button class="filter-chip active" data-filter="all" aria-pressed="true">All Items</button>
                <button class="filter-chip" data-filter="owned" aria-pressed="false"><i
                        class="fas fa-unlock me-2 text-emerald-500"></i>Unlocked</button>
                <button class="filter-chip" data-filter="free" aria-pressed="false"><i class="fas fa-gift me-2"
                        style="color:#16a34a;"></i>Gratis</button>
                <button class="filter-chip" data-filter="locked" aria-pressed="false"><i
                        class="fas fa-lock me-2 text-slate-400"></i>Locked</button>
                @foreach($categorySummary->keys() as $tipe)
                    <button class="filter-chip text-capitalize" data-filter="category" data-category="{{ Str::lower($tipe) }}"
                        aria-pressed="false">{{ $tipe }}</button>
                @endforeach
            </div>

            <!-- Catalog Grid -->
            <div class="catalog-grid" id="catalogLibrary" role="list">
                @forelse($catalogCourses as $course)
                    @php
                        $isOwned = in_array($course->id, $enrolledCourseIds);
                    @endphp
                    <div class="catalog-item" role="listitem" data-status="{{ $isOwned ? 'owned' : 'locked' }}"
                        data-free="{{ $course->is_free ? 'true' : 'false' }}" data-category="{{ Str::lower($course->tipe) }}"
                        data-title="{{ Str::lower($course->judul) }}">
                        <article class="course-card d-flex flex-column h-100 position-relative">
                            <a href="{{ $isOwned ? route('tryout.cover', $course->id) : route('course.show', $course->id) }}"
                                class="text-decoration-none text-dark d-block">
                                <div class="course-thumb-container">
                                    @if($isOwned)
                                        <div class="badge-status unlocked"><i class="fas fa-check-circle"></i> Enrolled</div>
                                    @else
                                        <div class="badge-status locked"><i class="fas fa-lock"></i> Locked</div>
                                    @endif

                                    {{-- Free badge overlay --}}
                                    @if($course->is_free)
                                        <div
                                            style="position:absolute;top:12px;left:12px;background:#16a34a;color:white;padding:4px 12px;border-radius:99px;font-size:11px;font-weight:700;z-index:3;">
                                            Gratis</div>
                                    @endif

                                    <div class="badge-floating">
                                        <i class="fas fa-layer-group me-1 text-primary"></i>
                                        {{ $course->sesi->sum('jumlah_soal') }}
                                        Soal
                                    </div>

                                    @if($course->cover_image)
                                        <img src="{{ $course->cover_url }}" alt="{{ $course->judul }} cover"
                                            class="course-thumb-img" loading="lazy" decoding="async">
                                    @else
                                        <div class="course-thumb-placeholder">
                                            <i class="fas fa-laptop-code opacity-25"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Details Area -->
                                <div class="course-details flex-grow-1">
                                    <div class="course-meta-top">
                                        <span class="course-type">{{ $course->tipe }}</span>
                                        <span class="course-institution"><i class="fas fa-university me-1"></i>
                                            {{ $course->institusi->kode ?? 'Academy' }}</span>
                                    </div>

                                    <h3 class="course-title" title="{{ $course->judul }}">{{ $course->judul }}</h3>

                                    <div class="course-stats">
                                        <div class="stat-item" title="Estimated Duration">
                                            <i class="fas fa-clock"></i>
                                            <span>{{ $course->durasi ?? 0 }} mins</span>
                                        </div>
                                        <div class="stat-item" title="Total Questions">
                                            <i class="far fa-file-alt"></i>
                                            <span>{{ $course->sesi->sum('jumlah_soal') }} items</span>
                                        </div>
                                        @if(!$course->is_free && $course->formatted_price)
                                            <div class="stat-item" title="Price">
                                                <i class="fas fa-tag"></i>
                                                <span style="color:#6366f1;font-weight:700;">{{ $course->formatted_price }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </a>

                            <!-- Actions -->
                            <div class="course-action p-3 pt-0 mt-auto" style="border-top: none;">
                                @if($isOwned)
                                    <a href="{{ route('tryout.cover', $course->id) }}"
                                        class="btn-catalog btn-unlocked w-100 d-flex justify-content-center align-items-center"
                                        aria-label="Start {{ $course->judul }}">
                                        Lanjutkan Belajar
                                    </a>
                                @elseif($course->is_free)
                                    <form action="{{ route('course.enroll', $course->id) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit"
                                            class="btn rounded-pill w-100 fw-semibold py-2 d-flex align-items-center justify-content-center gap-2"
                                            style="font-size:14px; border: 1.5px solid #e2e8f0; color: #16a34a; background: #fff; transition: all 0.2s; cursor: pointer;"
                                            onmouseover="this.style.borderColor='#16a34a'; this.style.background='#f0fdf4';"
                                            onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='#fff';">
                                            <i class="fas fa-plus-circle"></i> Ambil Course
                                        </button>
                                    </form>
                                @elseif(!$course->is_free)
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('cart.add', $course->id) }}" method="POST" class="flex-grow-1"
                                            style="margin:0;">
                                            @csrf
                                            <button type="submit"
                                                class="btn rounded-pill w-100 fw-semibold py-2 d-flex align-items-center justify-content-center gap-2"
                                                style="font-size:14px; border: 1.5px solid #e2e8f0; color: #475569; background: #fff; transition: all 0.2s; cursor: pointer;"
                                                onmouseover="this.style.borderColor='#f59e0b'; this.style.color='#d97706'; this.style.background='#fef3c7';"
                                                onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#475569'; this.style.background='#fff';">
                                                <i class="fas fa-cart-plus"></i> <span class="d-none d-sm-inline">Add to Cart</span>
                                            </button>
                                        </form>
                                        <form action="{{ route('checkout.buy-now', $course->id) }}" method="POST" class="flex-grow-1"
                                            style="margin:0;">
                                            @csrf
                                            <button type="submit"
                                                class="btn rounded-pill w-100 fw-semibold py-2 d-flex align-items-center justify-content-center gap-2 text-white bg-primary"
                                                style="font-size:14px; border: 1.5px solid var(--primary); transition: all 0.2s; cursor: pointer;"
                                                onmouseover="this.style.background='var(--primary-hover)';"
                                                onmouseout="this.style.background='var(--primary)';">
                                                <span>Beli</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 py-5 text-center" style="grid-column: 1 / -1;">
                        <i class="fas fa-box-open fs-1 text-muted opacity-50 mb-3"></i>
                        <h3 class="fs-5 fw-bold text-dark">No courses found</h3>
                        <p class="text-muted">Adjust your filters or contact the administrator.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $catalogCourses->links('pagination::bootstrap-5') }}
            </div>

            <!-- Useful Information Guide -->
            <div class="mt-5">
                <h2 class="section-title mb-0" style="font-size: 18px;">Panduan & Informasi</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-icon icon-blue"><i class="fas fa-book-reader"></i></div>
                        <div>
                            <h4 class="fw-bold mb-1" style="font-size: 15px; color: var(--dark);">Cara Mengakses Kelas</h4>
                            <p class="text-muted small mb-0">Klik modul yang berstatus <strong>"Unlocked"</strong> untuk
                                langsung mulai belajar. Modul akan tersimpan otomatis.</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon icon-emerald"><i class="fas fa-clipboard-check"></i></div>
                        <div>
                            <h4 class="fw-bold mb-1" style="font-size: 15px; color: var(--dark);">Sistem Penilaian</h4>
                            <p class="text-muted small mb-0">Kerjakan Tryout sesuai batas waktu. Hasil analisis dan skor
                                mutlak akan terbit setelah durasi selesai.</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon icon-amber"><i class="fas fa-headset"></i></div>
                        <div>
                            <h4 class="fw-bold mb-1" style="font-size: 15px; color: var(--dark);">Butuh Bantuan?</h4>
                            <p class="text-muted small mb-0">Modul yang terkunci membutuhkan izin/sesi. Hubungi admin atau
                                pengajar Anda untuk aktivasi kelas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const filterChips = document.querySelectorAll('.filter-chip');
        const categoryCards = document.querySelectorAll('.category-card');
        const catalogItems = document.querySelectorAll('.catalog-item');
        const searchInput = document.getElementById('catalogSearch');
        const visibleCountSpan = document.getElementById('visibleCount');

        let activeFilter = 'all';
        let activeCategory = '';

        const applyFilters = () => {
            const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
            let visibleCount = 0;

            catalogItems.forEach(item => {
                const status = item.dataset.status;
                const isFree = item.dataset.free === 'true';
                const category = item.dataset.category;
                const title = item.dataset.title || '';

                let statusMatch;
                if (activeFilter === 'all') {
                    statusMatch = true;
                } else if (activeFilter === 'free') {
                    statusMatch = isFree;
                } else {
                    statusMatch = status === activeFilter;
                }

                const categoryMatch = !activeCategory || category === activeCategory;
                const searchMatch = !searchTerm || title.includes(searchTerm);
                const shouldShow = statusMatch && categoryMatch && searchMatch;

                item.style.display = shouldShow ? '' : 'none';
                if (shouldShow) visibleCount += 1;
            });

            if (visibleCountSpan) {
                visibleCountSpan.textContent = visibleCount;
            }

            return visibleCount;
        };

        const setActiveChip = (chip) => {
            filterChips.forEach(button => button.classList.remove('active'));
            if (chip) chip.classList.add('active');
        };

        filterChips.forEach(chip => {
            chip.addEventListener('click', () => {
                const filter = chip.dataset.filter || 'all';
                activeFilter = filter === 'category' ? 'all' : filter;
                activeCategory = filter === 'category' ? (chip.dataset.category || '') : '';
                setActiveChip(chip);
                applyFilters();
            });
        });

        categoryCards.forEach(card => {
            card.addEventListener('click', () => {
                activeFilter = 'all';
                activeCategory = card.dataset.category || '';
                const matchingChip = Array.from(filterChips).find(chip => chip.dataset.category === activeCategory);
                setActiveChip(matchingChip);
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => applyFilters());
        }

        applyFilters();
    </script>
@endpush