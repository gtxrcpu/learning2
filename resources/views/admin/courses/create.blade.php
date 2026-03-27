@extends('layouts.admin')

@section('title', 'Tambah Course Baru')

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
                        <li class="breadcrumb-item active">Tambah Baru</li>
                    </ol>
                </nav>
                <h2 class="cf-topbar-title">Tambah Course Baru</h2>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.courses.index') }}" class="cf-btn-secondary">Batal</a>
            <button type="submit" form="courseForm" class="cf-btn-primary">
                <i class="fas fa-save"></i> Simpan Course
            </button>
        </div>
    </div>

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

    <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">
        @csrf
        <div class="cf-grid">
            {{-- LEFT: Main Content --}}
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
                                value="{{ old('judul') }}" placeholder="Contoh: Matematika Dasar – Kelas 10"
                                maxlength="255" required id="judulInput">
                            <div class="cf-hint"><span id="charCount">0</span>/255 karakter</div>
                            @error('judul')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="cf-field">
                            <label class="cf-label">Deskripsi Course</label>
                            <textarea name="deskripsi" rows="6" class="cf-input {{ $errors->has('deskripsi') ? 'is-invalid' : '' }}"
                                placeholder="Jelaskan materi, tujuan, dan manfaat mengikuti course ini...">{{ old('deskripsi') }}</textarea>
                            <div class="cf-hint"><i class="fas fa-lightbulb"></i> Deskripsi menarik meningkatkan kemungkinan siswa membeli course</div>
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
                            <div class="cf-upload-content" id="uploadContent">
                                <div class="cf-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <p class="cf-upload-text">Klik atau drag & drop untuk upload</p>
                                <p class="cf-upload-hint">JPG, PNG, WEBP – Maks 2MB – Rasio 16:9 disarankan</p>
                            </div>
                            <div class="cf-upload-preview" id="previewWrap" style="display:none;">
                                <img id="previewImg" src="" alt="Preview">
                                <div class="cf-upload-overlay">
                                    <button type="button" onclick="removeCover(event)" class="cf-btn-remove">
                                        <i class="fas fa-trash"></i> Hapus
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
                                    value="{{ old('waktu_mulai') }}">
                                @error('waktu_mulai')<div class="cf-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="cf-field">
                                <label class="cf-label">Waktu Selesai</label>
                                <input type="datetime-local" name="waktu_selesai"
                                    class="cf-input {{ $errors->has('waktu_selesai') ? 'is-invalid' : '' }}"
                                    value="{{ old('waktu_selesai') }}">
                                @error('waktu_selesai')<div class="cf-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="cf-field">
                            <label class="cf-label">Durasi Akses</label>
                            <div class="cf-input-icon-wrap">
                                <i class="fas fa-hourglass-half"></i>
                                <input type="number" name="durasi" class="cf-input cf-input-icon {{ $errors->has('durasi') ? 'is-invalid' : '' }}"
                                    value="{{ old('durasi') }}" min="1" max="9999" placeholder="60">
                                <span class="cf-input-suffix">Menit</span>
                            </div>
                            <div class="cf-hint"><i class="fas fa-info-circle"></i> Kosongkan jika tidak ada batas durasi</div>
                            @error('durasi')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Sidebar --}}
            <div class="cf-sidebar">

                {{-- Status --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-toggle-on"></i> Status Publikasi</h6>
                    <div class="cf-status-options">
                        <label class="cf-radio-card {{ old('status', '1') == '1' ? 'active' : '' }}" for="status_active">
                            <input type="radio" name="status" id="status_active" value="1" {{ old('status', '1') == '1' ? 'checked' : '' }} class="d-none" onchange="updateRadioCard()">
                            <div class="cf-radio-icon cf-radio-green"><i class="fas fa-eye"></i></div>
                            <div>
                                <div class="cf-radio-label">Aktif</div>
                                <div class="cf-radio-desc">Siswa dapat melihat course</div>
                            </div>
                        </label>
                        <label class="cf-radio-card {{ old('status') == '0' ? 'active' : '' }}" for="status_inactive">
                            <input type="radio" name="status" id="status_inactive" value="0" {{ old('status') == '0' ? 'checked' : '' }} class="d-none" onchange="updateRadioCard()">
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
                        <label class="cf-price-option {{ old('is_free', '1') == '1' ? 'active' : '' }}" for="is_free_yes">
                            <input type="radio" name="is_free" id="is_free_yes" value="1"
                                {{ old('is_free', '1') == '1' ? 'checked' : '' }}
                                class="d-none" onchange="togglePricing()">
                            <i class="fas fa-gift"></i> Gratis
                        </label>
                        <label class="cf-price-option {{ old('is_free') == '0' ? 'active' : '' }}" for="is_free_no">
                            <input type="radio" name="is_free" id="is_free_no" value="0"
                                {{ old('is_free') == '0' ? 'checked' : '' }}
                                class="d-none" onchange="togglePricing()">
                            <i class="fas fa-credit-card"></i> Berbayar
                        </label>
                    </div>

                    <div id="priceInputWrap" style="{{ old('is_free', '1') == '0' ? '' : 'display:none;' }}">
                        <div class="cf-field mt-3">
                            <label class="cf-label required">Harga (Rp)</label>
                            <div class="cf-input-icon-wrap">
                                <span class="cf-input-prefix">Rp</span>
                                <input type="number" name="price" id="priceInput"
                                    class="cf-input cf-input-prefix-field {{ $errors->has('price') ? 'is-invalid' : '' }}"
                                    value="{{ old('price') }}" min="0" step="1000"
                                    placeholder="149000" oninput="formatPricePreview()">
                            </div>
                            <div class="cf-price-preview" id="pricePreview">Harga: Gratis</div>
                            @error('price')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div id="freeBadge" style="{{ old('is_free', '1') == '1' ? '' : 'display:none;' }}" class="mt-3">
                        <div class="cf-free-badge"><i class="fas fa-check-circle"></i> Course ini akan ditampilkan dengan label Gratis</div>
                    </div>
                </div>

                {{-- Coupon --}}
                <div class="cf-card" id="couponCard" style="{{ old('is_free', '1') == '1' ? 'display:none;' : '' }}">
                    <h6 class="cf-card-title"><i class="fas fa-ticket-alt"></i> Kupon Spesial Course</h6>
                    <div class="cf-field">
                        <label class="cf-label">Kode Kupon</label>
                        <input type="text" name="coupon_code" class="cf-input {{ $errors->has('coupon_code') ? 'is-invalid' : '' }}"
                            value="{{ old('coupon_code') }}" placeholder="Contoh: MANTAP100" style="text-transform: uppercase;">
                        <div class="cf-hint">Biarkan kosong jika tidak ada kupon</div>
                        @error('coupon_code')<div class="cf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="cf-field mt-3">
                        <label class="cf-label">Potongan Harga (%)</label>
                        <div class="cf-input-icon-wrap">
                            <input type="number" name="coupon_value" class="cf-input {{ $errors->has('coupon_value') ? 'is-invalid' : '' }}"
                                value="{{ old('coupon_value') }}" min="1" max="100" placeholder="10">
                            <span class="cf-input-suffix">%</span>
                        </div>
                        @error('coupon_value')<div class="cf-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Tips --}}
                <div class="cf-tips">
                    <div class="cf-tips-title"><i class="fas fa-lightbulb"></i> Tips</div>
                    <ul class="cf-tips-list">
                        <li>Gunakan judul yang spesifik dan menarik.</li>
                        <li>Upload cover beresolusi 1280×720 untuk hasil terbaik.</li>
                        <li>Course gratis cenderung memiliki enrollment lebih tinggi.</li>
                        <li>Deskripsi detail meningkatkan konversi pembelian.</li>
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    .cf-wrap { padding: 32px; }

    /* Topbar */
    .cf-topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
        position: sticky; top: 57px; background: rgba(248,250,252,0.95); backdrop-filter: blur(12px);
        padding: 12px 0; z-index: 1030; border-bottom: 1px solid #f1f5f9; margin-left: -32px; margin-right: -32px; padding-left: 32px; padding-right: 32px; margin-top: -32px; margin-bottom: 24px; }
    .cf-back-btn { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e5e7eb; background: white; display: flex; align-items: center; justify-content: center; color: #374151; text-decoration: none; transition: all 0.2s; }
    .cf-back-btn:hover { border-color: #5b21b6; color: #5b21b6; }
    .cf-topbar-title { font-size: 18px; font-weight: 700; color: #111827; margin: 0; }
    .cf-btn-primary  { display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: #5b21b6; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background 0.2s; }
    .cf-btn-primary:hover { background: #4c1d95; }
    .cf-btn-secondary{ display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: white; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; transition: all 0.2s; }
    .cf-btn-secondary:hover { background: #f9fafb; color: #111827; }

    .cf-alert-danger { background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 14px 18px; color: #991b1b; font-size: 14px; margin-bottom: 20px; display: flex; gap: 12px; }

    /* Grid */
    .cf-grid { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .cf-grid { grid-template-columns: 1fr; } }

    /* Section */
    .cf-section { background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
    .cf-section-header { display: flex; align-items: center; gap: 12px; padding: 16px 20px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .cf-section-header i { color: #5b21b6; font-size: 16px; }
    .cf-section-header h5 { margin: 0; font-size: 15px; font-weight: 600; color: #111827; }
    .cf-section-body { padding: 20px; }

    /* Fields */
    .cf-field { margin-bottom: 20px; }
    .cf-field:last-child { margin-bottom: 0; }
    .cf-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }
    .cf-label.required::after { content: '*'; color: #dc2626; margin-left: 4px; }
    .cf-input { width: 100%; padding: 11px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background: white; transition: all 0.2s; resize: vertical; }
    .cf-input:focus { outline: none; border-color: #5b21b6; box-shadow: 0 0 0 3px rgba(91,33,182,0.1); }
    .cf-input.is-invalid { border-color: #dc2626; }
    .cf-hint  { font-size: 12px; color: #9ca3af; margin-top: 6px; display: flex; align-items: center; gap: 5px; }
    .cf-error { font-size: 12px; color: #dc2626; margin-top: 6px; }
    .cf-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Input with icon/prefix */
    .cf-input-icon-wrap { position: relative; display: flex; align-items: center; }
    .cf-input-icon-wrap i { position: absolute; left: 14px; color: #9ca3af; }
    .cf-input-icon { padding-left: 40px; }
    .cf-input-suffix { position: absolute; right: 14px; color: #6b7280; font-size: 13px; font-weight: 500; pointer-events: none; }
    .cf-input-prefix { padding: 11px 10px 11px 14px; background: #f9fafb; border: 1px solid #d1d5db; border-right: none; border-radius: 8px 0 0 8px; color: #6b7280; font-size: 13px; font-weight: 600; white-space: nowrap; }
    .cf-input-prefix-field { border-radius: 0 8px 8px 0; flex: 1; }

    /* Upload */
    .cf-upload-area { border: 2px dashed #d1d5db; border-radius: 12px; min-height: 200px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; background: #f9fafb; position: relative; overflow: hidden; }
    .cf-upload-area:hover { border-color: #5b21b6; background: #f5f3ff; }
    .cf-upload-icon { font-size: 44px; color: #c4b5fd; margin-bottom: 14px; }
    .cf-upload-text { font-size: 15px; font-weight: 600; color: #374151; margin-bottom: 4px; }
    .cf-upload-hint { font-size: 12px; color: #9ca3af; margin: 0; }
    .cf-upload-content { text-align: center; padding: 32px; }
    .cf-upload-preview { width: 100%; height: 100%; position: absolute; inset: 0; }
    .cf-upload-preview img { width: 100%; height: 100%; object-fit: cover; }
    .cf-upload-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.45); display: flex; align-items: center; justify-content: center; opacity: 0; transition: 0.2s; }
    .cf-upload-preview:hover .cf-upload-overlay { opacity: 1; }
    .cf-btn-remove { padding: 8px 20px; background: #dc2626; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }

    /* Sidebar Cards */
    .cf-card { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 18px; margin-bottom: 16px; }
    .cf-card-title { font-size: 14px; font-weight: 700; color: #111827; margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
    .cf-card-title i { color: #5b21b6; }

    /* Status Radio */
    .cf-status-options { display: flex; flex-direction: column; gap: 8px; }
    .cf-radio-card { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; cursor: pointer; transition: all 0.15s; }
    .cf-radio-card.active { border-color: #5b21b6; background: #f5f3ff; }
    .cf-radio-card:hover:not(.active) { border-color: #c4b5fd; }
    .cf-radio-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .cf-radio-green { background: #dcfce7; color: #16a34a; }
    .cf-radio-gray  { background: #f3f4f6; color: #6b7280; }
    .cf-radio-label { font-size: 13px; font-weight: 600; color: #111827; }
    .cf-radio-desc  { font-size: 11px; color: #9ca3af; margin-top: 1px; }

    /* Price Toggle */
    .cf-price-toggle { display: flex; gap: 8px; }
    .cf-price-option { flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px; border: 1px solid #e5e7eb; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: #6b7280; transition: all 0.15s; text-align: center; }
    .cf-price-option.active { border-color: #5b21b6; background: #f5f3ff; color: #5b21b6; }
    .cf-price-option:hover:not(.active) { border-color: #c4b5fd; }
    .cf-price-preview { font-size: 13px; color: #5b21b6; font-weight: 600; margin-top: 8px; }
    .cf-free-badge { background: #dcfce7; color: #166534; border-radius: 8px; padding: 10px 14px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; }

    /* Tips */
    .cf-tips { background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 16px; }
    .cf-tips-title { font-size: 13px; font-weight: 700; color: #92400e; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
    .cf-tips-list  { padding-left: 16px; margin: 0; }
    .cf-tips-list li { font-size: 12px; color: #78350f; margin-bottom: 6px; line-height: 1.5; }
</style>
@endpush

@push('scripts')
<script>
// Char counter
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
        document.getElementById('uploadContent').style.display = 'none';
        document.getElementById('previewWrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
}
function removeCover(e) {
    e.stopPropagation();
    document.getElementById('coverInput').value = '';
    document.getElementById('previewWrap').style.display = 'none';
    document.getElementById('uploadContent').style.display = 'block';
}

// Drag & drop
const ua = document.getElementById('uploadArea');
['dragover','dragleave','drop'].forEach(ev => ua?.addEventListener(ev, e => {
    e.preventDefault();
    if (ev === 'dragover') ua.style.borderColor = '#5b21b6';
    if (ev === 'dragleave') ua.style.borderColor = '';
    if (ev === 'drop') {
        ua.style.borderColor = '';
        const file = e.dataTransfer.files[0];
        if (file) {
            document.getElementById('coverInput').files = e.dataTransfer.files;
            previewCover({ target: { files: [file] } });
        }
    }
}));

// Status radio cards
function updateRadioCard() {
    document.querySelectorAll('.cf-radio-card').forEach(card => {
        const input = card.querySelector('input[type=radio]');
        card.classList.toggle('active', input.checked);
    });
}

// Pricing toggle
function togglePricing() {
    const isFree = document.getElementById('is_free_yes').checked;
    document.querySelectorAll('.cf-price-option').forEach(el => {
        const input = el.querySelector('input');
        el.classList.toggle('active', input.checked);
    });
    document.getElementById('priceInputWrap').style.display = isFree ? 'none' : '';
    document.getElementById('freeBadge').style.display      = isFree ? '' : 'none';
    const discBtn = document.getElementById('couponCard');
    if(discBtn) discBtn.style.display = isFree ? 'none' : '';
    if (isFree) document.getElementById('priceInput').value = '';
}
function formatPricePreview() {
    const v = parseInt(document.getElementById('priceInput').value);
    document.getElementById('pricePreview').textContent = isNaN(v) ? '' :
        'Harga: Rp ' + v.toLocaleString('id-ID');
}
// Init
formatPricePreview();
</script>
@endpush
