@extends('layouts.main')

@section('title', $course->judul . ' - Deskripsi Kelas')

@push('styles')
    <style>
        /* Modern Minimalist Variables */
        :root {
            --surface: #ffffff;
            --surface-muted: #f9fafb;
            --border: #e5e7eb;
            --text-main: #111827;
            --text-muted: #6b7280;
            --accent: #2563eb;
            /* Clean safe blue */
            --accent-hover: #1d4ed8;
            --radius-md: 12px;
            --radius-sm: 8px;
        }

        body {
            background-color: var(--surface-muted);
            color: var(--text-main);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        /* Container Layout */
        .detail-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .layout-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 48px;
            align-items: start;
        }

        /* Left Column (Content) */
        .content-col {
            min-width: 0;
            /* Prevents flex overflow */
        }

        .course-label {
            display: inline-flex;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            border: 1px solid var(--border);
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 24px;
        }

        .course-title {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -1px;
            color: var(--text-main);
            margin-bottom: 24px;
        }

        .course-meta-stats {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            padding-bottom: 32px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .meta-stat {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .meta-stat i {
            color: var(--text-main);
        }

        /* Content Sections */
        .section-heading {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--text-main);
        }

        .learning-checklist {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 40px;
        }

        .learning-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .learning-item i {
            margin-top: 4px;
            color: var(--accent);
            font-size: 14px;
        }

        .learning-item p {
            font-size: 15px;
            line-height: 1.6;
            color: var(--text-muted);
            margin: 0;
        }

        .description-text {
            font-size: 16px;
            line-height: 1.8;
            color: var(--text-muted);
        }

        /* Right Column (Sidebar Buy Box) */
        .buy-box {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 24px;
            position: sticky;
            top: 100px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            /* Very subtle shadow */
        }

        .box-thumbnail {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: var(--radius-sm);
            background-color: var(--surface-muted);
            margin-bottom: 24px;
            border: 1px solid var(--border);
        }

        .price-section {
            margin-bottom: 24px;
        }

        .price-strike {
            font-size: 14px;
            color: #9ca3af;
            text-decoration: line-through;
            margin-bottom: 4px;
        }

        .price-current {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1;
        }

        .action-btns {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-primary-clean {
            background-color: var(--accent);
            /* Clean safe blue */
            color: white;
            border: none;
            padding: 14px;
            border-radius: var(--radius-sm);
            font-weight: 800;
            font-size: 16px;
            text-align: center;
            width: 100%;
            transition: all 0.15s ease-out;
            /* 3D button perspective effect */
            box-shadow: 0 6px 0 var(--accent-hover), 0 10px 15px rgba(37, 99, 235, 0.4);
            transform: translateY(0);
            position: relative;
        }

        .btn-primary-clean:hover {
            background-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 0 var(--accent-hover), 0 14px 20px rgba(37, 99, 235, 0.5);
        }

        .btn-primary-clean:active {
            transform: translateY(6px);
            box-shadow: 0 0 0 var(--accent-hover), 0 0 0 rgba(37, 99, 235, 0.0);
        }

        .btn-secondary-clean {
            background-color: var(--surface);
            color: var(--text-muted);
            border: 2px solid var(--border);
            padding: 12px;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 15px;
            text-align: center;
            width: 100%;
            transition: all 0.15s ease-out;
            box-shadow: 0 4px 0 var(--border);
            transform: translateY(0);
        }

        .btn-secondary-clean:hover {
            border-color: #d1d5db;
            color: var(--text-main);
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #d1d5db;
        }

        .btn-secondary-clean:active {
            transform: translateY(4px);
            box-shadow: 0 0 0 var(--border);
        }

        .guarantee {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 12px;
            align-items: center;
            font-size: 13px;
            color: var(--text-muted);
        }

        .guarantee i {
            font-size: 16px;
            color: var(--text-main);
        }

        /* Mobile Sticky Footer */
        .mobile-buy-bar {
            display: none;
            position: fixed;
            bottom: 65px;
            /* Offset to sit above the root bottom-navbar */
            left: 0;
            right: 0;
            background: var(--surface);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            z-index: 1030;
            box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 900px) {
            .layout-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .buy-box {
                position: static;
                border: none;
                padding: 0;
                box-shadow: none;
                background: transparent;
            }

            .box-thumbnail {
                display: none;
                /* Hide redundant image on mobile inside the box */
            }

            .learning-checklist {
                grid-template-columns: 1fr;
            }

            .course-title {
                font-size: 28px;
            }

            .detail-wrapper {
                padding: 32px 20px 100px;
            }

            .buy-box .price-section,
            .buy-box .action-btns {
                display: none;
                /* Move to sticky bar */
            }

            .buy-box .guarantee {
                border-top: 0;
                padding-top: 0;
            }

            .buy-bar-spacer {
                height: 80px;
                /* added space so content isn't hidden behind the sticky bars */
            }

            .mobile-buy-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
            }
        }
    </style>
@endpush

@section('content')

    <div class="detail-wrapper">
        <div class="layout-grid">
            <!-- Content Column -->
            <div class="content-col">
                <!-- Mobile Only Image -->
                <div class="d-md-none mb-4">
                    @if($course->cover_image)
                        <img src="{{ $course->cover_url }}" alt="Thumbnail" class="w-100"
                            style="height: 200px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-muted w-100"
                            style="height: 200px; background-color: var(--surface-muted); border-radius: var(--radius-sm); border: 1px solid var(--border); font-size: 32px;">
                            <i class="far fa-image opacity-50"></i>
                        </div>
                    @endif
                </div>

                <span class="course-label">Kelas Premium</span>

                <h1 class="course-title">{{ $course->judul }}</h1>

                <div class="course-meta-stats">
                    <div class="meta-stat">
                        <i class="fas fa-layer-group"></i>
                        <span>{{ $totalSoal }} Modul</span>
                    </div>
                    <div class="meta-stat">
                        <i class="fas fa-clock"></i>
                        <span>{{ $course->durasi }} Menit</span>
                    </div>
                    <div class="meta-stat">
                        <i class="fas fa-user-friends"></i>
                        <span>{{ $course->enrollment_count ?? 1540 }} Terdaftar</span>
                    </div>
                    <div class="meta-stat">
                        <i class="fas fa-star"></i>
                        <span>4.9 / 5.0</span>
                    </div>
                </div>

                <h3 class="section-heading">Apa yang Anda peroleh?</h3>
                <div class="learning-checklist">
                    <div class="learning-item">
                        <i class="fas fa-check"></i>
                        <p>Akses komprehensif ke {{ $totalSoal }} modul tersusun rapi yang siap dipelajari.</p>
                    </div>
                    <div class="learning-item">
                        <i class="fas fa-check"></i>
                        <p>Simulasi tryout dengan batasan waktu layaknya ujian aslinya.</p>
                    </div>
                    <div class="learning-item">
                        <i class="fas fa-check"></i>
                        <p>Pembahasan dan evaluasi detail segera setelah menyelesaikan sesi pengerjaan.</p>
                    </div>
                    <div class="learning-item">
                        <i class="fas fa-check"></i>
                        <p>Akses tanpa batas, belajar kapan saja sesuai dengan kecepatan Anda.</p>
                    </div>
                </div>

                <h3 class="section-heading">Deskripsi Detail</h3>
                <div class="description-text">
                    @if($course->deskripsi)
                        {!! nl2br(e($course->deskripsi)) !!}
                    @else
                        Materi ini dirancang secara sistematis dengan struktur fundamental untuk memastikan setiap perserta
                        memiliki kemampuan yang matang sebelum menghadapi evaluasi sesungguhnya. Dibangun oleh ahli dan
                        disesuaikan dengan standar kurikulum pengujian terbaru.
                    @endif
                </div>
            </div>

            <!-- Sidebar / Buy Box Column -->
            <div>
                <div class="buy-box">
                    @if($course->cover_image)
                        <img src="{{ $course->cover_url }}" alt="Thumbnail" class="box-thumbnail">
                    @else
                        <div class="box-thumbnail d-flex align-items-center justify-content-center text-muted"
                            style="font-size: 32px;">
                            <i class="far fa-image opacity-50"></i>
                        </div>
                    @endif

                    <div class="price-section">
                        @if(!$course->is_free)
                            <div class="price-strike">Rp {{ number_format(($course->price ?? 149000) * 1.5, 0, ',', '.') }}
                            </div>
                            <div class="price-current">{{ $course->formatted_price ?? 'Rp 149.000' }}</div>
                        @else
                            <div class="price-current" style="color: #10b981;">Gratis</div>
                        @endif
                    </div>

                    <div class="action-btns">
                        @if(!$course->is_free)
                            <form action="{{ route('cart.add', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-secondary-clean">Masukkan Keranjang</button>
                            </form>
                            <form action="{{ route('checkout.buy-now', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary-clean">Beli Sekarang</button>
                            </form>
                        @else
                            <form action="{{ route('course.enroll', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary-clean">Ambil Course Gratis</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="buy-bar-spacer d-md-none"></div>
    </div>

    <!-- Mobile Sticky Bar -->
    <div class="mobile-buy-bar d-md-none">
        <div style="min-width: 0;">
            @if(!$course->is_free)
                <div style="font-size: 11px; text-decoration: line-through; color: #9ca3af;">Rp
                    {{ number_format(($course->price ?? 149000) * 1.5, 0, ',', '.') }}
                </div>
                <div style="font-size: 20px; font-weight: 800; line-height: 1;">{{ $course->formatted_price ?? 'Rp 149.000' }}
                </div>
            @else
                <div style="font-size: 20px; font-weight: 800; line-height: 1; color: #10b981;">Gratis</div>
            @endif
        </div>

        <div class="d-flex gap-2" style="flex-shrink: 0;">
            @if(!$course->is_free)
                <form action="{{ route('cart.add', $course->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-secondary-clean"
                        style="padding: 10px 14px; width: auto; font-size: 13px;"><i class="fas fa-cart-plus me-1"></i>
                        Keranjang</button>
                </form>
                <form action="{{ route('checkout.buy-now', $course->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-primary-clean"
                        style="padding: 10px 20px; width: auto; font-size: 14px;">Beli</button>
                </form>
            @else
                <form action="{{ route('course.enroll', $course->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-primary-clean" style="padding: 10px 20px; width: auto;">Ambil</button>
                </form>
            @endif
        </div>
    </div>

@endsection