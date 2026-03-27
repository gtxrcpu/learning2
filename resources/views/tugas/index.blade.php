@extends('layouts.app')

@section('title', 'Daftar Tugas')

@push('styles')
    <style>
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="content-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Daftar Tugas</h1>
                <p>Kelola tugas dan soal ujian Anda</p>
            </div>
            <a href="{{ route('tugas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Tugas Baru
            </a>
        </div>
    </div>

    <div class="row">
        @forelse($tugas as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title mb-0">{{ $item->judul }}</h5>
                            <span class="badge bg-primary">{{ ucfirst($item->tipe) }}</span>
                        </div>

                        <p class="text-muted small">
                            {{ Str::limit($item->deskripsi, 100) }}
                        </p>

                        <div class="d-flex justify-content-between text-muted small mb-3">
                            <span><i class="fas fa-tasks me-1"></i> {{ $item->sesi->sum('jumlah_soal') }} soal</span>
                            <span><i class="fas fa-clock me-1"></i> {{ $item->durasi ?? 0 }} menit</span>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('tugas.show', $item->id) }}" class="btn btn-sm btn-primary flex-grow-1">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            <a href="{{ route('tugas.edit', $item->id) }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <h5>Belum Ada Tugas</h5>
                        <p class="text-muted">Mulai dengan membuat tugas pertama Anda</p>
                        <a href="{{ route('tugas.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Tugas Pertama
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($tugas->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $tugas->links() }}
        </div>
    @endif
@endsection