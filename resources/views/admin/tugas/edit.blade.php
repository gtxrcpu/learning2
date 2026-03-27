@extends('layouts.admin')

@section('title', 'Edit Tryout - ' . $tugas->judul)

@section('content')
    <div class="content-area">
        <!-- Sticky Action Header -->
        <div class="sticky-action-bar z-3 mb-4"
            style="position: sticky !important; top: 57px !important; margin-left: -32px; margin-right: -32px; padding: 12px 32px; z-index: 1030; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('admin.tugas.index') }}"
                        class="d-flex align-items-center justify-content-center bg-white text-dark text-decoration-none"
                        title="Kembali"
                        style="width: 40px; height: 40px; border-radius: 50%; border: 1px solid #e5e7eb; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.02)">
                        <i class="fas fa-arrow-left" style="font-size: 14px;"></i>
                    </a>
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-1 fs-12 text-muted" style="font-size: 12px; font-weight: 500;">
                                <li class="breadcrumb-item"><a href="{{ route('admin.tugas.index') }}"
                                        class="text-decoration-none text-muted">Tryouts</a></li>
                                <li class="breadcrumb-item active text-dark" aria-current="page">Edit</li>
                            </ol>
                        </nav>
                        <h2 class="page-title mb-0 fw-bold text-dark" style="font-size: 18px; letter-spacing: -0.3px;">
                            {{ Str::limit($tugas->judul, 60) }}
                        </h2>
                    </div>
                </div>
                <!-- Global Form Actions -->
                <div class="form-actions-sticky d-flex gap-2 align-items-center">
                    <div class="me-3 ps-2 d-none d-md-flex align-items-center text-muted" style="font-size: 13px;">
                        <span class="d-inline-block rounded-circle bg-primary me-2" style="width: 6px; height: 6px;"></span>
                        Unsaved changes
                    </div>
                    <a href="{{ route('admin.tugas.index') }}" class="btn fw-medium bg-white"
                        style="padding: 8px 20px; font-size: 14px; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                        Batal
                    </a>
                    <button type="submit" form="tryoutForm"
                        class="btn text-white fw-medium border-0 m-0 d-flex align-items-center gap-2" id="headerSubmitBtn"
                        style="padding: 8px 24px; font-size: 14px; border-radius: 8px; background: #6366f1; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2); transition: all 0.2s;">
                        <i class="fas fa-save text-white-50" style="font-size: 13px;"></i>
                        <span id="headerSubmitText">Update</span>
                        <div class="btn-loader mb-0" id="headerBtnLoader"
                            style="display: none; position: static; margin-left: 4px;"><i
                                class="fas fa-spinner fa-spin"></i></div>
                    </button>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <h6 class="alert-heading mb-2"><i class="fas fa-exclamation-circle me-2"></i>Ada kesalahan!</h6>
                <ul class="mb-0 ps-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.tugas.update', $tugas->id) }}" method="POST" enctype="multipart/form-data"
            id="tryoutForm">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Main Form -->
                <div class="col-lg-8">
                    <!-- Basic Information Section -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-info-circle"></i>
                            <h5>Informasi Dasar</h5>
                        </div>
                        <div class="section-body">
                            <!-- Title -->
                            <div class="form-group mb-4">
                                <label class="form-label required">Judul Tryout</label>
                                <input type="text" name="judul" class="form-input @error('judul') is-invalid @enderror"
                                    value="{{ old('judul', $tugas->judul) }}"
                                    placeholder="Contoh: Tryout UTBK 2024 - Saintek" maxlength="100" required
                                    id="judulInput">
                                <div class="form-hint">
                                    <span id="charCount">0</span>/100 karakter
                                </div>
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="form-group mb-4">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" rows="4"
                                    class="form-input @error('deskripsi') is-invalid @enderror"
                                    placeholder="Berikan deskripsi singkat tentang tryout ini...">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                                <div class="form-hint">
                                    <i class="fas fa-lightbulb"></i> Jelaskan materi yang akan diujikan
                                </div>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Type -->
                            <div class="form-group">
                                <label class="form-label required">Tipe Tryout</label>
                                <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                                    <option value="latihan" {{ old('tipe', $tugas->tipe) == 'latihan' ? 'selected' : '' }}>
                                        Latihan - Soal praktek</option>
                                </select>
                                @error('tipe')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Timing Section -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-clock"></i>
                            <h5>Pengaturan Waktu</h5>
                        </div>
                        <div class="section-body">
                            <div class="row">
                                <!-- Duration -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label">Durasi Pengerjaan</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-hourglass-half"></i>
                                        <input type="number" name="durasi"
                                            class="form-input ps-5 @error('durasi') is-invalid @enderror"
                                            value="{{ old('durasi', $tugas->durasi) }}" min="1" placeholder="60">
                                        <span class="input-suffix">Menit</span>
                                    </div>
                                    <div class="form-hint">
                                        <i class="fas fa-info-circle"></i> Kosongkan jika tanpa batas waktu
                                    </div>
                                    @error('durasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Start Time -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Waktu Mulai</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                        <input type="datetime-local" name="waktu_mulai"
                                            class="form-input ps-5 @error('waktu_mulai') is-invalid @enderror"
                                            value="{{ old('waktu_mulai', $tugas->waktu_mulai?->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    @error('waktu_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- End Time -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Waktu Selesai</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-calendar-check"></i>
                                        <input type="datetime-local" name="waktu_selesai"
                                            class="form-input ps-5 @error('waktu_selesai') is-invalid @enderror"
                                            value="{{ old('waktu_selesai', $tugas->waktu_selesai?->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    @error('waktu_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Waktu mulai dan selesai opsional. Kosongkan untuk tryout yang selalu tersedia.
                            </div>
                        </div>
                    </div>

                    <!-- Cover Image Section -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-image"></i>
                            <h5>Cover Image</h5>
                        </div>
                        <div class="section-body">
                            <div class="upload-area" id="uploadArea">
                                @if($tugas->cover_image)
                                    <div class="upload-preview" id="currentPreview">
                                        <img src="{{ $tugas->cover_url }}" alt="Current Cover" id="currentCover" loading="lazy"
                                            decoding="async">
                                        <div class="preview-overlay">
                                            <button type="button" class="btn-remove" onclick="removeCoverImage(event)">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                @endif
                                <div class="upload-content {{ $tugas->cover_image ? 'd-none' : '' }}" id="uploadContent">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <p class="upload-text">Klik untuk upload atau drag & drop</p>
                                    <p class="upload-hint">JPG, PNG (Max 2MB)</p>
                                </div>
                                <div class="upload-preview" id="newPreview" style="display: none;">
                                    <img id="previewImage" src="" alt="Preview">
                                    <div class="preview-overlay">
                                        <button type="button" class="btn-remove" onclick="removeNewCover()">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <input type="file" id="coverInput" name="cover_image" accept="image/jpeg,image/jpg,image/png"
                                class="d-none @error('cover_image') is-invalid @enderror">
                            @error('cover_image')
                                <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Soal Management Section -->
                    <div class="form-section">
                        @php
                            $totalSoal = $tugas->sesi->sum('jumlah_soal');
                            $semuaSoal = $tugas->sesi->flatMap->soal;
                            $countPG = $semuaSoal->where('tipe', 'pilihan_ganda')->count();
                            $countEssay = $semuaSoal->where('tipe', 'essay')->count();
                            $totalPoin = $semuaSoal->sum('poin');
                        @endphp
                        <div class="section-header flex-wrap align-items-center gap-3">
                            <div class="d-flex align-items-center gap-3 w-100 mb-2">
                                <i class="fas fa-list-check" style="font-size: 20px;"></i>
                                <h5 class="mb-0">Daftar Soal</h5>
                                <div class="badge-count-group d-none d-md-flex align-items-center gap-2 ms-2">
                                    <span class="badge bg-light text-dark shadow-sm border"><i
                                            class="fas fa-file-alt text-muted me-1"></i> {{ $totalSoal }} Soal</span>
                                    <span class="badge bg-light text-dark shadow-sm border"><i
                                            class="fas fa-check-circle text-success me-1"></i> {{ $countPG }} PG</span>
                                    <span class="badge bg-light text-dark shadow-sm border"><i
                                            class="fas fa-paragraph text-warning me-1"></i> {{ $countEssay }} Essay</span>
                                    <span class="badge bg-light text-dark shadow-sm border"><i
                                            class="fas fa-star text-warning me-1"></i> {{ $totalPoin }} Poin</span>
                                </div>
                                <div class="ms-auto d-flex gap-2">
                                    <button type="button" class="btn-add-soal bg-white text-dark border shadow-sm"
                                        style="color: #333 !important;" id="btnCollapseAll">
                                        <i class="fas fa-expand-arrows-alt me-1 text-primary"></i> Expand All
                                    </button>
                                    @if($tugas->sesi->first())
                                        <a href="{{ route('admin.soal.create', ['sesi_id' => $tugas->sesi->first()->id]) }}"
                                            class="btn-add-soal shadow-sm px-3" style="font-size: 14px; align-items: center;">
                                            <i class="fas fa-plus bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                style="width: 20px; height: 20px; font-size: 12px; margin-right: 4px;"></i>
                                            Tambah
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Filter & Search Controls -->
                            <div
                                class="w-100 d-flex flex-wrap gap-2 align-items-center align-items-stretch soal-controls p-3 bg-light rounded-3 border">
                                <div class="input-with-icon flex-grow-1" style="min-width: 250px;">
                                    <i class="fas fa-search"></i>
                                    <input type="text" id="soalSearchInput" class="form-input ps-5 bg-white"
                                        placeholder="Cari by konten soal...">
                                </div>
                                <div style="min-width: 150px; position: relative;">
                                    <select id="soalTypeFilter" class="form-select bg-white pe-5"
                                        style="cursor: pointer; appearance: none; -webkit-appearance: none; font-weight: 500;">
                                        <option value="all">Semua Tipe</option>
                                        <option value="pilihan_ganda">Pilihan Ganda</option>
                                        <option value="essay">Essay</option>
                                    </select>
                                    <i class="fas fa-chevron-down position-absolute text-muted"
                                        style="right: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 12px; opacity: 0.8;"></i>
                                </div>
                            </div>

                            <!-- Quick Number Navigation -->
                            @if($totalSoal > 0)
                                <div class="w-100 mt-3 pt-3 border-top quick-nav-container">
                                    <div style="font-size: 11px; letter-spacing: 0.5px;"
                                        class="mb-2 text-muted fw-bold text-uppercase">Navigasi Cepat (Klik untuk melihat soal)
                                    </div>
                                    <div class="quick-nav-grid" id="quickNavGrid">
                                        @foreach($semuaSoal->sortBy('urutan') as $soal)
                                            <button type="button" class="quick-nav-btn js-soal-nav" data-target-id="{{ $soal->id }}"
                                                data-tipe="{{ $soal->tipe }}" title="Ke Soal #{{ $soal->urutan }}">
                                                {{ $soal->urutan }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="section-body p-0">
                            <!-- Scrollable Panel -->
                            <div class="soal-scroll-panel" id="soalScrollPanel"
                                style="max-height: 600px; overflow-y: auto; padding: 24px; scroll-behavior: smooth;">
                                @foreach($tugas->sesi as $sesi)
                                    @if($sesi->soal->count() > 0)
                                        <div class="sesi-group mb-4">
                                            <h6 class="sesi-title sticky-top bg-white py-2 z-1 ps-2"
                                                style="top: -24px; border-bottom: 2px solid #e5e7eb;box-shadow: 0 4px 6px -6px #222;">
                                                {{ $sesi->nama }}
                                            </h6>
                                            <div class="soal-list" id="soalListContainer">
                                                @foreach($sesi->soal->sortBy('urutan') as $index => $soal)
                                                    <div class="soal-item card-collapsible bg-white border rounded shadow-sm mb-3 js-soal-item"
                                                        id="soal-item-{{ $soal->id }}" data-soal-id="{{ $soal->id }}"
                                                        data-tipe="{{ $soal->tipe }}"
                                                        data-text="{{ strtolower(strip_tags($soal->konten)) }}"
                                                        data-urutan="{{ $soal->urutan }}" style="padding: 0;">
                                                        <!-- Header (Always Visible) -->
                                                        <div class="soal-header cursor-pointer d-flex align-items-center py-3 px-3 m-0 justify-content-between text-dark rounded"
                                                            onclick="toggleSoal({{ $soal->id }})"
                                                            style="cursor: pointer; transition: background 0.2s;">
                                                            <div class="d-flex align-items-center gap-3"
                                                                style="min-width: max-content;">
                                                                <div class="soal-number shadow-sm bg-primary text-white d-flex align-items-center justify-content-center fw-bold rounded m-0"
                                                                    style="width: 35px; height: 35px;">{{ $soal->urutan }}</div>
                                                                <span class="soal-type badge"
                                                                    style="background-color: {{ $soal->tipe == 'pilihan_ganda' ? '#eef2ff' : '#fffbeb' }}; color: {{ $soal->tipe == 'pilihan_ganda' ? '#4f46e5' : '#d97706' }}; border: 1px solid {{ $soal->tipe == 'pilihan_ganda' ? '#c7d2fe' : '#fde68a' }}; font-weight: 600; padding: 6px 12px; letter-spacing: 0.2px;">{{ ucfirst(str_replace('_', ' ', $soal->tipe)) }}
                                                                    <i class="fas fa-chevron-down ms-1"
                                                                        style="font-size: 10px; opacity: 0.6;"></i></span>
                                                                <span class="soal-points text-muted" style="font-size: 13px;"><i
                                                                        class="fas fa-star text-warning"></i> {{ $soal->poin }}
                                                                    pt</span>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-3 overflow-hidden ms-3">
                                                                <!-- Snippet of content directly in header -->
                                                                <span class="text-muted text-truncate js-soal-snippet d-none d-md-block"
                                                                    style="font-size: 13px; max-width: 400px; opacity: 0.8;">
                                                                    {{ Str::limit(strip_tags($soal->konten), 60) }}
                                                                </span>

                                                                <div class="soal-actions ms-auto d-flex gap-1"
                                                                    onclick="event.stopPropagation();">
                                                                    <a href="{{ route('admin.soal.edit', $soal->id) }}"
                                                                        class="btn btn-sm btn-light border shadow-sm rounded-circle m-0 d-flex align-items-center justify-content-center"
                                                                        style="width: 32px; height: 32px;" title="Edit">
                                                                        <i class="fas fa-edit text-primary"></i>
                                                                    </a>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-light border shadow-sm rounded-circle m-0 d-flex align-items-center justify-content-center"
                                                                        style="width: 32px; height: 32px;" title="Hapus"
                                                                        data-url="{{ route('admin.soal.destroy', $soal->id) }}"
                                                                        onclick="deleteSoal(this.dataset.url)">
                                                                        <i class="fas fa-trash text-danger"></i>
                                                                    </button>
                                                                </div>
                                                                <i class="fas fa-chevron-down text-muted toggle-icon ms-2 fs-5"
                                                                    id="icon-{{ $soal->id }}" style="transition: transform 0.3s;"></i>
                                                            </div>
                                                        </div>

                                                        <!-- Body (Collapsible) -->
                                                        <div class="soal-body d-none" id="body-{{ $soal->id }}">
                                                            <div class="p-4 border-top bg-light rounded-bottom">
                                                                <!-- Content -->
                                                                <div class="soal-content p-3 bg-white border rounded shadow-sm mb-3 m-0"
                                                                    style="font-size: 15px; line-height: 1.6; max-width: 100%; overflow-x: auto;">
                                                                    {!! $soal->konten !!}
                                                                </div>

                                                                <!-- Image if any -->
                                                                @if($soal->image_path)
                                                                    <div class="mb-3 text-center">
                                                                        <img src="{{ Storage::url($soal->image_path) }}"
                                                                            class="img-fluid rounded border shadow-sm"
                                                                            style="max-height: 300px;" alt="Question Image">
                                                                    </div>
                                                                @endif

                                                                <!-- Answers Outline -->
                                                                @if($soal->tipe == 'pilihan_ganda')
                                                                    <div class="jawaban-grid mt-3 d-flex flex-column gap-2">
                                                                        @foreach($soal->jawaban as $jawaban)
                                                                            <div class="px-3 py-2 border rounded {{ $jawaban->is_correct ? 'bg-success text-white border-success shadow-sm fw-bold' : 'bg-white text-dark' }}"
                                                                                style="font-size: 14px;">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="me-3 fs-5">
                                                                                        @if($jawaban->is_correct)
                                                                                            <i class="fas fa-check-circle"></i>
                                                                                        @else
                                                                                            <i class="far fa-circle text-muted"></i>
                                                                                        @endif
                                                                                    </div>
                                                                                    <div>{!! $jawaban->konten !!}</div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="empty-soal p-5 text-center bg-light rounded border border-dashed mb-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted fw-semibold">Belum ada soal pada sesi "{{ $sesi->nama }}"</p>
                                        </div>
                                    @endif
                                @endforeach

                                <div id="noResultMessage"
                                    class="text-center py-5 d-none bg-light rounded border border-dashed mb-4">
                                    <i class="fas fa-search fa-3x text-muted mb-3 opacity-50"></i>
                                    <h5>Soal tidak ditemukan</h5>
                                    <p class="text-muted">Coba ubah kata kunci atau filter pencarian.</p>
                                </div>

                                <!-- Pagination controls for JS -->
                                <div id="paginationControls"
                                    class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top d-none">
                                    <div class="text-muted" style="font-size: 13px;" id="pageInfo">Menampilkan soal</div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-light bg-white border shadow-sm btn-sm px-3"
                                            id="btnPrevPage" disabled><i class="fas fa-chevron-left me-1"></i> Prev</button>
                                        <button type="button" class="btn btn-light bg-white border shadow-sm btn-sm px-3"
                                            id="btnNextPage">Next <i class="fas fa-chevron-right ms-1"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Statistics Card -->
                    <div class="sidebar-card sticky-top mb-4" style="z-index: 1010;">
                        <div class="card-icon bg-purple">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h5 class="card-title">Statistik Tryout</h5>
                        <div class="stats-grid">
                            <div class="stat-box">
                                <div class="stat-value">{{ $tugas->sesi->sum('jumlah_soal') }}</div>
                                <div class="stat-label">Total Soal</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-value">{{ $tugas->sesi->flatMap->soal->sum('poin') }}</div>
                                <div class="stat-label">Total Poin</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-value">{{ ucfirst($tugas->tipe) }}</div>
                                <div class="stat-label">Tipe</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-value">{{ $tugas->durasi ?? '-' }}</div>
                                <div class="stat-label">Durasi (min)</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="sidebar-card">
                        <h6 class="mb-3">Quick Actions</h6>
                        <div class="quick-actions">
                            @if($tugas->sesi->first())
                                <a href="{{ route('admin.soal.create', ['sesi_id' => $tugas->sesi->first()->id]) }}"
                                    class="quick-action-btn">
                                    <i class="fas fa-plus-circle"></i>
                                    <span>Tambah Soal Baru</span>
                                </a>
                            @endif
                            <a href="{{ route('admin.tugas.index') }}" class="quick-action-btn">
                                <i class="fas fa-list"></i>
                                <span>Lihat Semua Tryout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('styles')
        <style>
            /* Content Area */
            .content-area {
                padding: 32px;
            }

            /* Breadcrumb */
            .breadcrumb {
                background: transparent;
                padding: 0;
                margin: 0;
                font-size: 14px;
            }

            .breadcrumb-item+.breadcrumb-item::before {
                content: "›";
                color: #9ca3af;
            }

            .breadcrumb-item a {
                color: #6b7280;
                text-decoration: none;
                transition: color 0.2s;
            }

            .breadcrumb-item a:hover {
                color: #5b21b6;
            }

            .breadcrumb-item.active {
                color: #111827;
                font-weight: 500;
            }

            /* Page Header */
            .page-header {
                margin-bottom: 32px;
            }

            .page-title {
                font-size: 28px;
                font-weight: 700;
                color: #111827;
                margin: 0;
            }

            .page-subtitle {
                font-size: 15px;
                color: #6b7280;
                margin: 0;
            }

            .btn-back {
                display: inline-flex;
                align-items: center;
                padding: 10px 20px;
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                color: #374151;
                text-decoration: none;
                font-size: 14px;
                font-weight: 500;
                transition: all 0.2s;
            }

            .btn-back:hover {
                background: #f9fafb;
                border-color: #d1d5db;
                color: #111827;
            }

            /* Alerts */
            .alert {
                border-radius: 12px;
                border: none;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            /* Form Sections */
            .form-section {
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                overflow: hidden;
            }

            .section-header {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 20px 24px;
                background: #f9fafb;
                border-bottom: 1px solid #e5e7eb;
            }

            .section-header i {
                color: #5b21b6;
                font-size: 18px;
            }

            .section-header h5 {
                margin: 0;
                font-size: 16px;
                font-weight: 600;
                color: #111827;
            }

            .section-body {
                padding: 24px;
            }

            /* Badge Count */
            .badge-count {
                display: inline-flex;
                align-items: center;
                padding: 4px 12px;
                background: #ede9fe;
                color: #5b21b6;
                border-radius: 12px;
                font-size: 13px;
                font-weight: 600;
            }

            /* Add Soal Button */
            .btn-add-soal {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 16px;
                background: #5b21b6;
                color: white;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.2s;
            }

            .btn-add-soal:hover {
                background: #4c1d95;
                color: white;
            }

            /* Form Groups (reuse from create) */
            .form-group {
                margin-bottom: 0;
            }

            .form-label {
                display: block;
                font-size: 14px;
                font-weight: 600;
                color: #374151;
                margin-bottom: 8px;
            }

            .form-label.required::after {
                content: "*";
                color: #dc2626;
                margin-left: 4px;
            }

            .form-input,
            .form-select {
                width: 100%;
                padding: 12px 16px;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                font-size: 14px;
                color: #111827;
                transition: all 0.2s;
                background: white;
            }

            .form-input:focus,
            .form-select:focus {
                outline: none;
                border-color: #5b21b6;
                box-shadow: 0 0 0 3px rgba(91, 33, 182, 0.1);
            }

            .form-input::placeholder {
                color: #9ca3af;
            }

            .form-input.is-invalid,
            .form-select.is-invalid {
                border-color: #dc2626;
            }

            .invalid-feedback {
                display: block;
                color: #dc2626;
                font-size: 13px;
                margin-top: 6px;
            }

            .form-hint {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: #6b7280;
                margin-top: 6px;
            }

            .form-hint i {
                font-size: 12px;
            }

            /* Input with Icon */
            .input-with-icon {
                position: relative;
            }

            .input-with-icon i {
                position: absolute;
                left: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #9ca3af;
                font-size: 14px;
            }

            .input-with-icon .form-input.ps-5 {
                padding-left: 44px;
            }

            .input-suffix {
                position: absolute;
                right: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #6b7280;
                font-size: 14px;
                font-weight: 500;
            }

            /* Alert Info */
            .alert-info {
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                border-radius: 8px;
                padding: 12px 16px;
                color: #1e40af;
                font-size: 13px;
                display: flex;
                align-items: center;
            }

            /* Upload Area (reuse from create) */
            .upload-area {
                border: 2px dashed #d1d5db;
                border-radius: 12px;
                padding: 48px 24px;
                text-align: center;
                transition: all 0.3s;
                cursor: pointer;
                background: #f9fafb;
                position: relative;
                min-height: 200px;
            }

            .upload-area:hover {
                border-color: #5b21b6;
                background: #f5f3ff;
            }

            .upload-area.drag-over {
                border-color: #5b21b6;
                background: #ede9fe;
                transform: scale(1.02);
            }

            .upload-icon {
                font-size: 48px;
                color: #9ca3af;
                margin-bottom: 16px;
            }

            .upload-text {
                font-size: 15px;
                font-weight: 600;
                color: #374151;
                margin-bottom: 4px;
            }

            .upload-hint {
                font-size: 13px;
                color: #6b7280;
                margin: 0;
            }

            .upload-preview {
                position: relative;
                border-radius: 8px;
                overflow: hidden;
            }

            .upload-preview img {
                width: 100%;
                height: auto;
                max-height: 300px;
                object-fit: cover;
                border-radius: 8px;
            }

            .preview-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: opacity 0.2s;
            }

            .upload-preview:hover .preview-overlay {
                opacity: 1;
            }

            .btn-remove {
                padding: 10px 20px;
                background: #dc2626;
                color: white;
                border: none;
                border-radius: 6px;
                font-size: 14px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
            }

            .btn-remove:hover {
                background: #b91c1c;
            }

            /* Soal List Styles */
            .sesi-title {
                font-size: 15px;
                font-weight: 600;
                color: #111827;
                margin-bottom: 16px;
                padding-bottom: 8px;
                border-bottom: 2px solid #e5e7eb;
            }

            .soal-list {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            .soal-item {
                background: #f9fafb;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 16px;
                transition: all 0.2s;
            }

            .soal-item:hover {
                background: white;
                border-color: #d1d5db;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            .soal-header {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 12px;
            }

            .soal-number {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                background: #ede9fe;
                color: #5b21b6;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 700;
            }

            .soal-type {
                display: inline-flex;
                align-items: center;
                padding: 4px 12px;
                background: #e5e7eb;
                color: #374151;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
            }

            .soal-actions {
                display: flex;
                gap: 6px;
            }

            .btn-action {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border: none;
                border-radius: 6px;
                background: transparent;
                color: #6b7280;
                cursor: pointer;
                transition: all 0.2s;
            }

            .btn-edit:hover {
                background: #dbeafe;
                color: #2563eb;
            }

            .btn-delete:hover {
                background: #fee2e2;
                color: #dc2626;
            }

            .soal-content {
                font-size: 14px;
                color: #374151;
                line-height: 1.6;
                margin-bottom: 12px;
            }

            .soal-meta {
                display: flex;
                align-items: center;
                gap: 16px;
                font-size: 13px;
                color: #6b7280;
            }

            .soal-meta i {
                color: #f59e0b;
            }

            .empty-soal {
                text-align: center;
                padding: 48px 24px;
                color: #9ca3af;
            }

            .empty-soal i {
                font-size: 48px;
                margin-bottom: 16px;
            }

            .empty-soal p {
                margin: 0;
                font-size: 14px;
            }

            /* Sidebar Card */
            .sidebar-card {
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 24px;
                top: 140px !important;
                /* 57px layout header + 66px sticky action bar + margin */
                max-height: calc(100vh - 160px);
                overflow-y: auto;
            }

            .card-icon {
                width: 48px;
                height: 48px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                margin-bottom: 16px;
            }

            .card-icon.bg-purple {
                background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
                color: #5b21b6;
            }

            .card-title {
                font-size: 16px;
                font-weight: 700;
                color: #111827;
                margin-bottom: 20px;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .stat-box {
                text-align: center;
                padding: 16px;
                background: #f9fafb;
                border-radius: 8px;
            }

            .stat-value {
                font-size: 24px;
                font-weight: 700;
                color: #111827;
                margin-bottom: 4px;
            }

            .stat-label {
                font-size: 12px;
                color: #6b7280;
            }

            .quick-actions {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .quick-action-btn {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                background: #f9fafb;
                border-radius: 8px;
                color: #374151;
                text-decoration: none;
                font-size: 14px;
                transition: all 0.2s;
            }

            .quick-action-btn:hover {
                background: #ede9fe;
                color: #5b21b6;
            }

            .quick-action-btn i {
                color: #9ca3af;
            }

            .quick-action-btn:hover i {
                color: #5b21b6;
            }

            /* Form Actions */
            .form-actions {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-top: 32px;
                padding-top: 32px;
                border-top: 1px solid #e5e7eb;
            }

            .btn-submit {
                position: relative;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 32px;
                background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%);
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
                box-shadow: 0 2px 8px rgba(91, 33, 182, 0.3);
            }

            .btn-submit:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(91, 33, 182, 0.4);
            }

            .btn-submit:disabled {
                opacity: 0.6;
                cursor: not-allowed;
                transform: none;
            }

            .btn-loader {
                position: absolute;
                right: 16px;
            }

            .btn-cancel {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 24px;
                background: white;
                color: #6b7280;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                font-size: 15px;
                font-weight: 500;
                text-decoration: none;
                transition: all 0.2s;
            }

            .btn-cancel:hover {
                background: #f9fafb;
                border-color: #9ca3af;
                color: #374151;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .content-area {
                    padding: 20px;
                }

                .page-header {
                    flex-direction: column;
                    align-items: flex-start !important;
                    gap: 16px;
                }

                .page-title {
                    font-size: 24px;
                }

                .sidebar-card {
                    position: static !important;
                    top: 0 !important;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                }

                .form-actions {
                    flex-direction: column;
                }

                .btn-submit,
                .btn-cancel {
                    width: 100%;
                    justify-content: center;
                }
            }

            /* Custom Soal Layout CSS */
            .quick-nav-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
            }

            .quick-nav-btn {
                width: 32px;
                height: 32px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 1px solid #d1d5db;
                background: white;
                color: #374151;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
            }

            .quick-nav-btn:hover {
                background: #f3f4f6;
                border-color: #9ca3af;
                transform: translateY(-1px);
            }

            .quick-nav-btn.active-soal {
                background: #5b21b6;
                color: white;
                border-color: #5b21b6;
                transform: scale(1.1);
            }

            .soal-scroll-panel::-webkit-scrollbar {
                width: 8px;
            }

            .soal-scroll-panel::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }

            .soal-scroll-panel::-webkit-scrollbar-thumb {
                background: #c1c1c1;
                border-radius: 10px;
            }

            .soal-scroll-panel::-webkit-scrollbar-thumb:hover {
                background: #a8a8a8;
            }

            .soal-header:hover {
                background-color: #f9fafb !important;
            }

            .card-collapsible {
                transition: border-color 0.2s, box-shadow 0.2s;
            }

            .card-collapsible.expanded {
                border-color: #5b21b6 !important;
                box-shadow: 0 4px 12px rgba(91, 33, 182, 0.15) !important;
            }

            .badge-count-group .badge {
                font-size: 12px;
                padding: 6px 10px;
                font-weight: 500;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
                            // Cha           racter c           ounter
                 const     judulInput = document.getElementById('judulInput');
                            const charCount = document.getElementById('charCount');

                            if (judulInput) {
                                judulInput.addEventListener('input', function () {
                                    charCount.textContent = this.value.length;
                                });
                                // Initialize
                                charCount.textContent = judulInput.value.length;
                            }

                            // File upload handling
                            const uploadArea = document.getElementById('uploadArea');
                            const coverInput = document.getElementById('coverInput');
                            const uploadContent = document.getElementById('uploadContent');
                            const newPreview = document.getElementById('newPreview');
                            const previewImage = document.getElementById('previewImage');
                            const currentPreview = document.getElementById('currentPreview');

                            // Click to upload
                            uploadArea.addEventListener('click', function (e) {
                                if (!e.target.closest('.btn-remove')) {
                                    coverInput.click();
                                }
                            });

                            // File input change
                            coverInput.addEventListener('change', function (e) {
                                handleFile(e.target.files[0]);
                            });

                            // Drag and drop
                            uploadArea.addEventListener('dragover', function (e) {
                                e.preventDefault();
                                uploadArea.classList.add('drag-over');
                            });

                            uploadArea.addEventListener('dragleave', function () {
                                uploadArea.classList.remove('drag-over');
                            });

                            uploadArea.addEventListener('drop', function (e) {
                                e.preventDefault();
                                uploadArea.classList.remove('drag-over');

                                const file = e.dataTransfer.files[0];
                                if (file && file.type.startsWith('image/')) {
                                    coverInput.files = e.dataTransfer.files;
                                    handleFile(file);
                                }
                            });

                            function handleFile(file) {
                                if (file) {
                                    const reader = new FileReader();
                                    reader.onload = function (e) {
                                        previewImage.src = e.target.result;
                                        uploadContent.style.display = 'none';
                                        if (currentPreview) currentPreview.style.display = 'none';
                                        newPreview.style.display = 'block';
                                    }
                                    reader.readAsDataURL(file);
                                }
                            }

                            function removeCoverImage(event) {
                                event.stopPropagation();
                                if (confirm('Hapus cover image?')) {
                                    fetch('{{ route("admin.tugas.delete-cover", $tugas->id) }}', {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json',
                                        }
                                    })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                if (currentPreview) currentPreview.style.display = 'none';
                                                uploadContent.style.display = 'block';
                                            } else {
                                                alert(data.message || 'Gagal menghapus cover');
                                            }
                                        })
                                        .catch(error => {
                                            alert('Terjadi kesalahan');
                                        });
                                }
                            }

                            function removeNewCover() {
                                event.stopPropagation();
                                coverInput.value = '';
                                newPreview.style.display = 'none';
                                if (currentPreview) {
                                    currentPreview.style.display = 'block';
                                } else {
                                    uploadContent.style.display = 'block';
                                }
                            }

                            // Delete soal function (to avoid nested forms)
                            function deleteSoal(url) {
                                if (confirm('Hapus soal ini?')) {
                                    fetch(url, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json',
                                        }
                                    })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success || data.message) {
                                                location.reload();
                                            } else {
                                                alert('Gagal menghapus soal');
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            // Fallback: reload page anyway as delete might have succeeded
                                            location.reload();
                                        });
                                }
                            }

                            // Form submission
                            const form = document.getElementById('tryoutForm');
                            const submitBtn = document.getElementById('submitBtn');

                            if (form && submitBtn) {
                                form.addEventListener('submit', function (e) {
                                    // Prevent double submission
                                    if (submitBtn.disabled) {
                                        e.preventDefault();
                                        return false;
                                    }

                                    // Show loading state
                                    submitBtn.disabled = true;
                                    const btnText = submitBtn.querySelector('span');
                                    const btnLoader = submitBtn.querySelector('.btn-loader');

                                    if (btnText) btnText.style.display = 'none';
                                    if (btnLoader) btnLoader.style.display = 'block';

                                    // Re-enable after 5 seconds as fallback (in case of validation errors)
                                    setTimeout(function () {
                                        if (submitBtn.disabled) {
                                            submitBtn.disabled = false;
                                            if (btnText) btnText.style.display = 'inline';
                                            if (btnLoader) btnLoader.style.display = 'none';
                                        }
                                    }, 5000);
                                });
                            }

                            // Sync Header Form Actions with Real Form
                            const formObj = document.getElementById('tryoutForm');
                            const headerBtn = document.getElementById('headerSubmitBtn');
                            if (formObj && headerBtn) {
                                headerBtn.addEventListener('click', function (e) {
                                    e.preventDefault();
                                    if (headerBtn.disabled) return false;

                                    headerBtn.disabled = true;
                                    document.getElementById('headerSubmitText').style.display = 'none';
                                    document.getElementById('headerBtnLoader').style.display = 'inline-block';

                                    formObj.submit();

                                    setTimeout(() => {
                                        headerBtn.disabled = false;
                                        document.getElementById('headerSubmitText').style.display = 'inline';
                                        document.getElementById('headerBtnLoader').style.display = 'none';
                                    }, 5000);
                                });
                            }

                            // --- REDESIGN JS LOGIC ---
                            function toggleSoal(id) {
                                const body = document.getElementById('body-' + id);
                                const icon = document.getElementById('icon-' + id);
                                const item = document.getElementById('soal-item-' + id);

                                if (body.classList.contains('d-none')) {
                                    body.classList.remove('d-none');
                                    if (icon) icon.style.transform = 'rotate(180deg)';
                                    if (item) item.classList.add('expanded');
                                } else {
                                    body.classList.add('d-none');
                                    if (icon) icon.style.transform = 'rotate(0deg)';
                                    if (item) item.classList.remove('expanded');
                                }
                            }

                            document.addEventListener('DOMContentLoaded', function () {
                                let allExpanded = false;
                                const toggleExpandedAllBtn = document.getElementById('btnCollapseAll');
                                if (toggleExpandedAllBtn) {
                                    toggleExpandedAllBtn.addEventListener('click', () => {
                                        allExpanded = !allExpanded;
                                        document.querySelectorAll('.soal-body').forEach(el => {
                                            if (allExpanded) el.classList.remove('d-none');
                                            else el.classList.add('d-none');
                                        });
                                        document.querySelectorAll('.toggle-icon').forEach(icon => {
                                            icon.style.transform = allExpanded ? 'rotate(180deg)' : 'rotate(0deg)';
                                        });
                                        document.querySelectorAll('.card-collapsible').forEach(item => {
                                            if (allExpanded) item.classList.add('expanded');
                                            else item.classList.remove('expanded');
                                        });
                                        toggleExpandedAllBtn.innerHTML = allExpanded ? '<i class="fas fa-compress-alt me-1 text-primary"></i> Collapse All' : '<i class="fas fa-expand-arrows-alt me-1 text-primary"></i> Expand All';
                                    });
                                }

                                // Quick Navigation Scroll
                                document.querySelectorAll('.js-soal-nav').forEach(btn => {
                                    btn.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        const targetId = this.getAttribute('data-target-id');
                                        const targetElement = document.getElementById('soal-item-' + targetId);

                                        if (!targetElement) return;

                                        // Find this item's index in filteredItems
                                        const itemIndex = filteredItems.findIndex(i => i.getAttribute('data-soal-id') === targetId);
                                        if (itemIndex === -1) return; // not visible due to filter

                                        // Calculate which page it's on
                                        const targetPage = Math.floor(itemIndex / itemsPerPage) + 1;

                                        // Switch to the correct page if needed
                                        if (targetPage !== currentPage) {
                                            currentPage = targetPage;
                                            renderPagination();
                                        }

                                        // Now expand if collapsed
                                        const body = document.getElementById('body-' + targetId);
                                        if (body && body.classList.contains('d-none')) {
                                            toggleSoal(targetId);
                                        }

                                        // Delay scroll slightly to allow DOM to update after pagination
                                        setTimeout(() => {
                                            const panel = document.getElementById('soalScrollPanel');
                                            const panelRect = panel.getBoundingClientRect();
                                            const targetRect = targetElement.getBoundingClientRect();
                                            const offset = targetRect.top - panelRect.top + panel.scrollTop - 16;

                                            panel.scrollTo({
                                                top: offset,
                                                behavior: 'smooth'
                                            });

                                            // Highlight destination item briefly
                                            targetElement.style.transition = 'all 0.4s';
                                            targetElement.style.boxShadow = '0 0 0 4px rgba(91, 33, 182, 0.3)';
                                            setTimeout(() => { targetElement.style.boxShadow = ''; }, 2000);
                                        }, 50);

                                        // Highlight the nav button briefly
                                        document.querySelectorAll('.js-soal-nav').forEach(b => b.classList.remove('active-soal'));
                                        this.classList.add('active-soal');
                                        setTimeout(() => { this.classList.remove('active-soal'); }, 2000);
                                    });
                                });

                                // Search & Filter Logic with Pagination
                                const searchInput = document.getElementById('soalSearchInput');
                                const typeFilter = document.getElementById('soalTypeFilter');

                                let currentPage = 1;
                                const itemsPerPage = 25;
                                let filteredItems = [];

                                function applyFilters() {
                                    const query = searchInput ? searchInput.value.toLowerCase() : '';
                                    const type = typeFilter ? typeFilter.value : 'all';

                                    const listItems = Array.from(document.querySelectorAll('.js-soal-item'));
                                    filteredItems = listItems.filter(item => {
                                        const txt = item.getAttribute('data-text') || '';
                                        const itemType = item.getAttribute('data-tipe');

                                        const matchSearch = txt.includes(query);
                                        const matchType = type === 'all' || itemType === type;

                                        return matchSearch && matchType;
                                    });

                                    // Hide everything first
                                    listItems.forEach(item => {
                                        item.style.display = 'none';
                                        item.classList.remove('visible-item-page');
                                    });

                                    if (filteredItems.length === 0) {
                                        document.getElementById('noResultMessage')?.classList.remove('d-none');
                                        document.getElementById('paginationControls')?.classList.add('d-none');
                                        // Hide quick nav items based on filter
                                        document.querySelectorAll('.js-soal-nav').forEach(nav => nav.style.display = 'none');
                                    } else {
                                        document.getElementById('noResultMessage')?.classList.add('d-none');
                                        document.getElementById('paginationControls')?.classList.remove('d-none');

                                        // Show/Hide quick nav items according to filter
                                        document.querySelectorAll('.js-soal-nav').forEach(nav => {
                                            const show = filteredItems.some(i => i.getAttribute('data-soal-id') === nav.getAttribute('data-target-id'));
                                            nav.style.display = show ? 'flex' : 'none';
                                        });

                                        currentPage = 1;
                                        renderPagination();
                                    }
                                }

                                function renderPagination() {
                                    const totalItems = filteredItems.length;
                                    const totalPages = Math.ceil(totalItems / itemsPerPage);

                                    // Hide all filtered
                                    filteredItems.forEach(item => item.style.display = 'none');

                                    // Show current page items
                                    const start = (currentPage - 1) * itemsPerPage;
                                    const end = Math.min(start + itemsPerPage, totalItems);

                                    for (let i = start; i < end; i++) {
                                        filteredItems[i].style.display = 'block';
                                    }

                                    // Update controls
                                    const pageInfo = document.getElementById('pageInfo');
                                    if (pageInfo) pageInfo.textContent = `Menampilkan ${start + 1}-${end} dari ${totalItems} soal`;

                                    const btnPrev = document.getElementById('btnPrevPage');
                                    const btnNext = document.getElementById('btnNextPage');

                                    if (btnPrev) btnPrev.disabled = currentPage === 1;
                                    if (btnNext) btnNext.disabled = currentPage === totalPages || totalPages === 0;

                                    // Auto hide pagination if 1 page or none
                                    if (totalPages <= 1) {
                                        document.getElementById('paginationControls').style.setProperty('display', 'none', 'important');
                                    } else {
                                        document.getElementById('paginationControls').style.setProperty('display', 'flex', 'important');
                                    }
                                }

                                if (searchInput) searchInput.addEventListener('input', applyFilters);
                                if (typeFilter) typeFilter.addEventListener('change', applyFilters);

                                document.getElementById('btnPrevPage')?.addEventListener('click', () => {
                                    if (currentPage > 1) {
                                        currentPage--;
                                        renderPagination();
                                        document.getElementById('soalScrollPanel').scrollTop = 0;
                                    }
                                });

                                document.getElementById('btnNextPage')?.addEventListener('click', () => {
                                    const totalPages = Math.ceil(filteredItems.length / itemsPerPage);
                                    if (currentPage < totalPages) {
                                        currentPage++;
                                        renderPagination();
                                        document.getElementById('soalScrollPanel').scrollTop = 0;
                                    }
                                });

                                // Init filters on load
                                if (document.querySelector('.js-soal-item')) {
                                    applyFilters();
                                }
                            });
                        </script>
    @endpush
@endsection