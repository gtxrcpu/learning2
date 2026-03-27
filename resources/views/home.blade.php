@extends('layouts.main')

@section('title', 'Home - Nexed Academy')

@push('styles')
    <style>
        .dashboard-header {
            background: linear-gradient(120deg, #6366f1, #8b5cf6);
            padding: 40px;
            border-radius: 24px;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .stat-card-new {
            background: white;
            border-radius: 20px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            border: 1px solid rgba(226, 232, 240, 0.8);
            height: 100%;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        }

        .stat-card-new:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
            border-color: #6366f1;
        }

        .stat-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .course-progress-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        @media (min-width: 768px) {
            .course-progress-card {
                flex-direction: row;
                align-items: center;
                gap: 24px;
            }
        }

        .course-progress-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            border-color: #6366f1;
        }

        .course-title {
            font-size: clamp(24px, 4vw, 28px);
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .course-meta {
            font-size: clamp(14px, 2vw, 16px);
            font-weight: 600;
            color: #475569;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .course-support-text {
            font-size: clamp(12px, 2vw, 14px);
            font-weight: 500;
            color: #64748b;
        }

        .course-img-wrapper {
            flex-shrink: 0;
            width: 100%;
            height: 180px;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }

        @media (min-width: 768px) {
            .course-img-wrapper {
                width: 140px;
                height: 140px;
            }
        }

        .course-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .course-progress-card:hover .course-img {
            transform: scale(1.05);
        }

        .section-title-new {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title-new::before {
            content: '';
            display: block;
            width: 4px;
            height: 24px;
            background: #6366f1;
            border-radius: 4px;
        }

        .course-card-hover {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .course-card-hover:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.1) !important;
        }

        .backdrop-blur {
            backdrop-filter: blur(8px);
        }

        .course-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
        }

        .course-placeholder-0 {
            background: #7c3aed;
        }

        .course-placeholder-1 {
            background: #2563eb;
        }

        /* MODERN SHAPE REDESIGN */
        .recommended-shape {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .recommend-variant-0 { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); }
        .recommend-variant-1 { background: linear-gradient(135deg, #34d399 0%, #059669 100%); }
        .recommend-variant-2 { background: linear-gradient(135deg, #fb7185 0%, #e11d48 100%); }
        .recommend-variant-3 { background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%); }

        .shape-icon {
            font-size: 56px;
            color: rgba(255, 255, 255, 0.95);
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 2;
        }

        .course-card-hover:hover .shape-icon {
            transform: scale(1.15) rotate(5deg);
        }

        /* Add an overlay pattern or subtle gradient */
        .recommended-shape::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(255,255,255,0.2) 0%, transparent 60%);
            pointer-events: none;
        }

        /* MODERN PRICE LABEL */
        .price-label-wrapper {
            position: absolute;
            top: 16px;
            right: 16px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            z-index: 10;
        }

        .price-pill {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 9999px;
            display: flex;
            align-items: baseline;
            padding: 6px 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .course-card-hover:hover .price-pill {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.7);
            transform: translateY(-2px);
        }

        .price-currency {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-right: 4px;
        }

        .price-nominal {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        /* Responsive adjust for mobile */
        @media (max-width: 768px) {
            .price-pill {
                padding: 5px 12px;
            }
            .price-currency {
                font-size: 12px;
            }
            .price-nominal {
                font-size: 14px;
            }
            .shape-icon {
                font-size: 48px;
            }
        }

        /* ===== CALENDAR STYLES ===== */
        #calendar-widget {
            overflow: hidden;
            position: relative;
            touch-action: pan-y;
            /* allow vertical scroll, handle horizontal in JS */
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 12px;
        }

        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            position: relative;
        }

        .calendar-days.loading {
            opacity: 0.5;
            pointer-events: none;
        }

        .calendar-day-container {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .calendar-day {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #475569;
            background: transparent;
            transition: all 0.2s ease;
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .calendar-day:hover {
            background: #f1f5f9;
        }

        .calendar-day.active {
            background: #6366f1;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.4);
        }

        .calendar-day.has-event:not(.active) {
            color: #1e293b;
            font-weight: 700;
        }

        .event-lines-container {
            display: flex;
            gap: 2px;
            position: absolute;
            bottom: 4px;
        }

        .event-underline {
            width: 6px;
            height: 3px;
            border-radius: 2px;
        }

        .calendar-day.active .event-underline {
            background: white !important;
        }

        .calendar-popover {
            position: absolute;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(10px);
            min-width: 220px;
        }

        .calendar-popover.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .upcoming-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #eef2f7;
        }

        .upcoming-date {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #ede9fe;
            color: #4f46e5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            line-height: 1;
        }

        .upcoming-date span {
            font-size: 10px;
            font-weight: 600;
            color: #6d28d9;
        }

        .upcoming-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 9999px;
        }

        /* LEADERBOARD STYLES */
        .leaderboard-table th {
            font-weight: 700;
            padding: 12px 16px;
            border-bottom: 2px solid #f1f5f9;
        }

        .leaderboard-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.2s ease;
        }

        .leaderboard-table tr:hover td {
            background-color: #f8fafc;
        }

        .lb-rank-badge {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 700;
            font-size: 14px;
        }

        .lb-rank-1 {
            background: linear-gradient(135deg, #fef08a, #f59e0b);
            color: #78350f;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.2);
        }

        .lb-rank-2 {
            background: linear-gradient(135deg, #e2e8f0, #94a3b8);
            color: #1e293b;
            box-shadow: 0 4px 10px rgba(148, 163, 184, 0.2);
        }

        .lb-rank-3 {
            background: linear-gradient(135deg, #fed7aa, #d97706);
            color: #451a03;
            box-shadow: 0 4px 10px rgba(217, 119, 6, 0.2);
        }

        .lb-rank-default {
            background: #f1f5f9;
            color: #64748b;
        }

        .lb-score {
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            color: #0f172a;
            font-size: 16px;
        }

        .lb-row-enter {
            opacity: 0;
            transform: translateY(10px);
        }

        .lb-row-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }


        .upcoming-badge.red {
            background: rgba(239, 68, 68, 0.12);
            color: #dc2626;
        }

        .upcoming-badge.green {
            background: rgba(34, 197, 94, 0.12);
            color: #16a34a;
        }

        .upcoming-badge.orange {
            background: rgba(249, 115, 22, 0.12);
            color: #ea580c;
        }

        @media (max-width: 1024px) {
            /* Handled by mobile-first min-width queries */
        }

        /* ===== MOBILE APP-LIKE EXPERIENCE ===== */
        @media (max-width: 768px) {
            .dashboard-header {
                padding: 20px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .dashboard-header h2 {
                font-size: 22px !important;
            }

            .dashboard-header p {
                font-size: 13px !important;
            }

            /* Course progress cards - compact mobile */
            .course-progress-card {
                border-radius: 16px;
                padding: 14px;
                margin-bottom: 12px;
            }

            .course-progress-card .row {
                flex-direction: row;
                gap: 0;
            }

            .course-progress-card .col-auto {
                width: auto;
            }

            .course-placeholder {
                width: 64px;
                height: 64px;
                border-radius: 14px;
                font-size: 24px;
            }

            .course-progress-card img[style] {
                width: 64px !important;
                height: 64px !important;
                border-radius: 14px !important;
            }

            .course-progress-card .col.ps-4 {
                padding-left: 12px !important;
            }

            .course-progress-card h4 {
                font-size: 14px !important;
                margin-bottom: 2px !important;
            }

            .course-progress-card .d-flex.align-items-center.gap-4 {
                gap: 12px !important;
                font-size: 12px;
                margin-top: 6px !important;
            }

            .course-progress-card .btn {
                padding: 6px 16px !important;
                font-size: 13px !important;
            }

            /* Section titles */
            .section-title-new {
                font-size: 17px;
                margin-bottom: 16px;
            }

            .section-title-new::before {
                height: 20px;
                width: 3px;
            }

            /* Recommended cards - vertical feed */
            .row.g-4>.col-md-4 {
                margin-bottom: 0;
            }

            .card.course-card-hover {
                border-radius: 16px !important;
            }

            .card.course-card-hover .position-relative {
                height: 140px !important;
            }

            .card.course-card-hover .card-body {
                padding: 14px !important;
            }

            /* Mobile flex ordering to put Calendar at top and Leaderboard at bottom */
            .sidebar[style] {
                display: contents !important;
            }

            .content-wrapper {
                display: flex;
                flex-direction: column;
            }

            #calendar-widget {
                order: -2;
                width: 100%;
            }

            #upcoming-widget {
                order: -1;
                width: 100%;
            }

            .main-content {
                order: 0;
            }

            #leaderboard-widget {
                order: 1;
                width: 100%;
                margin-top: 24px;
            }

            /* Widget compact on mobile */
            .widget {
                padding: 16px;
                border-radius: 16px;
                margin-bottom: 12px;
            }

            /* Calendar compact */
            .calendar-day {
                width: 28px;
                height: 28px;
                font-size: 11px;
            }

            .calendar-days {
                gap: 4px;
            }

            /* Upcoming items compact */
            .upcoming-item {
                padding: 10px 12px;
                border-radius: 14px;
            }
        }

        @media (max-width: 480px) {
            .dashboard-header {
                padding: 16px;
                border-radius: 14px;
                margin-bottom: 16px;
            }

            .dashboard-header h2 {
                font-size: 20px !important;
            }

            .stat-card-new {
                padding: 16px;
                border-radius: 16px;
                gap: 14px;
            }

            .stat-icon-wrapper {
                width: 48px;
                height: 48px;
                border-radius: 14px;
                font-size: 20px;
            }
        }
    </style>

@endpush

@section('content')
    <div class="content-wrapper">
        <!-- Main Section -->
        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title-new mb-0">
                    @if($activeCourses->isEmpty())
                        Mulai Belajar
                    @elseif(collect($courseAttemptStatus)->contains('sedang_mengerjakan'))
                        Lanjutkan Belajar
                    @else
                        Kursus Saya
                    @endif
                </h2>
            </div>

            <div class="d-flex flex-column gap-3 mb-5">
                @forelse($activeCourses as $course)
                    <div class="course-progress-card" onclick="window.location='{{ route('tryout.cover', $course->id) }}'">
                        <!-- Image/Icon -->
                        <div class="course-img-wrapper">
                            @if($course->cover_image)
                                <img src="{{ $course->cover_url }}" alt="{{ $course->judul }}" loading="lazy" decoding="async"
                                    class="course-img shadow-sm">
                            @else
                                <div
                                    class="course-placeholder course-placeholder-{{ $loop->iteration % 2 }} w-100 h-100 course-img">
                                    <i class="fas {{ $loop->iteration % 2 == 0 ? 'fa-laptop-code' : 'fa-book-open' }}"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span
                                    class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 course-support-text"
                                    style="letter-spacing: 0.5px;">COURSE</span>
                                @if($course->is_free)
                                    <span class="badge rounded-pill px-2 py-1 course-support-text"
                                        style="background:#dcfce7;color:#16a34a;font-size:11px;">Gratis</span>
                                @endif
                            </div>
                            <h4 class="course-title">{{ Str::limit($course->judul, 60) }}</h4>
                            <div class="course-meta mt-3">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="fas fa-cubes text-muted"></i>
                                    {{ $course->sesi->sum('jumlah_soal') }} Soal
                                </span>
                                <span class="d-flex align-items-center gap-2">
                                    @if($course->waktu_selesai)
                                        <i
                                            class="fas fa-clock {{ now()->gt($course->waktu_selesai) ? 'text-danger' : 'text-muted' }}"></i>
                                        <span
                                            class="{{ now()->gt($course->waktu_selesai) ? 'text-danger' : '' }}">{{ \Carbon\Carbon::parse($course->waktu_selesai)->diffForHumans(null, true) }}
                                            left</span>
                                    @else
                                        <i class="fas fa-infinity text-muted"></i> Flexible
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="flex-shrink-0 mt-2 mt-md-0 w-100" style="max-width: 140px;">
                            <a href="{{ route('tryout.cover', $course->id) }}"
                                class="btn btn-primary rounded-pill w-100 py-3 fw-bold shadow-sm"
                                style="font-size: 15px;{{ $btnStyle ?? '' }}">
                                @php
                                    $attemptStatus = $courseAttemptStatus[$course->id] ?? null;
                                    if ($attemptStatus === 'sedang_mengerjakan') {
                                        $btnLabel = 'Lanjutkan';
                                        $btnIcon = 'fa-play-circle';
                                        $btnStyle = 'background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;';
                                    } elseif ($attemptStatus === 'selesai') {
                                        $btnLabel = 'Ulangi';
                                        $btnIcon = 'fa-redo';
                                        $btnStyle = 'background:linear-gradient(135deg,#0ea5e9,#6366f1);border:none;';
                                    } else {
                                        $btnLabel = 'Mulai';
                                        $btnIcon = 'fa-rocket';
                                        $btnStyle = 'background:linear-gradient(135deg,#10b981,#6366f1);border:none;';
                                    }
                                @endphp
                                <i class="fas {{ $btnIcon }} me-1"></i> {{ $btnLabel }}
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Empty state for new students -->
                    <div class="d-flex flex-column align-items-center justify-content-center py-5 text-center"
                        style="background:#f8fafc;border-radius:20px;border:1.5px dashed #e2e8f0;min-height:160px;">
                        <div
                            style="width:64px;height:64px;border-radius:16px;background:#ede9fe;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                            <i class="fas fa-graduation-cap" style="font-size:28px;color:#7c3aed;"></i>
                        </div>
                        <h5 class="fw-bold mb-1" style="color:#1e293b;font-size:16px;">Anda belum memiliki course aktif</h5>
                        <p class="text-muted mb-3" style="font-size:13px;max-width:320px;">Mulai perjalanan belajar Anda dengan
                            memilih course dari rekomendasi di bawah ini.</p>
                        <a href="{{ route('catalog') }}" class="btn btn-sm btn-primary rounded-pill px-4">Jelajahi Catalog</a>
                    </div>
                @endforelse
            </div>

            @if(isset($recommendedBundles) && $recommendedBundles->count() > 0)
                <h2 class="section-title-new mt-4 mb-3" style="color:#4f46e5;"><i class="fas fa-cubes me-2"></i>Paket Bundle Spesial</h2>
                <div class="row g-4 mb-5">
                    @foreach($recommendedBundles as $bundle)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden course-card-hover" style="border: 2px solid #c7d2fe !important; box-shadow: 0 4px 15px rgba(79, 70, 229, 0.1) !important;">
                                <div class="course-img-wrapper" style="height: 180px; border-radius: 0; width: 100%; position:relative;">
                                    <div class="badge-status position-absolute" style="background: #4f46e5; color: white; top:12px; left:12px; border-radius: 99px; padding: 6px 14px; font-size: 12px; font-weight: bold; z-index: 2;"><i class="fas fa-layer-group"></i> {{ $bundle->courses->count() }} Modul</div>
                                    @if($bundle->discount_percent > 0)
                                        <div class="badge-status position-absolute" style="background: #ef4444; color: white; top:12px; right:12px; border-radius: 99px; padding: 6px 14px; font-size: 12px; font-weight: bold; z-index: 2;"><i class="fas fa-fire me-1"></i> Hemat {{ $bundle->discount_percent }}%</div>
                                    @endif
                                    
                                    @if($bundle->cover_image)
                                        <img src="{{ $bundle->cover_url }}" alt="{{ $bundle->nama }} cover" class="course-img w-100 h-100 object-fit-cover" loading="lazy">
                                    @else
                                        <div class="course-placeholder w-100 h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color:#4f46e5; font-size:40px;">
                                            <i class="fas fa-boxes opacity-50"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body p-4 d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill border border-danger border-opacity-25" style="letter-spacing:0.5px; font-size: 10px;"><i class="fas fa-star me-1"></i> BUNDLE</span>
                                    </div>
                                    <h4 class="course-title fs-5 mb-0" style="color:#0f172a; font-weight:700; line-height:1.4;">{{ $bundle->nama }}</h4>
                                    
                                    <div class="mt-auto pt-3 pb-1 d-flex align-items-center">
                                        <div class="stat-item text-danger text-decoration-line-through me-2" style="font-size: 13px; font-weight:600;">{{ $bundle->formatted_harga_normal }}</div>
                                        <div class="stat-item m-0 p-0" style="color:#10b981; font-weight:800; font-size:18px;">{{ $bundle->formatted_harga_bundle }}</div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                                    <form action="{{ route('checkout.bundle.buy-now', $bundle->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit"
                                            class="btn rounded-pill w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2 text-white"
                                            style="font-size:14px; background: linear-gradient(135deg, #4f46e5, #6366f1); border: none; transition: all 0.2s; box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);">
                                            <i class="fas fa-shopping-cart"></i> Checkout Bundle
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <h2 class="section-title-new">Rekomendasi Satuan</h2>
            <div class="row g-4">
                @forelse($recommendedCourses as $course)
                    <div class="col-md-4">

                        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden course-card-hover"
                            style="cursor:default;">
                            <a href="{{ route('course.show', $course->id) }}"
                                class="text-decoration-none text-dark d-block flex-grow-1">
                                <div class="course-img-wrapper"
                                    style="height: 160px; border-radius: 0; width: 100%; position:relative;">
                                    @if($course->cover_image)
                                        <img src="{{ $course->cover_url }}" class="course-img" loading="lazy" decoding="async">
                                    @else
                                        <div class="course-img recommended-shape recommend-variant-{{ $loop->index % 4 }}">
                                            <i class="fas {{ ['fa-chart-pie', 'fa-palette', 'fa-pen-fancy', 'fa-flask'][$loop->index % 4] }} shape-icon"></i>
                                        </div>
                                    @endif
                                    {{-- Free / Paid Badge --}}
                                    <div class="price-label-wrapper">
                                        @if($course->is_free)
                                            <div class="price-pill" style="padding: 6px 16px; background: #ecfdf5; border-color: #a7f3d0;">
                                                <span class="price-nominal text-success fs-sm" style="font-size: 14px; letter-spacing: 0;">Gratis</span>
                                            </div>
                                        @elseif($course->formatted_price)
                                            <div class="price-pill">
                                                <span class="price-currency">Rp</span>
                                                <span class="price-nominal">{{ trim(str_replace('Rp', '', $course->formatted_price)) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div
                                        class="position-absolute bottom-0 start-0 m-3 px-3 py-1 bg-white bg-opacity-90 backdrop-blur rounded-pill fw-bold text-dark course-support-text">
                                        {{ $course->sesi->sum('jumlah_soal') }} Materials
                                    </div>
                                </div>
                                <div class="card-body p-4 d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill course-support-text">{{ $course->tipe }}</span>
                                        @if($course->rating > 0)
                                            <span class="badge rounded-pill course-support-text"
                                                style="background:#fffbeb;color:#b45309;">
                                                <i class="fas fa-star me-1"
                                                    style="font-size:10px;"></i>{{ number_format($course->rating, 1) }}
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="course-title fs-5 mb-0">{{ Str::limit($course->judul, 40) }}</h4>
                                    @if($course->bank_soal_count)
                                        <p class="text-muted small mb-0"><i
                                                class="fas fa-database me-1"></i>{{ $course->bank_soal_count }} soal dalam bank</p>
                                    @endif
                                </div>
                            </a>
                            <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                                @if($course->is_free)
                                    <form action="{{ route('course.enroll', $course->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn rounded-pill w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2"
                                            style="font-size: 14px; border: none; color: #fff; background: #16a34a; transition: all 0.15s ease-out; box-shadow: 0 4px 0 #15803d; min-height: 44px;"
                                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 0 #15803d, 0 8px 15px rgba(22, 163, 74, 0.4)';"
                                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 0 #15803d';"
                                            onmousedown="this.style.transform='translateY(2px)'; this.style.boxShadow='0 2px 0 #15803d';"
                                            onmouseup="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 0 #15803d, 0 8px 15px rgba(22, 163, 74, 0.4)';">
                                            <i class="fas fa-unlock"></i>
                                            Ambil Gratis
                                        </button>
                                    </form>
                                @else
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('cart.add', $course->id) }}" method="POST" class="m-0"
                                            style="width: 45px; flex-shrink: 0;">
                                            @csrf
                                            <button type="submit"
                                                class="btn rounded-pill w-100 fw-bold py-2 d-flex align-items-center justify-content-center"
                                                title="Tambah ke Keranjang"
                                                style="font-size: 14px; border: 2px solid #e2e8f0; color: #475569; background: #fff; transition: all 0.15s ease-out; box-shadow: 0 4px 0 #e2e8f0; padding-left: 0; padding-right: 0; min-height: 44px;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 0 #cbd5e1'; this.style.borderColor='#cbd5e1'; this.style.color='#1e293b';"
                                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 0 #e2e8f0'; this.style.borderColor='#e2e8f0'; this.style.color='#475569';"
                                                onmousedown="this.style.transform='translateY(2px)'; this.style.boxShadow='0 2px 0 #cbd5e1';"
                                                onmouseup="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 0 #cbd5e1';">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('checkout.buy-now', $course->id) }}" method="POST" class="flex-grow-1 m-0">
                                            @csrf
                                            <button type="submit"
                                                class="btn rounded-pill w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2"
                                                style="font-size: 14px; border: none; color: #fff; background: #2563eb; transition: all 0.15s ease-out; box-shadow: 0 4px 0 #1e40af; min-height: 44px;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 0 #1e40af, 0 8px 15px rgba(37, 99, 235, 0.4)';"
                                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 0 #1e40af';"
                                                onmousedown="this.style.transform='translateY(2px)'; this.style.boxShadow='0 2px 0 #1e40af';"
                                                onmouseup="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 0 #1e40af, 0 8px 15px rgba(37, 99, 235, 0.4)';">
                                                <span>Beli Sekarang</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-4">
                        <i class="fas fa-check-circle fa-2x mb-2 opacity-50 text-success"></i>
                        <p class="mb-0">Anda sudah mengambil semua course yang tersedia.</p>
                    </div>
                @endforelse
            </div>


        </div>

        <!-- Right Sidebar -->
        <div class="sidebar" style="width: 350px;">
            <div class="card border-0 shadow-sm rounded-4 mb-4" id="calendar-widget">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0" id="calendar-month-year">{{ now()->format('F Y') }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            <button id="prev-month" class="btn btn-sm btn-light border-0 text-muted">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button id="next-month" class="btn btn-sm btn-light border-0 text-muted">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="calendar-weekdays">
                        <span class="text-center">Mo</span>
                        <span class="text-center">Tu</span>
                        <span class="text-center">We</span>
                        <span class="text-center">Th</span>
                        <span class="text-center">Fr</span>
                        <span class="text-center">Sa</span>
                        <span class="text-center">Su</span>
                    </div>
                    <div class="calendar-days" id="calendar-days">
                        <!-- Days will be generated by JavaScript -->
                    </div>
                </div>
                <!-- Calendar Popover (Dynamic) -->
                <div id="calendar-popover" class="calendar-popover">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-xs fw-bold text-muted text-uppercase">Events Schedule</span>
                        <button type="button" class="btn-close ms-2" id="close-calendar-popover"
                            style="font-size: 10px;"></button>
                    </div>
                    <div id="calendar-popover-content"></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4" id="upcoming-widget">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Upcoming</h5>
                    <div class="d-flex flex-column gap-3">
                        @forelse($upcomingTugas as $tugas)
                            <div class="upcoming-item">
                                <div class="upcoming-date">
                                    {{ \Carbon\Carbon::parse($tugas->waktu_selesai)->format('d') }}
                                    <span>{{ \Carbon\Carbon::parse($tugas->waktu_selesai)->format('M') }}</span>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark">{{ Str::limit($tugas->judul, 30) }}</div>
                                    <div
                                        class="upcoming-badge {{ $tugas->tipe === 'tryout' ? 'green' : ($tugas->tipe === 'latihan' ? 'orange' : 'red') }} mt-1">
                                        {{ ucfirst($tugas->tipe) }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-calendar-check fa-2x mb-2 opacity-25"></i>
                                <p class="mb-0 small">No upcoming assignments</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            <!-- Leaderboard Widget (Sidebar) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4" id="leaderboard-widget" style="overflow: hidden;">
                <div class="card-body p-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">🏆 Leaderboard</h5>
                    </div>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <div class="d-flex justify-content-between p-1 bg-light rounded-pill mb-1 w-100"
                            id="leaderboard-filter-group">
                            <button type="button"
                                class="btn btn-sm flex-fill rounded-pill fw-semibold text-muted lb-filter-btn"
                                data-filter="mingguan" style="font-size: 11px; padding: 6px 0;">Mingguan</button>
                            <button type="button"
                                class="btn btn-sm flex-fill rounded-pill fw-semibold text-muted lb-filter-btn"
                                data-filter="bulanan" style="font-size: 11px; padding: 6px 0;">Bulanan</button>
                            <button type="button"
                                class="btn btn-sm flex-fill rounded-pill fw-semibold bg-white shadow-sm text-primary lb-filter-btn active"
                                data-filter="keseluruhan" style="font-size: 11px; padding: 6px 0;">Total</button>
                        </div>
                        <div class="position-relative w-100">
                            <input type="text" id="leaderboard-search"
                                class="form-control form-control-sm w-100 rounded-pill ps-4 bg-light shadow-none border-0"
                                placeholder="Search...">
                            <i class="fas fa-search position-absolute text-muted"
                                style="left: 12px; top: 9px; font-size: 12px;"></i>
                        </div>
                    </div>

                    <div id="leaderboard-body"
                        class="position-relative transition-all duration-300 d-flex flex-column gap-1"
                        style="min-height: 250px;">
                        <div class="text-center py-5 text-muted"><i class="fas fa-spinner fa-spin me-2"></i> Loading...
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                        <button id="lb-prev-btn" class="btn btn-sm btn-light rounded-circle p-0"
                            style="width: 28px; height: 28px;" disabled>
                            <i class="fas fa-chevron-left text-xs"></i>
                        </button>
                        <span id="lb-page-info" class="text-muted"
                            style="font-size: 11px; font-weight: 500;">Loading...</span>
                        <button id="lb-next-btn" class="btn btn-sm btn-light rounded-circle p-0"
                            style="width: 28px; height: 28px;" disabled>
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>

                    <a href="{{ route('leaderboard') }}" class="btn btn-outline-primary rounded-pill w-100 fw-semibold mt-3"
                        style="font-size: 13px;">
                        View Full Ranking
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var currentYear = new Date().getFullYear();
            var currentMonth = new Date().getMonth() + 1;
            var calendarEvents = {};
            var isAnimating = false;
            var eventsCache = {};

            var calendarDays = document.getElementById('calendar-days');
            var calendarWidget = document.getElementById('calendar-widget');
            var popover = document.getElementById('calendar-popover');
            var popoverContent = document.getElementById('calendar-popover-content');
            var btnClosePopover = document.getElementById('close-calendar-popover');

            // Initialize
            loadCalendar(currentYear, currentMonth, null);

            // Previous month button
            document.getElementById('prev-month').addEventListener('click', function () {
                if (isAnimating) return;
                changeMonth(-1);
            });

            // Next month button
            document.getElementById('next-month').addEventListener('click', function () {
                if (isAnimating) return;
                changeMonth(1);
            });

            function changeMonth(direction) {
                isAnimating = true;
                hidePopover();

                // Step 1: Fade the current calendar out
                calendarDays.style.transition = 'opacity 0.15s ease';
                calendarDays.style.opacity = '0';

                setTimeout(function () {
                    // Step 2: Update month counter
                    currentMonth += direction;
                    if (currentMonth < 1) {
                        currentMonth = 12;
                        currentYear--;
                    } else if (currentMonth > 12) {
                        currentMonth = 1;
                        currentYear++;
                    }

                    // Step 3: Load & render, then fade back in via callback
                    loadCalendar(currentYear, currentMonth, function () {
                        calendarDays.style.transition = 'opacity 0.2s ease';
                        calendarDays.style.opacity = '1';
                        setTimeout(function () {
                            calendarDays.style.transition = '';
                            calendarDays.style.opacity = '';
                            isAnimating = false;
                        }, 200);
                    });
                }, 150);
            }

            function loadCalendar(year, month, callback) {
                var cacheKey = year + '-' + month;

                // Serve from cache if available
                if (eventsCache[cacheKey]) {
                    calendarEvents = eventsCache[cacheKey].events || {};
                    renderCalendar(year, month, eventsCache[cacheKey].month_name || null);
                    if (callback) callback();
                    return;
                }

                calendarDays.classList.add('loading');

                fetch('/api/calendar/events?year=' + year + '&month=' + month, {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (response) { return response.json(); })
                    .then(function (data) {
                        eventsCache[cacheKey] = data;
                        calendarEvents = data.events || {};
                        renderCalendar(year, month, data.month_name || null);
                    })
                    .catch(function (err) {
                        console.error('Calendar error:', err);
                        calendarEvents = {};
                        renderCalendar(year, month, null);
                    })
                    .finally(function () {
                        calendarDays.classList.remove('loading');
                        if (callback) callback();
                    });
            }

            function renderCalendar(year, month, monthName = null) {
                if (monthName) {
                    document.getElementById('calendar-month-year').textContent = monthName;
                } else {
                    const date = new Date(year, month - 1, 1);
                    document.getElementById('calendar-month-year').textContent =
                        date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                }

                const firstDay = new Date(year, month - 1, 1);
                const lastDay = new Date(year, month, 0);
                const daysInMonth = lastDay.getDate();
                const startDayOfWeek = firstDay.getDay() === 0 ? 7 : firstDay.getDay();
                const today = new Date();
                const isCurrentMonth = today.getFullYear() === year && (today.getMonth() + 1) === month;
                const todayDate = today.getDate();

                calendarDays.innerHTML = '';

                // Empty cells
                for (let i = 1; i < startDayOfWeek; i++) {
                    const emptyDayContainer = document.createElement('div');
                    emptyDayContainer.className = 'calendar-day-container';
                    calendarDays.appendChild(emptyDayContainer);
                }

                // Days
                for (let day = 1; day <= daysInMonth; day++) {
                    const container = document.createElement('div');
                    container.className = 'calendar-day-container';

                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = day;

                    if (isCurrentMonth && day === todayDate) {
                        dayElement.classList.add('active');
                    }

                    if (calendarEvents[day]) {
                        dayElement.classList.add('has-event');

                        // Add native tooltip just in case
                        const eventTitles = calendarEvents[day].map(e => e.title).join(', ');
                        dayElement.setAttribute('title', eventTitles);

                        // Add underline indicators
                        const linesContainer = document.createElement('div');
                        linesContainer.className = 'event-lines-container';

                        // Create up to 3 colored underlines representing the events
                        calendarEvents[day].slice(0, 3).forEach(event => {
                            const line = document.createElement('div');
                            line.className = 'event-underline';
                            const color = event.type === 'tryout' ? '#10b981' :
                                event.type === 'latihan' ? '#f59e0b' : '#ef4444';
                            line.style.backgroundColor = color;
                            linesContainer.appendChild(line);
                        });

                        // Align appropriately if more than 3 events
                        if (calendarEvents[day].length > 3) {
                            linesContainer.style.setProperty('padding-right', '2px');
                        }

                        dayElement.appendChild(linesContainer);

                        // Event listeners for events - only open on click


                        dayElement.addEventListener('click', (e) => {
                            e.stopPropagation();
                            if (popover.classList.contains('show') && popover.getAttribute('data-day') == day) {
                                hidePopover();
                            } else {
                                showPopover(e, day);
                            }
                        });
                    }

                    container.appendChild(dayElement);
                    calendarDays.appendChild(container);
                }
            }

            function showPopover(e, day) {
                const events = calendarEvents[day];
                if (!events || !events.length) return;

                popover.setAttribute('data-day', day);

                let html = '<div class="d-flex flex-column gap-2 mt-1">';
                events.forEach(event => {
                    const badgeColor = event.type === 'tryout' ? 'bg-success' :
                        event.type === 'latihan' ? 'bg-warning text-dark' : 'bg-danger';

                    html += `
                                                                                                            <div class="p-2 bg-light rounded-3 border border-1 border-secondary border-opacity-10">
                                                                                                                <div class="fw-bold text-dark mb-1" style="font-size: 13px;">${event.title}</div>
                                                                                                                <div class="d-flex align-items-center gap-2">
                                                                                                                    <span class="badge ${badgeColor} py-1" style="font-size: 10px;">${event.type}</span>
                                                                                                                    <span class="text-muted" style="font-size: 11px;">
                                                                                                                        <i class="fas fa-clock fs-xs"></i> ${event.deadline}
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        `;
                });
                html += '</div>';

                popoverContent.innerHTML = html;

                // Position logic
                const widgetRect = calendarWidget.getBoundingClientRect();
                const dayRect = e.target.getBoundingClientRect();

                // Calculate position relative to the widget
                const relativeTop = dayRect.top - widgetRect.top;
                const relativeLeft = dayRect.left - widgetRect.left;

                popover.style.boxSizing = 'border-box';
                let popMaxWidth = calendarWidget.offsetWidth - 32;
                popover.style.maxWidth = `${popMaxWidth}px`;

                // Start with bottom pos
                popover.style.top = 'auto';
                popover.style.bottom = `${widgetRect.height - relativeTop + 8}px`; // 8px spacing

                // Align center to the day element
                const popWidth = Math.min(240, popMaxWidth);
                let expectedLeft = relativeLeft + (dayRect.width / 2) - (popWidth / 2);

                // Boundary check
                if (expectedLeft < 16) expectedLeft = 16;
                if (expectedLeft + popWidth > widgetRect.width - 16) {
                    expectedLeft = widgetRect.width - 16 - popWidth;
                }

                popover.style.left = `${expectedLeft}px`;
                popover.style.transform = 'translateY(10px)'; // Reset for animation

                popover.classList.add('show');

                // After adding class show, quickly verify top boundary if popover renders off top
                setTimeout(() => {
                    const popHeights = popover.offsetHeight;
                    if (relativeTop - popHeights < 16) {
                        // Position below the icon if no space on top
                        popover.style.bottom = 'auto';
                        popover.style.top = `${relativeTop + dayRect.height + 8}px`;
                    }
                }, 0);
            }

            function hidePopover() {
                popover.classList.remove('show');
                popover.removeAttribute('data-day');
            }

            // Close popover when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.has-event') && !e.target.closest('#calendar-popover')) {
                    hidePopover();
                }
            });

            if (btnClosePopover) {
                btnClosePopover.addEventListener('click', hidePopover);
            }

            // Swipe gesture for mobile
            var touchStartX = 0;
            calendarWidget.addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            calendarWidget.addEventListener('touchend', function (e) {
                if (isAnimating) return;
                var diff = touchStartX - e.changedTouches[0].screenX;
                if (Math.abs(diff) > 50) changeMonth(diff > 0 ? 1 : -1);
            }, { passive: true });

            // -----------------------------
            // LEADERBOARD LOGIC
            // -----------------------------
            const lbBody = document.getElementById('leaderboard-body');
            const lbFilterBtns = document.querySelectorAll('.lb-filter-btn');
            const lbSearch = document.getElementById('leaderboard-search');
            const lbPrevBtn = document.getElementById('lb-prev-btn');
            const lbNextBtn = document.getElementById('lb-next-btn');
            const lbPageInfo = document.getElementById('lb-page-info');

            let lbCurrentPage = 1;
            let currentFilter = 'keseluruhan';
            let lbSearchTimer = null;

            function fetchLeaderboard(page = 1) {
                const filter = currentFilter;
                const search = lbSearch.value;
                lbCurrentPage = page;

                // Visual loading state
                lbBody.style.opacity = '0.4';

                fetch(`/api/leaderboard?filter=${filter}&search=${encodeURIComponent(search)}&page=${page}`, {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(res => res.json())
                    .then(data => {
                        renderLeaderboard(data.data);

                        // Update pagination info
                        if (data.total > 0) {
                            const start = (data.current_page - 1) * 7 + 1;
                            const end = Math.min(start + 7 - 1, data.total);
                            lbPageInfo.textContent = `Showing ${start}-${end} of ${data.total} students`;
                        } else {
                            lbPageInfo.textContent = 'No records found';
                        }

                        lbPrevBtn.disabled = data.current_page <= 1;
                        lbNextBtn.disabled = data.current_page >= data.last_page;
                    })
                    .catch(err => {
                        console.error(err);
                        lbBody.innerHTML = `<div class="text-center text-danger py-4"><i class="fas fa-exclamation-circle me-2"></i> Error loading</div>`;
                        lbBody.style.opacity = '1';
                    });
            }

            function renderLeaderboard(entries) {
                lbBody.innerHTML = '';
                lbBody.style.opacity = '1';

                if (!entries || entries.length === 0) {
                    lbBody.innerHTML = `<div class="text-center py-5 text-muted border-0 bg-transparent"><i class="fas fa-search fa-2x mb-3 text-light"></i><p class="mb-0 fs-sm">No students found.</p></div>`;
                    return;
                }

                entries.forEach((entry, idx) => {
                    const row = document.createElement('div');
                    row.className = 'lb-row-enter d-flex align-items-center justify-content-between py-2 border-bottom border-light';

                    // Rank badge
                    let rankHtml = '';
                    if (entry.rank === 1) rankHtml = `<div class="lb-rank-badge lb-rank-1" title="1st Place!" style="width: 26px; height: 26px; font-size: 11px;"><i class="fas fa-crown"></i></div>`;
                    else if (entry.rank === 2) rankHtml = `<div class="lb-rank-badge lb-rank-2" style="width: 26px; height: 26px; font-size: 12px;">2</div>`;
                    else if (entry.rank === 3) rankHtml = `<div class="lb-rank-badge lb-rank-3" style="width: 26px; height: 26px; font-size: 12px;">3</div>`;
                    else rankHtml = `<div class="lb-rank-badge lb-rank-default" style="width: 26px; height: 26px; font-size: 12px;">${entry.rank}</div>`;

                    // Trend
                    let trendHtml = '';
                    if (entry.trend === 'up') trendHtml = `<i class="fas fa-caret-up text-success"></i>`;
                    else if (entry.trend === 'down') trendHtml = `<i class="fas fa-caret-down text-danger"></i>`;
                    else trendHtml = `<i class="fas fa-minus text-secondary" style="font-size: 10px;"></i>`;

                    row.innerHTML = `
                                                                                        <div class="d-flex align-items-center gap-2" style="width: 60%;">
                                                                                            ${rankHtml}
                                                                                            <img src="${entry.avatar}" class="rounded-circle shadow-sm flex-shrink-0" style="width: 28px; height: 28px; object-fit: cover;">
                                                                                            <div class="fw-bold text-dark text-truncate" style="font-size: 12px;" title="${entry.name}">${entry.name}</div>
                                                                                        </div>
                                                                                        <div class="d-flex align-items-center justify-content-end gap-2" style="width: 40%;">
                                                                                            <div class="lb-score text-primary text-end" style="font-size: 13px;">${entry.score.toLocaleString()} <span class="fw-normal text-muted" style="font-size: 10px;">pts</span></div>
                                                                                            <div class="text-center" style="width: 14px;">${trendHtml}</div>
                                                                                        </div>
                                                                                    `;

                    lbBody.appendChild(row);

                    // Stagger animation
                    setTimeout(() => row.classList.add('lb-row-enter-active'), 50 * idx);
                });
            }

            // Bind Events
            lbFilterBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const clickedFilter = e.target.getAttribute('data-filter');
                    if (currentFilter === clickedFilter) return;

                    currentFilter = clickedFilter;

                    lbFilterBtns.forEach(b => {
                        b.classList.remove('bg-white', 'shadow-sm', 'text-primary', 'active');
                        b.classList.add('text-muted');
                    });

                    e.target.classList.remove('text-muted');
                    e.target.classList.add('bg-white', 'shadow-sm', 'text-primary', 'active');

                    fetchLeaderboard(1);
                });
            });

            lbSearch.addEventListener('input', () => {
                clearTimeout(lbSearchTimer);
                lbSearchTimer = setTimeout(() => fetchLeaderboard(1), 500); // 500ms debounce
            });

            lbPrevBtn.addEventListener('click', () => {
                if (!lbPrevBtn.disabled) fetchLeaderboard(lbCurrentPage - 1);
            });

            lbNextBtn.addEventListener('click', () => {
                if (!lbNextBtn.disabled) fetchLeaderboard(lbCurrentPage + 1);
            });

            // Init fetch delayed slightly to show animation nice
            setTimeout(() => fetchLeaderboard(1), 200);
        });
    </script>

@endpush