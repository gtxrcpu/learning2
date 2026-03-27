@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="content-header">
        <h1>Dashboard</h1>
        <p>Selamat datang di Nexed Academy</p>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-tasks fa-3x text-primary mb-3"></i>
                    <h5>Tugas</h5>
                    <h2>{{ Auth::user() ? \App\Models\Tugas::where('user_id', Auth::id())->count() : 0 }}</h2>
                    <a href="{{ route('tugas.index') }}" class="btn btn-sm btn-primary mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-question-circle fa-3x text-success mb-3"></i>
                    <h5>Total Soal</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h5>Siswa</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-3x text-warning mb-3"></i>
                    <h5>Pengumpulan</h5>
                    <h2>0</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="mb-4">Tugas Terbaru</h5>
            @if(Auth::user())
                @php
                    $recentTugas = \App\Models\Tugas::where('user_id', Auth::id())->latest()->take(5)->get();
                @endphp
                @if($recentTugas->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Tipe</th>
                                    <th>Soal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTugas as $tugas)
                                    <tr>
                                        <td>{{ $tugas->judul }}</td>
                                        <td><span class="badge bg-primary">{{ ucfirst($tugas->tipe) }}</span></td>
                                        <td>{{ $tugas->sesi->sum('jumlah_soal') }} soal</td>
                                        <td>
                                            <a href="{{ route('tugas.show', $tugas->id) }}" class="btn btn-sm btn-primary">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Belum ada tugas. <a href="{{ route('tugas.create') }}">Buat tugas pertama</a></p>
                @endif
            @endif
        </div>
    </div>
@endsection