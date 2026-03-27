@extends('layouts.main')

@section('title', $tugas->judul)

@push('styles')
    <style>
        .tryout-page {
            --color-primary: #2563eb;
            --color-secondary: #0f172a;
            --color-accent: #f97316;
            --color-neutral-900: #0f172a;
            --color-neutral-700: #334155;
            --color-neutral-500: #64748b;
            --color-neutral-200: #e2e8f0;
            --color-neutral-100: #f1f5f9;
            --color-surface: #ffffff;
            --color-background: #f8fafc;
            --color-success: #16a34a;
            --color-warning: #d97706;
            --color-danger: #dc2626;
            --shadow-sm: 0 6px 18px rgba(15, 23, 42, 0.08);
            --shadow-md: 0 16px 36px rgba(15, 23, 42, 0.12);
            --radius-xl: 24px;
            --radius-lg: 18px;
            --radius-md: 12px;
            color: var(--color-secondary);
            background: var(--color-background);
        }

        .tryout-shell {
            max-width: 1120px;
            margin: 0 auto;
            padding: 32px 20px 64px;
        }

        .tryout-hero {
            position: relative;
            min-height: 260px;
            border-radius: var(--radius-xl);
            overflow: hidden;
            background-size: cover;
            background-position: center;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: flex-end;
        }

        .tryout-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(15, 23, 42, 0.78), rgba(37, 99, 235, 0.55));
        }

        .tryout-hero-content {
            position: relative;
            z-index: 1;
            padding: 36px;
            color: white;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 16px;
            animation: fadeUp 0.6s ease;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .hero-title {
            font-size: 34px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.82);
        }

        .hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .tryout-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 28px;
            margin-top: 28px;
        }

        .section-card {
            background: var(--color-surface);
            border: 1px solid var(--color-neutral-200);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            animation: fadeUp 0.7s ease;
        }

        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.12);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--color-neutral-900);
        }

        .section-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            background: rgba(37, 99, 235, 0.12);
            color: var(--color-primary);
        }

        .content-body {
            color: var(--color-neutral-700);
            line-height: 1.7;
            font-size: 15px;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .info-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            color: var(--color-neutral-700);
            font-size: 15px;
        }

        .info-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(16, 185, 129, 0.12);
            color: var(--color-success);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .history-table th {
            text-align: left;
            font-size: 11px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--color-neutral-500);
            padding: 12px 0;
            border-bottom: 1px solid var(--color-neutral-200);
        }

        .history-table td {
            padding: 14px 0;
            border-bottom: 1px solid var(--color-neutral-100);
            color: var(--color-neutral-700);
        }

        .history-table tr:last-child td {
            border-bottom: none;
        }

        .badge-status {
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-success {
            background: rgba(22, 163, 74, 0.12);
            color: var(--color-success);
        }

        .badge-info {
            background: rgba(37, 99, 235, 0.12);
            color: var(--color-primary);
        }

        .badge-danger {
            background: rgba(220, 38, 38, 0.12);
            color: var(--color-danger);
        }

        .badge-neutral {
            background: rgba(148, 163, 184, 0.16);
            color: var(--color-neutral-500);
        }

        .sidebar-card {
            background: var(--color-surface);
            border: 1px solid var(--color-neutral-200);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 96px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            color: var(--color-neutral-900);
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: var(--radius-md);
            background: var(--color-neutral-100);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(37, 99, 235, 0.12);
            color: var(--color-primary);
            font-size: 18px;
        }

        .stat-value {
            font-weight: 700;
            color: var(--color-neutral-900);
        }

        .stat-label {
            font-size: 12px;
            color: var(--color-neutral-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary-solid {
            background: var(--color-primary);
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
        }

        .btn-primary-solid:hover {
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.3);
            transform: translateY(-1px);
            color: white;
        }

        .btn-primary-solid:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-outline {
            border: 1px solid var(--color-neutral-200);
            color: var(--color-neutral-700);
            background: transparent;
            padding: 10px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            width: 100%;
            transition: background 0.2s ease, transform 0.2s ease;
            text-align: center;
        }

        .btn-outline:hover {
            background: var(--color-neutral-100);
            transform: translateY(-1px);
            color: var(--color-neutral-900);
        }

        .icon-animated {
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .section-card:hover .icon-animated,
        .btn-primary-solid:hover .icon-animated,
        .btn-outline:hover .icon-animated {
            transform: translateY(-1px) scale(1.03);
        }

        .state-card {
            background: var(--color-surface);
            border: 1px solid var(--color-neutral-200);
            border-radius: var(--radius-lg);
            padding: 20px;
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 18px;
            align-items: center;
            box-shadow: var(--shadow-sm);
            margin-top: 24px;
        }

        .state-illustration {
            width: 120px;
            height: 120px;
            border-radius: 16px;
            background: var(--color-neutral-100);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .state-title {
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--color-neutral-900);
        }

        .state-text {
            color: var(--color-neutral-500);
            font-size: 14px;
        }

        .state-error {
            border-color: rgba(220, 38, 38, 0.3);
            background: rgba(248, 113, 113, 0.08);
        }

        .state-warning {
            border-color: rgba(217, 119, 6, 0.3);
            background: rgba(251, 191, 36, 0.12);
        }

        .state-loading {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            background: var(--color-neutral-100);
            color: var(--color-neutral-700);
            font-size: 14px;
        }

        .spinner {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid rgba(37, 99, 235, 0.2);
            border-top-color: var(--color-primary);
            animation: spin 1s linear infinite;
        }

        .btn-spinner {
            display: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        .btn-loading .btn-spinner {
            display: inline-flex;
        }

        .btn-loading .btn-label {
            opacity: 0.8;
        }

        .button-row {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1024px) {
            .tryout-grid {
                grid-template-columns: 1fr;
            }

            .sidebar-card {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .tryout-hero-content {
                padding: 28px;
            }

            .hero-title {
                font-size: 28px;
            }

            .section-card {
                padding: 20px;
            }

            .state-card {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .state-illustration {
                margin: 0 auto;
            }
        }

        @media (max-width: 480px) {
            .tryout-shell {
                padding: 24px 16px 48px;
            }

            .hero-title {
                font-size: 24px;
            }

            .hero-meta {
                gap: 10px;
                font-size: 12px;
            }

            .section-title {
                font-size: 18px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper tryout-page">
        <div class="tryout-shell">
            <div class="tryout-hero" id="tryoutHero"
                data-cover-url="{{ $tugas->cover_url ?? asset('assets/img/default-cover.jpg') }}">
                <div class="tryout-hero-overlay"></div>
                <div class="tryout-hero-content">
                    <div class="d-flex flex-wrap gap-2">
                        <span class="hero-pill">{{ $tugas->tipe }}</span>
                        @if($tugas->institusi)
                            <span class="hero-pill"><i class="fa-solid fa-building-columns icon-animated"></i>
                                {{ $tugas->institusi->nama }}</span>
                        @endif
                    </div>
                    <h1 class="hero-title">{{ $tugas->judul }}</h1>
                    <div class="hero-meta">
                        <span><i class="fa-solid fa-calendar-days icon-animated"></i> Dibuat
                            {{ $tugas->created_at->format('d M Y') }}</span>
                        <span><i class="fa-solid fa-layer-group icon-animated"></i> {{ $totalSoal }} soal</span>
                        <span><i class="fa-solid fa-clock icon-animated"></i> {{ $tugas->durasi }} menit</span>
                    </div>
                </div>
            </div>

            @if(session('error'))
                <div class="state-card state-error">
                    <div class="state-illustration">
                        <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="36" cy="36" r="28" fill="#FEE2E2" />
                            <path d="M24 24L48 48" stroke="#DC2626" stroke-width="4" stroke-linecap="round" />
                            <path d="M48 24L24 48" stroke="#DC2626" stroke-width="4" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div>
                        <div class="state-title">Terjadi Kendala</div>
                        <div class="state-text">{{ session('error') }}</div>
                    </div>
                </div>
            @endif

            <div class="tryout-grid">
                <div class="d-flex flex-column gap-4">
                    <div class="section-card">
                        <div class="section-title">
                            <span class="section-icon"><i class="fa-solid fa-align-left icon-animated"></i></span>
                            <span>Deskripsi</span>
                        </div>
                        @if($tugas->deskripsi)
                            <div class="content-body">{!! nl2br(e($tugas->deskripsi)) !!}</div>
                        @else
                            <div class="state-card">
                                <div class="state-illustration">
                                    <svg width="72" height="72" viewBox="0 0 72 72" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="14" y="16" width="44" height="40" rx="10" fill="#DBEAFE" />
                                        <path d="M24 32H48" stroke="#2563EB" stroke-width="4" stroke-linecap="round" />
                                        <path d="M24 42H40" stroke="#2563EB" stroke-width="4" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="state-title">Belum ada deskripsi</div>
                                    <div class="state-text">Informasi detail akan tersedia segera setelah pengelola menambahkan
                                        deskripsi tryout.</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="section-card">
                        <div class="section-title">
                            <span class="section-icon"><i class="fas fa-clipboard-list icon-animated"></i></span>
                            <span>Petunjuk Pengerjaan</span>
                        </div>
                        <ul class="info-list">
                            <li class="info-item">
                                <span class="info-icon"><i class="fa-solid fa-wifi"></i></span>
                                <span>Pastikan perangkat Anda terhubung dengan koneksi internet yang stabil.</span>
                            </li>
                            <li class="info-item">
                                <span class="info-icon"><i class="fa-solid fa-hourglass-half"></i></span>
                                <span>Waktu pengerjaan adalah <strong>{{ $tugas->durasi }} menit</strong>. Waktu berjalan
                                    otomatis setelah tombol mulai ditekan.</span>
                            </li>
                            <li class="info-item">
                                <span class="info-icon"><i class="fa-solid fa-list-check"></i></span>
                                <span>Kerjakan soal dengan teliti. Anda dapat melewati soal sulit dan kembali lagi.</span>
                            </li>
                            <li class="info-item">
                                <span class="info-icon"><i class="fa-solid fa-user-shield"></i></span>
                                <span>Dilarang melakukan kecurangan dalam bentuk apapun selama ujian berlangsung.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="section-card">
                        <div class="section-title">
                            <span class="section-icon"><i class="fa-solid fa-clock-rotate-left icon-animated"></i></span>
                            <span>Riwayat Percobaan</span>
                        </div>
                        @if(isset($history) && count($history) > 0)
                            <div class="table-responsive">
                                <table class="history-table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th>Nilai</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($history as $attempt)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold">{{ $attempt->created_at->format('d M Y') }}</div>
                                                    <small class="text-muted">{{ $attempt->created_at->format('H:i') }} WIB</small>
                                                </td>
                                                <td>
                                                    @if($attempt->status == 'selesai')
                                                        <span class="badge-status badge-success"><i
                                                                class="fa-solid fa-circle-check"></i> Selesai</span>
                                                    @elseif($attempt->status == 'sedang_mengerjakan')
                                                        <span class="badge-status badge-info"><i class="fa-solid fa-spinner"></i>
                                                            Berlangsung</span>
                                                    @elseif($attempt->status == 'diskualifikasi')
                                                        <span class="badge-status badge-danger"><i class="fa-solid fa-circle-xmark"></i>
                                                            Diskualifikasi</span>
                                                    @else
                                                        <span class="badge-status badge-neutral">{{ ucfirst($attempt->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($attempt->status == 'sedang_mengerjakan')
                                                        <span class="text-muted">-</span>
                                                    @else
                                                        <span class="fw-bold">{{ number_format($attempt->total_nilai, 0) }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($attempt->status == 'sedang_mengerjakan')
                                                        <a href="{{ route('tryout.show', $attempt->id) }}"
                                                            class="btn-outline text-decoration-none">Lanjut</a>
                                                    @else
                                                        <a href="{{ route('tryout.result', $attempt->id) }}"
                                                            class="btn-outline text-decoration-none">Detail</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="state-card">
                                <div class="state-illustration">
                                    <svg width="72" height="72" viewBox="0 0 72 72" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="12" y="14" width="48" height="44" rx="12" fill="#E2E8F0" />
                                        <path d="M24 34H48" stroke="#64748B" stroke-width="4" stroke-linecap="round" />
                                        <path d="M24 44H40" stroke="#64748B" stroke-width="4" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="state-title">Belum ada percobaan</div>
                                    <div class="state-text">Mulai tryout pertama Anda untuk melihat histori hasil di sini.</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <aside class="sidebar-card">
                    <h3 class="sidebar-title">Ringkasan Tryout</h3>
                    <div class="stat-item">
                        <span class="stat-icon"><i class="fa-solid fa-clock icon-animated"></i></span>
                        <div>
                            <div class="stat-label">Durasi</div>
                            <div class="stat-value">{{ $tugas->durasi }} Menit</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-icon" style="background: rgba(249, 115, 22, 0.15); color: var(--color-accent);">
                            <i class="fa-solid fa-file-circle-check icon-animated"></i>
                        </span>
                        <div>
                            <div class="stat-label">Total Soal</div>
                            <div class="stat-value">{{ $totalSoal }} Soal</div>
                        </div>
                    </div>
                    @if($tugas->waktu_selesai)
                        <div class="stat-item">
                            <span class="stat-icon" style="background: rgba(217, 119, 6, 0.15); color: var(--color-warning);">
                                <i class="fa-solid fa-hourglass-end icon-animated"></i>
                            </span>
                            <div>
                                <div class="stat-label">Batas Waktu</div>
                                <div class="stat-value">{{ $tugas->waktu_selesai->format('d M Y') }}</div>
                            </div>
                        </div>
                    @endif

                    @if($totalSoal == 0)
                        <div class="state-card state-warning">
                            <div class="state-illustration">
                                <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="36" cy="36" r="28" fill="#FEF3C7" />
                                    <path d="M36 22V40" stroke="#D97706" stroke-width="4" stroke-linecap="round" />
                                    <circle cx="36" cy="48" r="3" fill="#D97706" />
                                </svg>
                            </div>
                            <div>
                                <div class="state-title">Soal belum tersedia</div>
                                <div class="state-text">Tryout belum memiliki soal, silakan kembali beberapa saat lagi.</div>
                            </div>
                        </div>
                    @endif

                    <div class="state-loading" id="startLoading">
                        <span class="spinner"></span>
                        <span>Sedang menyiapkan sesi ujian...</span>
                    </div>

                    <div class="button-row mt-3">
                        <form action="{{ route('tryout.start', $tugas->id) }}" method="POST" id="startTryoutForm">
                            @csrf
                            <button type="submit" class="btn-primary-solid" id="startTryoutButton" @if($totalSoal == 0)
                            disabled @endif>
                                <span class="btn-label"><i class="fa-solid fa-play icon-animated"></i> Mulai Belajar</span>
                                <span class="btn-spinner"></span>
                            </button>
                        </form>
                        <a href="{{ route('catalog') }}" class="btn-outline text-decoration-none mt-2"><i
                                class="fa-solid fa-arrow-left icon-animated me-2"></i> Kembali ke Katalog</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const tryoutHero = document.getElementById('tryoutHero');
        const startTryoutForm = document.getElementById('startTryoutForm');
        const startTryoutButton = document.getElementById('startTryoutButton');
        const startLoading = document.getElementById('startLoading');

        if (tryoutHero) {
            const coverUrl = tryoutHero.dataset.coverUrl;
            if (coverUrl) {
                tryoutHero.style.backgroundImage = `url('${coverUrl}')`;
            }
        }

        if (startTryoutForm && startTryoutButton) {
            startTryoutForm.addEventListener('submit', () => {
                startTryoutButton.classList.add('btn-loading');
                startTryoutButton.setAttribute('disabled', 'disabled');
                if (startLoading) {
                    startLoading.style.display = 'flex';
                }
            });
        }
    </script>
@endpush