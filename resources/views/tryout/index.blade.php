@extends('layouts.simple')

@section('title', 'Daftar Tryout')

@push('styles')
    <style>
        .tryout-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .tryout-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .tryout-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .tryout-meta {
            display: flex;
            gap: 20px;
            margin: 15px 0;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 14px;
        }

        .meta-item i {
            color: #7c3aed;
        }

        .btn-start {
            background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(91, 33, 182, 0.3);
        }

        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(91, 33, 182, 0.4);
            color: white;
        }

        .btn-continue {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin: 30px 0 20px 0;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-ongoing {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-available {
            background: #dcfce7;
            color: #15803d;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #cbd5e1;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        {{-- Ongoing Tryouts --}}
        @if($ongoingTryouts->count() > 0)
            <h2 class="section-title">
                <i class="fas fa-clock me-2"></i>Tryout Sedang Dikerjakan
            </h2>

            @foreach($ongoingTryouts as $ongoing)
                <div class="tryout-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <span class="badge-status badge-ongoing">Sedang Dikerjakan</span>
                            <h3 class="tryout-title mt-2">{{ $ongoing->tugas->judul }}</h3>

                            <div class="tryout-meta">
                                <div class="meta-item">
                                    <i class="fas fa-file-alt"></i>
                                    <span>{{ $ongoing->tugas->sesi_sum_jumlah_soal ?? $ongoing->tugas->sesi->sum('jumlah_soal') }} Soal</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-hourglass-half"></i>
                                    <span>Sisa Waktu: {{ floor($ongoing->sisa_waktu / 60) }} menit</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-chart-line"></i>
                                    <span>Progress: {{ number_format($ongoing->progress, 0) }}%</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('tryout.show', $ongoing->id) }}" class="btn btn-continue">
                            <i class="fas fa-play me-2"></i>Lanjutkan
                        </a>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Available Tryouts --}}
        <h2 class="section-title">
            <i class="fas fa-list me-2"></i>Latihan Mandiri
        </h2>
        <p class="text-muted mb-4">Pilih tryout untuk melihat detail dan memulai pengerjaan</p>

        @php
            $items = $tryoutGroups['latihan'] ?? collect();
        @endphp

        @if($items->count() > 0)
            @foreach($items as $tryout)
                <div class="tryout-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <span class="badge-status badge-available">Tersedia</span>
                            <h3 class="tryout-title mt-2">{{ $tryout->judul }}</h3>

                            @if($tryout->deskripsi)
                                <p class="text-muted mb-3">{{ $tryout->deskripsi }}</p>
                            @endif

                            <div class="tryout-meta">
                                @if($tryout->institusi)
                                    <div class="meta-item">
                                        <i class="fas fa-university"></i>
                                        <span>{{ $tryout->institusi->nama }}</span>
                                    </div>
                                @endif
                                <div class="meta-item">
                                    <i class="fas fa-file-alt"></i>
                                    <span>{{ $tryout->sesi_sum_jumlah_soal ?? $tryout->sesi->sum('jumlah_soal') }} Soal</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ $tryout->durasi }} Menit</span>
                                </div>
                                @if($tryout->waktu_selesai)
                                    <div class="meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>Sampai {{ $tryout->waktu_selesai->format('d M Y') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('tryout.cover', $tryout->id) }}" class="btn btn-start">
                            <i class="fas fa-info-circle me-2"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Belum ada tryout tersedia</h3>
                <p class="text-muted">Tryout akan muncul di sini ketika sudah tersedia</p>
            </div>
        @endif
    </div>
@endsection
