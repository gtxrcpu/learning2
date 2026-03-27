@extends('layouts.admin')

@section('title', 'Learning Content')

@section('content')
    <div class="content-area">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <div class="fw-semibold mb-2">Periksa kembali input berikut:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="page-loader" id="pageLoader">
            <div class="loader-card">
                <div class="loader-spinner"></div>
                <div class="loader-text">Memuat data...</div>
            </div>
        </div>

        <div class="section-tabs mb-4">
            <a href="{{ route('admin.learning-content.index', ['tab' => 'courses']) }}"
                class="tab-pill {{ $tab === 'courses' ? 'active' : '' }}">Course</a>
            <a href="{{ route('admin.learning-content.index', ['tab' => 'pages']) }}"
                class="tab-pill {{ $tab === 'pages' ? 'active' : '' }}">Page</a>
            <a href="{{ route('admin.learning-content.index', ['tab' => 'assignments']) }}"
                class="tab-pill {{ $tab === 'assignments' ? 'active' : '' }}">Assignment</a>
            <a href="{{ route('admin.learning-content.index', ['tab' => 'paths']) }}"
                class="tab-pill {{ $tab === 'paths' ? 'active' : '' }}">Learning Path</a>
        </div>

        @if ($tab === 'pages')
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Page</h5>
                        <p class="panel-subtitle">Gunakan filter untuk mengatur sesi pembelajaran.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.learning-content.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="pages">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label">Cari Page</label>
                            <input type="text" name="page_search" class="form-control"
                                value="{{ request('page_search') }}" placeholder="Nama sesi">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Tryout</label>
                            <select name="page_tugas_id" class="form-select">
                                <option value="">Semua</option>
                                @foreach ($tugasList as $tugas)
                                    <option value="{{ $tugas->id }}"
                                        {{ request('page_tugas_id') == $tugas->id ? 'selected' : '' }}>
                                        {{ $tugas->judul }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-2"></i>Terapkan</button>
                    </div>
                </form>
            </div>

            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">{{ $editPage ? 'Edit Page' : 'Tambah Page Baru' }}</h5>
                        <p class="panel-subtitle">Page merepresentasikan sesi atau bab dalam tryout.</p>
                    </div>
                </div>
                <form method="POST"
                    action="{{ $editPage ? route('admin.learning-content.pages.update', $editPage->id) : route('admin.learning-content.pages.store') }}"
                    class="js-loading-form">
                    @csrf
                    @if ($editPage)
                        @method('PUT')
                    @endif
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label">Tryout</label>
                            <select name="tugas_id" class="form-select" required>
                                <option value="">Pilih tryout</option>
                                @foreach ($tugasList as $tugas)
                                    <option value="{{ $tugas->id }}"
                                        {{ old('tugas_id', $editPage->tugas_id ?? '') == $tugas->id ? 'selected' : '' }}>
                                        {{ $tugas->judul }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Nama Page</label>
                            <input type="text" name="nama" class="form-control"
                                value="{{ old('nama', $editPage->nama ?? '') }}" required>
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label">Jumlah Soal</label>
                            <input type="number" name="jumlah_soal" class="form-control"
                                value="{{ old('jumlah_soal', $editPage->jumlah_soal ?? 0) }}" min="0">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ $editPage ? 'Simpan Perubahan' : 'Tambah Page' }}
                        </button>
                        @if ($editPage)
                            <a href="{{ route('admin.learning-content.index', ['tab' => 'pages']) }}"
                                class="btn btn-outline-secondary">Batal</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Daftar Page</h5>
                        <p class="panel-subtitle">Menampilkan {{ $pages->total() }} page.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($pages as $page)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon purple">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">{{ $page->nama }}</div>
                                    <div class="card-subtitle">{{ $page->tugas->judul ?? '-' }}</div>
                                </div>
                                <span class="pill-score">{{ $page->jumlah_soal }} soal</span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Tryout</span>
                                    <span class="detail-value">{{ $page->tugas->judul ?? '-' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Jumlah Soal</span>
                                    <span class="detail-value">{{ $page->jumlah_soal }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.learning-content.index', ['tab' => 'pages', 'edit_page_id' => $page->id]) }}"
                                    class="btn btn-sm btn-outline-primary js-loading-link">Edit</a>
                                <form method="POST"
                                    action="{{ route('admin.learning-content.pages.destroy', $page->id) }}"
                                    onsubmit="return confirm('Hapus page ini?')" class="js-loading-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-file-alt"></i></div>
                            <div class="empty-title">Belum ada page</div>
                            <div class="empty-subtitle">Tambahkan page agar struktur materi lebih rapi.</div>
                        </div>
                    @endforelse
                </div>
                @if ($pages->hasPages())
                    <div class="mt-3">
                        {{ $pages->links() }}
                    </div>
                @endif
            </div>
        @elseif ($tab === 'assignments')
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Assignment</h5>
                        <p class="panel-subtitle">Assignment diambil dari tryout bertipe latihan.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.learning-content.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="assignments">
                    <div class="row g-3">
                        <div class="col-lg-5">
                            <label class="form-label">Cari Assignment</label>
                            <input type="text" name="assignment_search" class="form-control"
                                value="{{ request('assignment_search') }}" placeholder="Judul assignment">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Institusi</label>
                            <select name="assignment_institusi_id" class="form-select">
                                <option value="">Semua</option>
                                @foreach ($institusiList as $institusi)
                                    <option value="{{ $institusi->id }}"
                                        {{ request('assignment_institusi_id') == $institusi->id ? 'selected' : '' }}>
                                        {{ $institusi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Status</label>
                            <select name="assignment_status" class="form-select">
                                <option value="">Semua</option>
                                <option value="1" {{ request('assignment_status') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ request('assignment_status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-2"></i>Terapkan</button>
                    </div>
                </form>
            </div>

            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Tambah Assignment</h5>
                        <p class="panel-subtitle">Assignment otomatis bertipe latihan.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.learning-content.courses.store') }}" enctype="multipart/form-data" class="js-loading-form">
                    @csrf
                    <input type="hidden" name="tipe" value="latihan">
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="form-label">Judul</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Institusi</label>
                            <select name="institusi_id" class="form-select">
                                <option value="">Tidak ada</option>
                                @foreach ($institusiList as $institusi)
                                    <option value="{{ $institusi->id }}"
                                        {{ old('institusi_id') == $institusi->id ? 'selected' : '' }}>
                                        {{ $institusi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Durasi (menit)</label>
                            <input type="number" name="durasi" class="form-control" value="{{ old('durasi') }}" min="1">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Waktu Mulai</label>
                            <input type="datetime-local" name="waktu_mulai" class="form-control"
                                value="{{ old('waktu_mulai') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Waktu Selesai</label>
                            <input type="datetime-local" name="waktu_selesai" class="form-control"
                                value="{{ old('waktu_selesai') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Cover</label>
                            <input type="file" name="cover_image" class="form-control">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Assignment</button>
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Daftar Assignment</h5>
                        <p class="panel-subtitle">Menampilkan {{ $assignments->total() }} assignment.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($assignments as $assignment)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon orange">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">{{ $assignment->judul }}</div>
                                    <div class="card-subtitle">{{ $assignment->institusi->nama ?? '-' }}</div>
                                </div>
                                <span class="pill {{ $assignment->status ? 'pill-success' : 'pill-muted' }}">
                                    {{ $assignment->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Durasi</span>
                                    <span class="detail-value">{{ $assignment->durasi ?? '-' }} menit</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Jumlah Soal</span>
                                    <span class="detail-value">{{ $assignment->sesi->sum('jumlah_soal') }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.tugas.edit', $assignment->id) }}"
                                    class="btn btn-sm btn-outline-primary js-loading-link">Edit</a>
                                <form method="POST"
                                    action="{{ route('admin.tugas.destroy', $assignment->id) }}"
                                    onsubmit="return confirm('Hapus assignment ini?')" class="js-loading-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-file-signature"></i></div>
                            <div class="empty-title">Belum ada assignment</div>
                            <div class="empty-subtitle">Assignment akan muncul saat course bertipe latihan ditambahkan.</div>
                        </div>
                    @endforelse
                </div>
                @if ($assignments->hasPages())
                    <div class="mt-3">
                        {{ $assignments->links() }}
                    </div>
                @endif
            </div>
        @elseif ($tab === 'paths')
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Learning Path</h5>
                        <p class="panel-subtitle">Learning path dirangkum dari koleksi course yang tersedia.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.learning-content.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="paths">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label">Cari Path</label>
                            <input type="text" name="path_search" class="form-control"
                                value="{{ request('path_search') }}" placeholder="Judul course">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Institusi</label>
                            <select name="path_institusi_id" class="form-select">
                                <option value="">Semua</option>
                                @foreach ($institusiList as $institusi)
                                    <option value="{{ $institusi->id }}"
                                        {{ request('path_institusi_id') == $institusi->id ? 'selected' : '' }}>
                                        {{ $institusi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-2"></i>Terapkan</button>
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Learning Path Tersedia</h5>
                        <p class="panel-subtitle">Kelola urutan course melalui halaman edit course.</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.tugas.create') }}" class="btn btn-primary js-loading-link">
                            <i class="fas fa-plus me-2"></i>Tambah Course
                        </a>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($paths as $path)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon green">
                                    <i class="fas fa-route"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">{{ $path->judul }}</div>
                                    <div class="card-subtitle">{{ $path->institusi->nama ?? '-' }}</div>
                                </div>
                                <span class="pill {{ $path->status ? 'pill-success' : 'pill-muted' }}">
                                    {{ $path->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Tipe</span>
                                    <span class="detail-value text-capitalize">{{ $path->tipe }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Jumlah Soal</span>
                                    <span class="detail-value">{{ $path->sesi->sum('jumlah_soal') }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.tugas.edit', $path->id) }}"
                                    class="btn btn-sm btn-outline-primary js-loading-link">Edit</a>
                                <form method="POST" action="{{ route('admin.tugas.destroy', $path->id) }}"
                                    onsubmit="return confirm('Hapus course ini?')" class="js-loading-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-route"></i></div>
                            <div class="empty-title">Belum ada learning path</div>
                            <div class="empty-subtitle">Course aktif akan otomatis menjadi learning path.</div>
                        </div>
                    @endforelse
                </div>
                @if ($paths->hasPages())
                    <div class="mt-3">
                        {{ $paths->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Filter Course</h5>
                        <p class="panel-subtitle">Atur daftar course sesuai kebutuhan admin.</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.learning-content.index') }}" class="filter-form js-loading-form">
                    <input type="hidden" name="tab" value="courses">
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="form-label">Cari Course</label>
                            <input type="text" name="course_search" class="form-control"
                                value="{{ request('course_search') }}" placeholder="Judul course">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Tipe</label>
                            <select name="course_tipe" class="form-select">
                                <option value="">Semua</option>
                                <option value="quiz" {{ request('course_tipe') === 'quiz' ? 'selected' : '' }}>Quiz</option>
                                <option value="ujian" {{ request('course_tipe') === 'ujian' ? 'selected' : '' }}>Ujian</option>
                                <option value="latihan" {{ request('course_tipe') === 'latihan' ? 'selected' : '' }}>Latihan
                                </option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label">Institusi</label>
                            <select name="course_institusi_id" class="form-select">
                                <option value="">Semua</option>
                                @foreach ($institusiList as $institusi)
                                    <option value="{{ $institusi->id }}"
                                        {{ request('course_institusi_id') == $institusi->id ? 'selected' : '' }}>
                                        {{ $institusi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label class="form-label">Status</label>
                            <select name="course_status" class="form-select">
                                <option value="">Semua</option>
                                <option value="1" {{ request('course_status') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ request('course_status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-filter me-2"></i>Terapkan</button>
                    </div>
                </form>
            </div>

            <div class="content-panel mb-4">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Tambah Course Baru</h5>
                        <p class="panel-subtitle">Isi informasi course agar siap digunakan siswa.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.learning-content.courses.store') }}" enctype="multipart/form-data" class="js-loading-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="form-label">Judul</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Tipe</label>
                            <select name="tipe" class="form-select" required>
                                <option value="quiz" {{ old('tipe') === 'quiz' ? 'selected' : '' }}>Quiz</option>
                                <option value="ujian" {{ old('tipe') === 'ujian' ? 'selected' : '' }}>Ujian</option>
                                <option value="latihan" {{ old('tipe') === 'latihan' ? 'selected' : '' }}>Latihan</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">Institusi</label>
                            <select name="institusi_id" class="form-select">
                                <option value="">Tidak ada</option>
                                @foreach ($institusiList as $institusi)
                                    <option value="{{ $institusi->id }}"
                                        {{ old('institusi_id') == $institusi->id ? 'selected' : '' }}>
                                        {{ $institusi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Waktu Mulai</label>
                            <input type="datetime-local" name="waktu_mulai" class="form-control"
                                value="{{ old('waktu_mulai') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Waktu Selesai</label>
                            <input type="datetime-local" name="waktu_selesai" class="form-control"
                                value="{{ old('waktu_selesai') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Durasi (menit)</label>
                            <input type="number" name="durasi" class="form-control" value="{{ old('durasi') }}" min="1">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Cover</label>
                            <input type="file" name="cover_image" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Course</button>
                    </div>
                </form>
            </div>

            <div class="content-panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Daftar Course</h5>
                        <p class="panel-subtitle">Menampilkan {{ $courses->total() }} course.</p>
                    </div>
                </div>
                <div class="card-grid">
                    @forelse ($courses as $course)
                        <div class="info-card">
                            <div class="card-top">
                                <div class="card-icon blue">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <div class="card-meta">
                                    <div class="card-title">{{ $course->judul }}</div>
                                    <div class="card-subtitle">{{ $course->institusi->nama ?? '-' }}</div>
                                </div>
                                <span class="pill {{ $course->status ? 'pill-success' : 'pill-muted' }}">
                                    {{ $course->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="card-details">
                                <div class="detail-item">
                                    <span class="detail-label">Tipe</span>
                                    <span class="detail-value text-capitalize">{{ $course->tipe }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Durasi</span>
                                    <span class="detail-value">{{ $course->durasi ?? '-' }} menit</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Jumlah Soal</span>
                                    <span class="detail-value">{{ $course->sesi->sum('jumlah_soal') }}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="{{ route('admin.tugas.edit', $course->id) }}"
                                    class="btn btn-sm btn-outline-primary js-loading-link">Edit</a>
                                <form method="POST" action="{{ route('admin.tugas.destroy', $course->id) }}"
                                    onsubmit="return confirm('Hapus course ini?')" class="js-loading-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty-card">
                            <div class="empty-icon"><i class="fas fa-book-open"></i></div>
                            <div class="empty-title">Belum ada course</div>
                            <div class="empty-subtitle">Tambahkan course agar siswa dapat belajar.</div>
                        </div>
                    @endforelse
                </div>
                @if ($courses->hasPages())
                    <div class="mt-3">
                        {{ $courses->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .content-area {
            padding: 32px;
        }

        .section-tabs {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .tab-pill {
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .tab-pill.active,
        .tab-pill:hover {
            background: #5b21b6;
            color: white;
            border-color: #5b21b6;
        }

        .content-panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .panel-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .panel-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin: 4px 0 0;
        }

        .filter-form .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .info-card,
        .empty-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.12);
            border-color: #c7d2fe;
        }

        .card-top {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #111827;
        }

        .card-icon.purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .card-icon.blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .card-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        .card-icon.orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .card-meta {
            flex: 1;
            min-width: 0;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .card-subtitle {
            font-size: 13px;
            color: #6b7280;
        }

        .pill,
        .pill-score {
            font-size: 12px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 999px;
            align-self: flex-start;
            background: #f3f4f6;
            color: #111827;
        }

        .pill-success {
            background: #dcfce7;
            color: #15803d;
        }

        .pill-muted {
            background: #e5e7eb;
            color: #6b7280;
        }

        .pill-score {
            background: #eef2ff;
            color: #4338ca;
        }

        .card-details {
            display: grid;
            gap: 8px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .detail-label {
            color: #6b7280;
        }

        .detail-value {
            color: #111827;
            font-weight: 600;
            text-align: right;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty-card {
            align-items: center;
            text-align: center;
            border-style: dashed;
            border-color: #d1d5db;
            background: #f9fafb;
        }

        .empty-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #4338ca;
        }

        .empty-title {
            font-weight: 700;
            color: #111827;
        }

        .empty-subtitle {
            font-size: 13px;
            color: #6b7280;
        }

        .page-loader {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.32);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .page-loader.active {
            display: flex;
        }

        .loader-card {
            background: #ffffff;
            padding: 20px 28px;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            color: #111827;
        }

        .loader-spinner {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 3px solid #e5e7eb;
            border-top-color: #5b21b6;
            animation: spin 0.9s linear infinite;
        }

        .loader-text {
            font-size: 14px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 1200px) {
            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        const pageLoader = document.getElementById('pageLoader');
        document.querySelectorAll('.js-loading-form').forEach(form => {
            form.addEventListener('submit', () => {
                if (pageLoader) {
                    pageLoader.classList.add('active');
                }
            });
        });
        document.querySelectorAll('.js-loading-link').forEach(link => {
            link.addEventListener('click', () => {
                if (pageLoader) {
                    pageLoader.classList.add('active');
                }
            });
        });
    </script>
@endpush
