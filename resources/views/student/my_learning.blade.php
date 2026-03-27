@extends('layouts.main')

@section('title', 'My Learning')

@push('styles')
    <style>
        /* Trenning UI Custom Styles */
        .bg-gray-50 {
            background-color: #f9fafb;
        }

        /* Horizontal Card (Continue Learning) */
        .card-horizontal {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            transition: all 0.2s ease;
            height: 100%;
        }

        .card-horizontal:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .card-horizontal .row {
            height: 100%;
        }

        .card-img-wrapper {
            height: 100%;
            min-height: 180px;
            position: relative;
        }

        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-material-count {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Vertical Card (All Materials) */
        .card-vertical {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: white;
            transition: all 0.2s ease;
            height: 100%;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .card-gradient {
            width: 100%;
            height: 100%;
        }

        .gradient-0 {
            background: linear-gradient(45deg, #fca5a5, #f87171);
        }

        .gradient-1 {
            background: linear-gradient(45deg, #86efac, #4ade80);
        }

        .gradient-2 {
            background: linear-gradient(45deg, #93c5fd, #60a5fa);
        }

        .card-vertical:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .card-vertical-img {
            height: 160px;
            background-color: #f3f4f6;
            position: relative;
        }

        .card-vertical-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Utility Pills & Badges */
        .badge-pill-blue {
            background-color: #dbeafe;
            color: #1e40af;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-pill-orange {
            background-color: #ffedd5;
            color: #9a3412;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-tag {
            background-color: #f3f4f6;
            color: #4b5563;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
        }

        /* Filter Chips */
        .filter-chip {
            padding: 8px 16px;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 500;
            color: #4b5563;
            background: #f3f4f6;
            border: none;
            transition: all 0.2s;
        }

        .filter-chip.active {
            background: #1f2937;
            /* Dark Gray/Black */
            color: white;
        }

        .filter-chip:hover:not(.active) {
            background: #e5e7eb;
        }

        /* Progress Bar */
        .progress-slim {
            height: 6px;
            border-radius: 9999px;
            background-color: #f3f4f6;
            margin-top: 12px;
            margin-bottom: 12px;
        }

        .progress-bar-custom {
            background-color: #10b981 !important;
            /* Emerald 500 */
            border-radius: 9999px;
        }

        /* Typography */
        .section-heading {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            line-height: 1.4;
            margin-bottom: 8px;
            display: -webkit-box;
            line-clamp: 2;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-outline-custom {
            border: 1px solid #d1d5db;
            color: #374151;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 16px;
            border-radius: 8px;
            background: white;
        }

        .btn-outline-custom:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <!-- No Sidebar for this layout per reference image, just full width content -->
        <div class="container-fluid px-4 py-4">

            <!-- Continue Learning Section -->
            <h2 class="section-heading">Continue Learning</h2>

            <div class="row g-4 mb-5">
                @forelse($inProgressCourses as $course)
                    <div class="col-xl-6 col-lg-12">
                        <div class="card-horizontal">
                            <div class="d-flex flex-column h-100">
                                <!-- Top Section: Image + Content -->
                                <div class="row g-0 flex-grow-1">
                                    <!-- Left: Image -->
                                    <div class="col-4">
                                        <div class="card-img-wrapper p-3 pb-0 h-100">
                                            <div class="position-relative h-100 rounded-3 overflow-hidden">
                                                @if($course->cover_image)
                                                    <img src="{{ $course->cover_url }}" alt="{{ $course->judul }}" loading="lazy"
                                                        decoding="async">
                                                @else
                                                    <div
                                                        style="width: 100%; height: 100%; background: linear-gradient(135deg, #a5b4fc, #6366f1); display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-image text-white fa-2x opacity-50"></i>
                                                    </div>
                                                @endif
                                                <div class="badge-material-count">
                                                    <i class="fas fa-layer-group" style="font-size: 10px;"></i>
                                                    {{ $course->sesi->sum('jumlah_soal') }} Materials
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right: Content -->
                                    <div class="col-8">
                                        <div class="p-4 pe-4 pb-2 pt-4 d-flex flex-column h-100">
                                            <div class="mb-2">
                                                <span class="badge-pill-blue">
                                                    <i class="fas fa-book-open" style="font-size: 10px;"></i> Course
                                                </span>
                                            </div>
                                            <h3 class="card-title mb-2">{{ $course->judul }}</h3>

                                            @php
                                                $tryout = $course->tryoutSiswa->first();
                                                $progress = $tryout ? $tryout->progress : 0;
                                                $progressFormatted = number_format($progress, 0);
                                            @endphp
                                            <div
                                                class="d-flex align-items-center justify-content-between text-muted small mb-2">
                                                <span class="fw-medium text-dark">Progress: {{ $progressFormatted }}%</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="progress progress-slim flex-grow-1"
                                                    style="height: 10px; border-radius: 9999px; background-color: #f1f5f9; overflow: hidden; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);">
                                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                                        role="progressbar"
                                                        style="width: {{ $progressFormatted }}%; background-color: #10b981 !important; border-radius: 9999px;"
                                                        aria-valuenow="{{ $progressFormatted }}" aria-valuemin="0"
                                                        aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <a href="{{ route('tryout.cover', $course->id) }}"
                                                    class="btn-outline-custom text-decoration-none py-1 px-3"
                                                    style="font-size: 14px;">
                                                    Continue
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Section: Footer Removed -->
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center py-4">
                            <p class="text-muted mb-0">No active courses. Start exploring below!</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- All Materials Section -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <h2 class="section-heading mb-0 me-2">All Materials <span
                            class="text-muted fw-normal fs-6 ms-1">{{ count($newEnrollments) }}</span></h2>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div class="d-flex gap-2">
                    <button class="filter-chip active">All Status</button>
                    <button class="filter-chip">Not Started</button>
                    <button class="filter-chip">In Progress</button>
                    <button class="filter-chip">Completed</button>
                </div>

                <div class="d-flex gap-2">
                    <div class="position-relative">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"
                            style="font-size: 14px;"></i>
                        <input type="text" class="form-control ps-5 border-0 bg-white" placeholder="Search..."
                            style="border-radius: 8px; font-size: 14px; min-width: 200px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    </div>
                    <button class="btn btn-white border d-flex align-items-center gap-2 px-3 rounded-3"
                        style="font-size: 14px; font-weight: 500;">
                        <i class="fas fa-filter text-muted"></i> Add Filter
                    </button>
                    <button class="btn btn-white border d-flex align-items-center gap-2 px-3 rounded-3"
                        style="font-size: 14px; font-weight: 500;">
                        <i class="fas fa-sort text-muted"></i> Sort by
                    </button>
                </div>
            </div>

            <!-- Materials Grid -->
            <div class="row g-4">
                @forelse($newEnrollments as $course)
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                        <div class="card-vertical">
                            <!-- Image Area -->
                            <div class="card-vertical-img">
                                @if($course->cover_image)
                                    <img src="{{ $course->cover_url }}" alt="{{ $course->judul }}" loading="lazy" decoding="async">
                                @else
                                    <div class="card-gradient gradient-{{ $loop->index % 3 }}"></div>
                                @endif

                                <!-- Badges on Image -->
                                <div class="badge-material-count">
                                    <i class="fas fa-layer-group" style="font-size: 10px;"></i>
                                    {{ $course->sesi->sum('jumlah_soal') }} Materials
                                </div>
                            </div>

                            <!-- Content Area -->
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="mb-2">
                                    @if($loop->index % 2 == 0)
                                        <span class="badge-pill-orange">
                                            <i class="fas fa-file-alt" style="font-size: 10px;"></i> Quiz
                                        </span>
                                    @else
                                        <span class="badge-pill-blue">
                                            <i class="fas fa-book-open" style="font-size: 10px;"></i> Course
                                        </span>
                                    @endif

                                    <span class="text-primary small ms-1"><i class="fas fa-award ms-1"></i> Certified</span>
                                </div>

                                <h3 class="card-title">{{ $course->judul }}</h3>

                                <div class="d-flex gap-2 flex-wrap mb-4 mt-2">
                                    <span class="badge-tag">UI/UX Design</span>
                                    <span class="badge-tag">Urgent</span>
                                </div>

                                <div
                                    class="mt-auto pt-3 border-top border-light d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="text-warning fw-bold d-flex align-items-center gap-1"
                                            style="font-size: 14px;">
                                            <i class="fas fa-star-half-alt"></i> 20pts
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">Passing point 20 pts</div>
                                    </div>
                                    <a href="{{ route('tryout.cover', $course->id) }}"
                                        class="btn-outline-custom text-decoration-none">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        No materials found.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection