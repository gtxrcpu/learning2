@extends('layouts.app')

@section('title', $tugas->judul)

@push('styles')
    <style>
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .card-header {
            background: #1e40af;
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }

        .nav-tabs {
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link {
            color: #64748b;
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #2563eb;
            border-color: transparent;
        }

        .nav-tabs .nav-link.active {
            color: #2563eb;
            border-bottom: 3px solid #2563eb;
            background: transparent;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .table {
            background: white;
        }

        .table thead th {
            background: #f8fafc;
            color: #1e293b;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
        }

        .action-buttons .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
        }
    </style>
@endpush

@section('content')
    <div class="content-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>{{ $tugas->judul }}</h1>
                <p>{{ $tugas->deskripsi }}</p>
            </div>
            <div>
                <a href="{{ route('tugas.edit', $tugas->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Tugas
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#soal-tugas">
                        <i class="fas fa-file-alt me-2"></i>Soal Tugas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#daftar-soal">
                        <i class="fas fa-list me-2"></i>Daftar Soal
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#daftar-pengumpulan">
                        <i class="fas fa-file-upload me-2"></i>Daftar Pengumpulan
                    </a>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Soal Tugas Tab -->
                <div class="tab-pane fade show active" id="soal-tugas">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="mb-4">Informasi Tugas</h5>
                            <table class="table">
                                <tr>
                                    <th width="200">Judul</th>
                                    <td>{{ $tugas->judul }}</td>
                                </tr>
                                <tr>
                                    <th>Tipe</th>
                                    <td><span class="badge bg-info">{{ ucfirst($tugas->tipe) }}</span></td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $tugas->deskripsi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Mulai</th>
                                    <td>{{ $tugas->waktu_mulai ? $tugas->waktu_mulai->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Selesai</th>
                                    <td>{{ $tugas->waktu_selesai ? $tugas->waktu_selesai->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Durasi</th>
                                    <td>{{ $tugas->durasi ? $tugas->durasi . ' menit' : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Total Sesi</th>
                                    <td>{{ $tugas->sesi->count() }}</td>
                                </tr>
                                <tr>
                                    <th>Total Soal</th>
                                    <td>{{ $tugas->sesi->sum('jumlah_soal') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Daftar Soal Tab -->
                <div class="tab-pane fade" id="daftar-soal">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5>Daftar Soal</h5>
                        @if($tugas->sesi->first())
                            <a href="{{ route('soal.create', ['sesi_id' => $tugas->sesi->first()->id]) }}"
                                class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Soal
                            </a>
                        @endif
                    </div>

                    @foreach($tugas->sesi as $sesi)
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">{{ $sesi->nama }} ({{ $sesi->jumlah_soal }} soal)</h6>

                            @if($sesi->soal->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th width="80">#</th>
                                                <th>Konten Soal</th>
                                                <th width="100">Tipe</th>
                                                <th width="80">Poin</th>
                                                <th width="150">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($sesi->soal as $soal)
                                                <tr>
                                                    <td>{{ $soal->urutan }}</td>
                                                    <td>{!! Str::limit(strip_tags($soal->konten), 100) !!}</td>
                                                    <td>
                                                        @if($soal->tipe == 'pilihan_ganda')
                                                            <span class="badge bg-success">Pilihan Ganda</span>
                                                        @else
                                                            <span class="badge bg-info">Essay</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $soal->poin }}</td>
                                                    <td class="action-buttons">
                                                        <a href="{{ route('soal.edit', $soal->id) }}" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('soal.destroy', $soal->id) }}" method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    Belum ada soal. <a href="{{ route('soal.create', ['sesi_id' => $sesi->id]) }}">Tambah soal
                                        pertama</a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Daftar Pengumpulan Tab -->
                <div class="tab-pane fade" id="daftar-pengumpulan">
                    <h5 class="mb-4">Daftar Pengumpulan</h5>

                    @if($tugas->pengumpulan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Total Jawaban</th>
                                        <th>Nilai Total</th>
                                        <th>Waktu Pengumpulan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tugas->pengumpulan->groupBy('user_id') as $userId => $submissions)
                                        <tr>
                                            <td>{{ $submissions->first()->user->name }}</td>
                                            <td>{{ $submissions->count() }}</td>
                                            <td>{{ $submissions->sum('nilai') ?? '-' }}</td>
                                            <td>{{ $submissions->first()->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Belum ada pengumpulan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection