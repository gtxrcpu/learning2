@extends('layouts.admin')

@section('title', 'Edit Course – ' . $course->judul)

@section('content')
<div class="cf-wrap">
    {{-- Sticky Top Bar --}}
    <div class="cf-topbar">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.courses.index') }}" class="cf-back-btn" title="Kembali">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1" style="font-size:12px; margin:0;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}" class="text-muted text-decoration-none">Course</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
                <h2 class="cf-topbar-title">{{ Str::limit($course->judul, 60) }}</h2>
            </div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('admin.courses.index') }}" class="cf-btn-secondary">Batal</a>
            <button type="submit" form="courseForm" class="cf-btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="cf-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="cf-alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Ada kesalahan:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" id="courseForm">
        @csrf
        @method('PUT')

        <div class="cf-grid">
            {{-- LEFT --}}
            <div class="cf-main">

                {{-- Basic Info --}}
                <div class="cf-section">
                    <div class="cf-section-header">
                        <i class="fas fa-info-circle"></i>
                        <h5>Informasi Dasar</h5>
                    </div>
                    <div class="cf-section-body">
                        <div class="cf-field">
                            <label class="cf-label required">Nama Course</label>
                            <input type="text" name="judul" class="cf-input {{ $errors->has('judul') ? 'is-invalid' : '' }}"
                                value="{{ old('judul', $course->judul) }}" maxlength="255" required id="judulInput">
                            <div class="cf-hint"><span id="charCount">0</span>/255 karakter</div>
                            @error('judul')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="cf-field">
                            <label class="cf-label">Deskripsi Course</label>
                            <textarea name="deskripsi" rows="7" class="cf-input {{ $errors->has('deskripsi') ? 'is-invalid' : '' }}"
                                placeholder="Jelaskan materi, tujuan, dan manfaat mengikuti course ini...">{{ old('deskripsi', $course->deskripsi) }}</textarea>
                            @error('deskripsi')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Cover --}}
                <div class="cf-section">
                    <div class="cf-section-header">
                        <i class="fas fa-image"></i>
                        <h5>Cover / Thumbnail</h5>
                    </div>
                    <div class="cf-section-body">
                        <div class="cf-upload-area" id="uploadArea" onclick="document.getElementById('coverInput').click()">
                            {{-- Current cover --}}
                            @if($course->cover_image)
                            <div class="cf-upload-preview" id="existingPreviewWrap">
                                <img src="{{ $course->cover_url }}" alt="Cover" id="existingImg">
                                <div class="cf-upload-overlay">
                                    <button type="button" onclick="deleteExistingCover(event)" class="cf-btn-remove">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            @endif
                            <div class="cf-upload-content {{ $course->cover_image ? 'd-none' : '' }}" id="uploadContent">
                                <div class="cf-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <p class="cf-upload-text">Klik atau drag & drop untuk ganti cover</p>
                                <p class="cf-upload-hint">JPG, PNG, WEBP – Maks 2MB</p>
                            </div>
                            <div class="cf-upload-preview" id="previewWrap" style="display:none;">
                                <img id="previewImg" src="" alt="Preview">
                                <div class="cf-upload-overlay">
                                    <button type="button" onclick="removeNewCover(event)" class="cf-btn-remove">
                                        <i class="fas fa-trash"></i> Batal Ganti
                                    </button>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="coverInput" name="cover_image"
                            accept="image/jpeg,image/jpg,image/png,image/webp" class="d-none"
                            onchange="previewCover(event)">
                        @error('cover_image')<div class="cf-error mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Schedule --}}
                <div class="cf-section">
                    <div class="cf-section-header">
                        <i class="fas fa-clock"></i>
                        <h5>Jadwal & Durasi</h5>
                    </div>
                    <div class="cf-section-body">
                        <div class="cf-row">
                            <div class="cf-field">
                                <label class="cf-label">Waktu Mulai</label>
                                <input type="datetime-local" name="waktu_mulai"
                                    class="cf-input {{ $errors->has('waktu_mulai') ? 'is-invalid' : '' }}"
                                    value="{{ old('waktu_mulai', $course->waktu_mulai?->format('Y-m-d\TH:i')) }}">
                                @error('waktu_mulai')<div class="cf-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="cf-field">
                                <label class="cf-label">Waktu Selesai</label>
                                <input type="datetime-local" name="waktu_selesai"
                                    class="cf-input {{ $errors->has('waktu_selesai') ? 'is-invalid' : '' }}"
                                    value="{{ old('waktu_selesai', $course->waktu_selesai?->format('Y-m-d\TH:i')) }}">
                                @error('waktu_selesai')<div class="cf-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="cf-field">
                            <label class="cf-label">Durasi Akses</label>
                            <div class="cf-input-icon-wrap">
                                <i class="fas fa-hourglass-half"></i>
                                <input type="number" name="durasi" class="cf-input cf-input-icon {{ $errors->has('durasi') ? 'is-invalid' : '' }}"
                                    value="{{ old('durasi', $course->durasi) }}" min="1" max="9999" placeholder="60">
                                <span class="cf-input-suffix">Menit</span>
                            </div>
                            @error('durasi')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Sidebar --}}
            <div class="cf-sidebar">

                {{-- Stats --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-chart-bar"></i> Statistik</h6>
                    <div class="cf-stats-grid">
                        <div class="cf-stat-box">
                            <div class="cf-stat-val">{{ number_format($course->enrollment_count ?? 0) }}</div>
                            <div class="cf-stat-lbl">Enrollment</div>
                        </div>
                        <div class="cf-stat-box">
                            <div class="cf-stat-val">{{ $course->rating ?? '—' }}</div>
                            <div class="cf-stat-lbl">Rating</div>
                        </div>
                        <div class="cf-stat-box">
                            <div class="cf-stat-val">{{ $course->sesi->count() }}</div>
                            <div class="cf-stat-lbl">Sesi</div>
                        </div>
                        <div class="cf-stat-box">
                            <div class="cf-stat-val">{{ $course->created_at->format('d M') }}</div>
                            <div class="cf-stat-lbl">Dibuat</div>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-toggle-on"></i> Status Publikasi</h6>
                    <div class="cf-status-options">
                        <label class="cf-radio-card {{ old('status', $course->status ? '1' : '0') == '1' ? 'active' : '' }}" for="status_active">
                            <input type="radio" name="status" id="status_active" value="1"
                                {{ old('status', $course->status ? '1' : '0') == '1' ? 'checked' : '' }}
                                class="d-none" onchange="updateRadioCard()">
                            <div class="cf-radio-icon cf-radio-green"><i class="fas fa-eye"></i></div>
                            <div>
                                <div class="cf-radio-label">Aktif</div>
                                <div class="cf-radio-desc">Siswa dapat melihat course</div>
                            </div>
                        </label>
                        <label class="cf-radio-card {{ old('status', $course->status ? '1' : '0') == '0' ? 'active' : '' }}" for="status_inactive">
                            <input type="radio" name="status" id="status_inactive" value="0"
                                {{ old('status', $course->status ? '1' : '0') == '0' ? 'checked' : '' }}
                                class="d-none" onchange="updateRadioCard()">
                            <div class="cf-radio-icon cf-radio-gray"><i class="fas fa-eye-slash"></i></div>
                            <div>
                                <div class="cf-radio-label">Draft</div>
                                <div class="cf-radio-desc">Tersembunyi dari siswa</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-tag"></i> Pengaturan Harga</h6>
                    <div class="cf-price-toggle">
                        <label class="cf-price-option {{ old('is_free', $course->is_free ? '1' : '0') == '1' ? 'active' : '' }}" for="is_free_yes">
                            <input type="radio" name="is_free" id="is_free_yes" value="1"
                                {{ old('is_free', $course->is_free ? '1' : '0') == '1' ? 'checked' : '' }}
                                class="d-none" onchange="togglePricing()">
                            <i class="fas fa-gift"></i> Gratis
                        </label>
                        <label class="cf-price-option {{ old('is_free', $course->is_free ? '1' : '0') == '0' ? 'active' : '' }}" for="is_free_no">
                            <input type="radio" name="is_free" id="is_free_no" value="0"
                                {{ old('is_free', $course->is_free ? '1' : '0') == '0' ? 'checked' : '' }}
                                class="d-none" onchange="togglePricing()">
                            <i class="fas fa-credit-card"></i> Berbayar
                        </label>
                    </div>

                    <div id="priceInputWrap" style="{{ old('is_free', $course->is_free ? '1' : '0') == '0' ? '' : 'display:none;' }}">
                        <div class="cf-field mt-3">
                            <label class="cf-label required">Harga (Rp)</label>
                            <div class="cf-input-icon-wrap">
                                <span class="cf-input-prefix">Rp</span>
                                <input type="number" name="price" id="priceInput"
                                    class="cf-input cf-input-prefix-field {{ $errors->has('price') ? 'is-invalid' : '' }}"
                                    value="{{ old('price', $course->price) }}" min="0" step="1000"
                                    placeholder="149000" oninput="formatPricePreview()">
                            </div>
                            <div class="cf-price-preview" id="pricePreview"></div>
                            @error('price')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div id="freeBadge" style="{{ old('is_free', $course->is_free ? '1' : '0') == '1' ? '' : 'display:none;' }}" class="mt-3">
                        <div class="cf-free-badge"><i class="fas fa-check-circle"></i> Course ini ditampilkan dengan label Gratis</div>
                    </div>
                </div>

                {{-- Discount --}}
                <div class="cf-card" id="discountCard" style="{{ old('is_free', $course->is_free ? '1' : '0') == '1' ? 'display:none;' : '' }}">
                    <h6 class="cf-card-title"><i class="fas fa-percent"></i> Diskon / Flash Sale</h6>
                    <div class="cf-field">
                        <label class="cf-label">Persentase Diskon</label>
                        <div class="discount-slider-wrap">
                            <input type="range" name="discount_percent" id="discountRange"
                                min="0" max="100" step="5"
                                value="{{ old('discount_percent', $course->discount_percent ?? 0) }}"
                                oninput="updateDiscount(this.value)">
                            <div class="discount-value-badge" id="discountBadge">
                                {{ old('discount_percent', $course->discount_percent ?? 0) }}%
                            </div>
                        </div>
                    </div>
                    @if(!$course->is_free && $course->price)
                    <div class="discount-preview" id="discountPreview">
                        <div class="dp-row"><span>Harga Asli</span><span class="dp-orig">{{ $course->formatted_price }}</span></div>
                        <div class="dp-row"><span>Setelah Diskon</span><span class="dp-final fw-bold" id="dpFinal">—</span></div>
                    </div>
                    @endif
                    <div class="cf-field mt-3">
                        <label class="cf-label">Mulai Diskon</label>
                        <input type="datetime-local" name="discount_start" class="cf-input"
                            value="{{ old('discount_start', $course->discount_start?->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="cf-field">
                        <label class="cf-label">Berakhir Diskon</label>
                        <input type="datetime-local" name="discount_end" class="cf-input"
                            value="{{ old('discount_end', $course->discount_end?->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="cf-hint"><i class="fas fa-info-circle"></i> Kosongkan tanggal agar diskon selalu aktif</div>
                </div>

                {{-- Coupon --}}
                @php $coupon = $course->coupons->first(); @endphp
                <div class="cf-card" id="couponCard" style="{{ old('is_free', $course->is_free ? '1' : '0') == '1' ? 'display:none;' : '' }}">
                    <h6 class="cf-card-title"><i class="fas fa-ticket-alt"></i> Kupon Spesial Course</h6>
                    <div class="cf-field">
                        <label class="cf-label">Kode Kupon</label>
                        <input type="text" name="coupon_code" class="cf-input {{ $errors->has('coupon_code') ? 'is-invalid' : '' }}"
                            value="{{ old('coupon_code', $coupon ? $coupon->code : '') }}" placeholder="Contoh: MANTAP100" style="text-transform: uppercase;">
                        <div class="cf-hint">Biarkan kosong jika tidak ada kupon</div>
                        @error('coupon_code')<div class="cf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="cf-field mt-3">
                        <label class="cf-label">Potongan Harga (%)</label>
                        <div class="cf-input-icon-wrap">
                            <input type="number" name="coupon_value" class="cf-input {{ $errors->has('coupon_value') ? 'is-invalid' : '' }}"
                                value="{{ old('coupon_value', $coupon ? $coupon->value : '') }}" min="1" max="100" placeholder="10">
                            <span class="cf-input-suffix">%</span>
                        </div>
                        @error('coupon_value')<div class="cf-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="cf-card" style="border-color: #fecaca;">
                    <h6 class="cf-card-title" style="color: #991b1b;"><i class="fas fa-exclamation-triangle" style="color:#dc2626;"></i> Zona Berbahaya</h6>
                    <p style="font-size:13px; color:#6b7280; margin-bottom:14px;">Menghapus course juga menghapus semua data yang terkait. Tindakan tidak bisa dibatalkan.</p>
                    <button type="button" class="cf-btn-danger-full" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i> Hapus Course Ini
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Delete Confirm Modal --}}
    <div class="ca-modal-backdrop" id="deleteModal" style="display:none;">
        <div class="ca-modal">
            <div class="ca-modal-icon"><i class="fas fa-trash-alt"></i></div>
            <h4 class="ca-modal-title">Hapus Course?</h4>
            <p class="ca-modal-text">Course "<strong>{{ $course->judul }}</strong>" akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.</p>
            <div class="ca-modal-actions">
                <button class="ca-btn-gray" onclick="document.getElementById('deleteModal').style.display='none'">Batal</button>
                <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ca-btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .cf-wrap { padding: 32px; }
    .cf-topbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
        position: sticky; top: 57px; background: rgba(248,250,252,0.95); backdrop-filter: blur(12px);
        padding: 12px 32px; z-index: 1030; border-bottom: 1px solid #f1f5f9;
        margin: -32px -32px 24px -32px; }
    .cf-back-btn { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e5e7eb; background: white; display: flex; align-items: center; justify-content: center; color: #374151; text-decoration: none; transition: all 0.2s; }
    .cf-back-btn:hover { border-color: #5b21b6; color: #5b21b6; }
    .cf-topbar-title { font-size: 18px; font-weight: 700; color: #111827; margin: 0; }
    .cf-btn-primary  { display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: #5b21b6; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background 0.2s; }
    .cf-btn-primary:hover { background: #4c1d95; }
    .cf-btn-secondary{ display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: white; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; }
    .cf-btn-secondary:hover { background: #f9fafb; color: #111827; }
    .cf-alert-success{ background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 14px 18px; color: #166534; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .cf-alert-danger { background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 14px 18px; color: #991b1b; font-size: 14px; margin-bottom: 20px; display: flex; gap: 12px; }
    .cf-grid { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .cf-grid { grid-template-columns: 1fr; } }
    .cf-section { background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
    .cf-section-header { display: flex; align-items: center; gap: 12px; padding: 16px 20px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .cf-section-header i { color: #5b21b6; font-size: 16px; }
    .cf-section-header h5 { margin: 0; font-size: 15px; font-weight: 600; color: #111827; }
    .cf-section-body { padding: 20px; }
    .cf-field { margin-bottom: 20px; } .cf-field:last-child { margin-bottom: 0; }
    .cf-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
    .cf-label.required::after { content: '*'; color: #dc2626; margin-left: 4px; }
    .cf-input { width: 100%; padding: 11px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background: white; transition: all 0.2s; resize: vertical; }
    .cf-input:focus { outline: none; border-color: #5b21b6; box-shadow: 0 0 0 3px rgba(91,33,182,0.1); }
    .cf-input.is-invalid { border-color: #dc2626; }
    .cf-hint  { font-size: 12px; color: #9ca3af; margin-top: 6px; }
    .cf-error { font-size: 12px; color: #dc2626; margin-top: 6px; }
    .cf-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .cf-input-icon-wrap { position: relative; display: flex; align-items: center; }
    .cf-input-icon-wrap i { position: absolute; left: 14px; color: #9ca3af; }
    .cf-input-icon  { padding-left: 40px; }
    .cf-input-suffix{ position: absolute; right: 14px; color: #6b7280; font-size: 13px; font-weight: 500; pointer-events: none; }
    .cf-input-prefix{ padding: 11px 10px 11px 14px; background: #f9fafb; border: 1px solid #d1d5db; border-right: none; border-radius: 8px 0 0 8px; color: #6b7280; font-size: 13px; font-weight: 600; white-space: nowrap; }
    .cf-input-prefix-field { border-radius: 0 8px 8px 0; flex: 1; }
    .cf-upload-area { border: 2px dashed #d1d5db; border-radius: 12px; min-height: 200px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; background: #f9fafb; position: relative; overflow: hidden; }
    .cf-upload-area:hover { border-color: #5b21b6; background: #f5f3ff; }
    .cf-upload-content { text-align: center; padding: 32px; }
    .cf-upload-icon { font-size: 44px; color: #c4b5fd; margin-bottom: 14px; }
    .cf-upload-text { font-size: 15px; font-weight: 600; color: #374151; margin-bottom: 4px; }
    .cf-upload-hint { font-size: 12px; color: #9ca3af; margin: 0; }
    .cf-upload-preview { width: 100%; height: 100%; position: absolute; inset: 0; }
    .cf-upload-preview img { width: 100%; height: 100%; object-fit: cover; }
    .cf-upload-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.45); display: flex; align-items: center; justify-content: center; opacity: 0; transition: 0.2s; }
    .cf-upload-preview:hover .cf-upload-overlay { opacity: 1; }
    .cf-btn-remove { padding: 8px 20px; background: #dc2626; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
    .cf-card { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; margin-bottom: 16px; }
    .cf-card-title { font-size: 14px; font-weight: 700; color: #111827; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
    .cf-card-title i { color: #5b21b6; }
    .cf-stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .cf-stat-box { background: #f9fafb; border-radius: 8px; padding: 12px; text-align: center; }
    .cf-stat-val { font-size: 18px; font-weight: 700; color: #111827; }
    .cf-stat-lbl { font-size: 11px; color: #9ca3af; margin-top: 2px; }
    .cf-status-options { display: flex; flex-direction: column; gap: 8px; }
    .cf-radio-card { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; cursor: pointer; transition: all 0.15s; }
    .cf-radio-card.active { border-color: #5b21b6; background: #f5f3ff; }
    .cf-radio-card:hover:not(.active) { border-color: #c4b5fd; }
    .cf-radio-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .cf-radio-green { background: #dcfce7; color: #16a34a; }
    .cf-radio-gray  { background: #f3f4f6; color: #6b7280; }
    .cf-radio-label { font-size: 13px; font-weight: 600; color: #111827; }
    .cf-radio-desc  { font-size: 11px; color: #9ca3af; margin-top: 1px; }
    .cf-price-toggle { display: flex; gap: 8px; }
    .cf-price-option { flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: #6b7280; transition: all 0.15s; text-align: center; }
    .cf-price-option.active { border-color: #5b21b6; background: #f5f3ff; color: #5b21b6; }
    .cf-price-preview { font-size: 13px; color: #5b21b6; font-weight: 600; margin-top: 8px; }
    .cf-free-badge { background: #dcfce7; color: #166534; border-radius: 8px; padding: 10px 14px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
    .cf-btn-danger-full { width: 100%; padding: 10px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.15s; }
    .cf-btn-danger-full:hover { background: #dc2626; color: white; }
    /* Discount */
    .discount-slider-wrap { display: flex; align-items: center; gap: 12px; }
    .discount-slider-wrap input[type=range] { flex: 1; accent-color: #5b21b6; cursor: pointer; height: 6px; }
    .discount-value-badge { background: #5b21b6; color: white; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; min-width: 52px; text-align: center; }
    .discount-preview { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; margin-top: 12px; }
    .dp-row { display: flex; justify-content: space-between; font-size: 13px; color: #374151; padding: 3px 0; }
    .dp-orig { text-decoration: line-through; color: #9ca3af; }
    .dp-final { color: #16a34a; }
    /* Modal */
    .ca-modal-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; }
    .ca-modal { background: white; border-radius: 20px; padding: 36px 32px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
    .ca-modal-icon { width: 64px; height: 64px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #dc2626; margin: 0 auto 20px; }
    .ca-modal-title { font-size: 20px; font-weight: 700; margin-bottom: 12px; color: #111827; }
    .ca-modal-text  { color: #6b7280; font-size: 14px; margin-bottom: 28px; line-height: 1.6; }
    .ca-modal-actions { display: flex; gap: 12px; justify-content: center; }
    .ca-btn-gray   { padding: 10px 24px; background: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; }
    .ca-btn-danger { padding: 10px 24px; background: #dc2626; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; }
    .ca-btn-danger:hover { background: #b91c1c; }
</style>
@endpush

@push('scripts')
<script>
const judulInput = document.getElementById('judulInput');
const charCount  = document.getElementById('charCount');
if (judulInput) {
    const update = () => charCount.textContent = judulInput.value.length;
    judulInput.addEventListener('input', update);
    update();
}

// Cover preview
function previewCover(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
        document.getElementById('previewImg').src = ev.target.result;
        document.getElementById('uploadContent').classList.add('d-none');
        const ep = document.getElementById('existingPreviewWrap');
        if (ep) ep.style.display = 'none';
        document.getElementById('previewWrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
}
function removeNewCover(e) {
    e.stopPropagation();
    document.getElementById('coverInput').value = '';
    document.getElementById('previewWrap').style.display = 'none';
    @if($course->cover_image)
    document.getElementById('existingPreviewWrap').style.display = 'block';
    @else
    document.getElementById('uploadContent').classList.remove('d-none');
    @endif
}
function deleteExistingCover(e) {
    e.stopPropagation();
    if (!confirm('Hapus cover saat ini?')) return;
    fetch('{{ route("admin.courses.delete-cover", $course->id) }}', {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            document.getElementById('existingPreviewWrap').remove();
            document.getElementById('uploadContent').classList.remove('d-none');
        }
    });
}

// Drag & drop
const ua = document.getElementById('uploadArea');
['dragover','dragleave','drop'].forEach(ev => ua?.addEventListener(ev, e => {
    e.preventDefault();
    if (ev === 'dragover') ua.style.borderColor = '#5b21b6';
    if (ev === 'dragleave') ua.style.borderColor = '';
    if (ev === 'drop') {
        ua.style.borderColor = '';
        document.getElementById('coverInput').files = e.dataTransfer.files;
        previewCover({ target: { files: e.dataTransfer.files } });
    }
}));

function updateRadioCard() {
    document.querySelectorAll('.cf-radio-card').forEach(c => {
        c.classList.toggle('active', c.querySelector('input').checked);
    });
}

const _origPrice = {{ $course->price ?? 0 }};

function togglePricing() {
    const isFree = document.getElementById('is_free_yes').checked;
    document.querySelectorAll('.cf-price-option').forEach(el => el.classList.toggle('active', el.querySelector('input').checked));
    document.getElementById('priceInputWrap').style.display = isFree ? 'none' : '';
    document.getElementById('freeBadge').style.display      = isFree ? '' : 'none';
    const discountCard = document.getElementById('discountCard');
    if (discountCard) discountCard.style.display = isFree ? 'none' : '';
    const couponCard = document.getElementById('couponCard');
    if (couponCard) couponCard.style.display = isFree ? 'none' : '';
    if (isFree) document.getElementById('priceInput').value = '';
}
function formatPricePreview() {
    const v = parseInt(document.getElementById('priceInput').value);
    document.getElementById('pricePreview').textContent = isNaN(v) ? '' :
        'Harga: Rp ' + v.toLocaleString('id-ID');
    updateDiscountPreview();
}
formatPricePreview();

function updateDiscount(v) {
    document.getElementById('discountBadge').textContent = v + '%';
    updateDiscountPreview();
}
function updateDiscountPreview() {
    const dpFinal = document.getElementById('dpFinal');
    if (!dpFinal) return;
    const basePrice = parseFloat(document.getElementById('priceInput')?.value) || _origPrice;
    const pct = parseInt(document.getElementById('discountRange')?.value) || 0;
    if (basePrice && pct > 0) {
        const final = Math.round(basePrice * (1 - pct / 100));
        dpFinal.textContent = 'Rp ' + final.toLocaleString('id-ID');
    } else {
        dpFinal.textContent = '—';
    }
}
updateDiscountPreview();

function confirmDelete() {
    document.getElementById('deleteModal').style.display = 'flex';
}
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>
@endpush
