@extends('layouts.admin')

@section('title', 'Buat Tryout Baru')

@section('content')
    <div class="content-area">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.tugas.index') }}">Tryouts</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="page-title mb-1">Buat Tryout Baru</h2>
                    <p class="page-subtitle">Isi informasi tryout dan upload cover image untuk memulai</p>
                </div>
                <a href="{{ route('admin.tugas.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>

        <form action="{{ route('admin.tugas.store') }}" method="POST" enctype="multipart/form-data" id="tryoutForm">
            @csrf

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
                                    value="{{ old('judul') }}" placeholder="Contoh: Tryout UTBK 2024 - Saintek"
                                    maxlength="100" required id="judulInput">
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
                                    placeholder="Berikan deskripsi singkat tentang tryout ini...">{{ old('deskripsi') }}</textarea>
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
                                    <option value="latihan" {{ old('tipe', 'latihan') == 'latihan' ? 'selected' : '' }}>
                                        <i class="fas fa-dumbbell"></i> Latihan - Soal praktek
                                    </option>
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
                                            value="{{ old('durasi', 60) }}" min="1" placeholder="60">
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
                                            value="{{ old('waktu_mulai') }}">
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
                                            value="{{ old('waktu_selesai') }}">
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
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-image"></i>
                            <h5>Cover Image</h5>
                        </div>
                        <div class="section-body">
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-content" id="uploadContent">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <p class="upload-text">Klik untuk upload atau drag & drop</p>
                                    <p class="upload-hint">JPG, PNG (Max 2MB)</p>
                                </div>
                                <div class="upload-preview" id="uploadPreview" style="display: none;">
                                    <img id="previewImage" src="" alt="Preview" loading="lazy" decoding="async">
                                    <div class="preview-overlay">
                                        <button type="button" class="btn-remove" onclick="removeCover()">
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
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Tips Card -->
                    <div class="sidebar-card sticky-top">
                        <div class="card-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h5 class="card-title">Tips Membuat Tryout</h5>
                        <ul class="tips-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Gunakan judul yang <strong>jelas dan deskriptif</strong></span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Upload cover image yang <strong>menarik perhatian</strong></span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Atur durasi sesuai <strong>tingkat kesulitan</strong></span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Set waktu jika tryout <strong>bersifat terbatas</strong></span>
                            </li>
                        </ul>

                        <div class="quick-stats mt-4 pt-4 border-top">
                            <h6 class="mb-3">Quick Stats</h6>
                            <div class="stat-item">
                                <span class="stat-label">Total Tryouts</span>
                                <span class="stat-value">{{ \App\Models\Tugas::count() }}</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label">Active Now</span>
                                <span
                                    class="stat-value text-success">{{ \App\Models\Tugas::where('waktu_mulai', '<=', now())->where('waktu_selesai', '>=', now())->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-save me-2"></i>
                    <span>Simpan Tryout</span>
                    <div class="btn-loader" style="display: none;">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                </button>
                <a href="{{ route('admin.tugas.index') }}" class="btn-cancel">
                    <i class="fas fa-times me-2"></i>Batal
                </a>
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

            /* Form Groups */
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

            /* Upload Area */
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

            /* Sidebar Card */
            .sidebar-card {
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 24px;
                top: 32px;
            }

            .card-icon {
                width: 48px;
                height: 48px;
                background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #5b21b6;
                font-size: 20px;
                margin-bottom: 16px;
            }

            .card-title {
                font-size: 16px;
                font-weight: 700;
                color: #111827;
                margin-bottom: 16px;
            }

            .tips-list {
                list-style: none;
                padding: 0;
                margin: 0;
            }

            .tips-list li {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                padding: 12px 0;
                font-size: 14px;
                color: #374151;
                line-height: 1.6;
            }

            .tips-list li i {
                color: #10b981;
                margin-top: 2px;
                flex-shrink: 0;
            }

            .quick-stats {
                margin-top: 24px;
                padding-top: 24px;
                border-top: 1px solid #e5e7eb;
            }

            .quick-stats h6 {
                font-size: 14px;
                font-weight: 600;
                color: #111827;
                margin-bottom: 16px;
            }

            .stat-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 0;
            }

            .stat-label {
                font-size: 13px;
                color: #6b7280;
            }

            .stat-value {
                font-size: 16px;
                font-weight: 700;
                color: #111827;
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

                .form-actions {
                    flex-direction: column;
                }

                .btn-submit,
                .btn-cancel {
                    width: 100%;
                    justify-content: center;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Character counter
            const judulInput = document.getElementById('judulInput');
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
            const uploadPreview = document.getElementById('uploadPreview');
            const previewImage = document.getElementById('previewImage');

            // Click to upload
            uploadArea.addEventListener('click', function () {
                coverInput.click();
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
                        uploadPreview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                }
            }

            function removeCover() {
                event.stopPropagation();
                coverInput.value = '';
                uploadContent.style.display = 'block';
                uploadPreview.style.display = 'none';
            }

            // Form submission
            const form = document.getElementById('tryoutForm');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.querySelector('span').style.display = 'none';
                submitBtn.querySelector('.btn-loader').style.display = 'block';
            });
        </script>
    @endpush
@endsection
