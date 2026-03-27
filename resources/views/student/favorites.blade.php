@extends('layouts.main')

@section('title', 'Favorites')

@push('styles')
    <style>
        .favorites-hero {
            background: linear-gradient(120deg, #6366f1, #8b5cf6);
            color: white;
            border-radius: 24px;
            padding: 32px 36px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25);
        }

        .favorites-hero::after {
            content: '';
            position: absolute;
            right: -80px;
            bottom: -80px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
        }

        .favorite-stat {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(8px);
        }

        .section-heading {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 20px;
        }

        .course-card {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            background: white;
            overflow: hidden;
            transition: all 0.25s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            border-color: #c7d2fe;
        }

        .course-thumb {
            height: 160px;
            background: #f8fafc;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 28px;
        }

        .course-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .course-tag {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.75);
            color: white;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-pill {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .course-meta {
            color: #6b7280;
            font-size: 12px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .empty-state {
            border: 1px dashed #d1d5db;
            border-radius: 18px;
            padding: 32px;
            text-align: center;
            color: #6b7280;
            background: #f9fafb;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-fluid px-4 py-4">
            <div class="favorites-hero mb-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <h1 class="fw-bold mb-2">Favorit Kamu</h1>
                        <p class="mb-0 opacity-90">Simpan materi terbaik agar bisa diakses kapan saja.</p>
                    </div>
                    <div class="col-lg-4">
                        <div class="d-flex gap-3 justify-content-lg-end">
                            <div class="favorite-stat">
                                <i class="fas fa-heart"></i>
                                <div>
                                    <div class="fw-bold">{{ $favoriteCourses->count() }}</div>
                                    <div class="small opacity-75">Tersimpan</div>
                                </div>
                            </div>
                            <div class="favorite-stat">
                                <i class="fas fa-fire"></i>
                                <div>
                                    <div class="fw-bold">Top</div>
                                    <div class="small opacity-75">Pilihan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h2 class="section-heading">Koleksi Favorit</h2>
                <div class="row g-4">
                    @forelse($favoriteCourses as $course)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="course-card">
                                <div class="course-thumb">
                                    @if($course->cover_image)
                                        <img src="{{ $course->cover_url }}" alt="{{ $course->judul }}" loading="lazy"
                                            decoding="async">
                                    @else
                                        <i class="fas fa-heart"></i>
                                    @endif
                                    <span class="course-tag">{{ $course->sesi->sum('jumlah_soal') }} modul</span>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge-pill"><i class="fas fa-heart" style="font-size: 10px;"></i>
                                            Favorit</span>
                                        <span class="text-muted small">{{ $course->institusi->kode ?? 'NB' }}</span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2">{{ $course->judul }}</h6>
                                    <div class="course-meta mb-3">
                                        <span><i class="fas fa-clock me-1"></i>{{ $course->durasi ?? 0 }} menit</span>
                                        <span><i class="fas fa-layer-group me-1"></i>{{ $course->sesi->sum('jumlah_soal') }}
                                            soal</span>
                                    </div>
                                    <a href="{{ route('tryout.index') }}"
                                        class="btn btn-outline-secondary btn-sm mt-auto">Lanjut Belajar</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state">
                                <h5 class="fw-bold text-dark mb-2">Belum ada favorit</h5>
                                <p class="mb-3">Tambahkan kursus favorit dari catalog untuk muncul di sini.</p>
                                <a href="{{ route('catalog') }}" class="btn btn-primary btn-sm">Jelajahi Catalog</a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-heading mb-0">Rekomendasi Untukmu</h2>
                    <a href="{{ route('catalog') }}" class="text-decoration-none text-primary fw-semibold">Lihat Semua</a>
                </div>
                <div class="row g-4">
                    @forelse($recommendedCourses as $course)
                        <div class="col-lg-3 col-md-6">
                            <div class="course-card">
                                <div class="course-thumb">
                                    @if($course->cover_image)
                                        <img src="{{ $course->cover_url }}" alt="{{ $course->judul }}" loading="lazy"
                                            decoding="async">
                                    @else
                                        <i class="fas fa-book-open"></i>
                                    @endif
                                    <span class="course-tag">{{ $course->sesi->sum('jumlah_soal') }} modul</span>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge-pill" style="background-color:#e0e7ff;color:#4338ca;">
                                            <i class="fas fa-star" style="font-size: 10px;"></i> Rekomendasi
                                        </span>
                                        <span class="text-muted small">{{ $course->institusi->nama ?? 'Nexed Academy' }}</span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2">{{ $course->judul }}</h6>
                                    <div class="course-meta mb-3">
                                        <span><i class="fas fa-user me-1"></i>{{ $course->user->name ?? 'Tim Mentor' }}</span>
                                        <span><i class="fas fa-clock me-1"></i>{{ $course->durasi ?? 0 }} menit</span>
                                    </div>
                                    <a href="{{ route('tryout.index') }}" class="btn btn-primary btn-sm mt-auto">Mulai</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border">Belum ada rekomendasi untuk ditampilkan.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection