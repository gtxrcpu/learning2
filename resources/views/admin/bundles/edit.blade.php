@extends('layouts.admin')

@section('title', 'Edit Bundle – ' . $bundle->nama)

@section('content')
<div class="cf-wrap">
    <div class="cf-topbar">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.bundles.index') }}" class="cf-back-btn"><i class="fas fa-arrow-left"></i></a>
            <div>
                <ol class="breadcrumb mb-1" style="font-size:12px; margin:0;">
                    <li class="breadcrumb-item"><a href="{{ route('admin.bundles.index') }}" class="text-muted text-decoration-none">Bundle</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
                <h2 class="cf-topbar-title">{{ Str::limit($bundle->nama, 50) }}</h2>
            </div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('admin.bundles.index') }}" class="cf-btn-secondary">Batal</a>
            <button type="submit" form="bundleForm" class="cf-btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>
    </div>

    @if(session('success'))
    <div class="cf-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="cf-alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div><strong>Ada kesalahan:</strong><ul class="mb-0 mt-1 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    </div>
    @endif

    <form action="{{ route('admin.bundles.update', $bundle->id) }}" method="POST" enctype="multipart/form-data" id="bundleForm">
        @csrf @method('PUT')

        <div class="cf-grid">
            {{-- LEFT --}}
            <div class="cf-main">
                <div class="cf-section">
                    <div class="cf-section-header"><i class="fas fa-layer-group"></i><h5>Informasi Bundle</h5></div>
                    <div class="cf-section-body">
                        <div class="cf-field">
                            <label class="cf-label required">Nama Bundle</label>
                            <input type="text" name="nama" class="cf-input {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                                value="{{ old('nama', $bundle->nama) }}" required maxlength="255">
                            @error('nama')<div class="cf-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="cf-field">
                            <label class="cf-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="5" class="cf-input">{{ old('deskripsi', $bundle->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Cover --}}
                <div class="cf-section">
                    <div class="cf-section-header"><i class="fas fa-image"></i><h5>Cover Bundle</h5></div>
                    <div class="cf-section-body">
                        <div class="cf-upload-area" id="uploadArea" onclick="document.getElementById('coverInput').click()">
                            @if($bundle->cover_image)
                            <div class="cf-upload-preview" id="existingPreviewWrap">
                                <img src="{{ $bundle->cover_url }}" alt="Cover">
                                <div class="cf-upload-overlay">
                                    <button type="button" onclick="event.stopPropagation()" class="cf-btn-remove"><i class="fas fa-camera"></i> Ganti</button>
                                </div>
                            </div>
                            @endif
                            <div class="cf-upload-content {{ $bundle->cover_image ? 'd-none' : '' }}" id="uploadContent">
                                <div class="cf-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <p class="cf-upload-text">Klik atau drag & drop</p>
                                <p class="cf-upload-hint">JPG, PNG, WEBP – Maks 2MB</p>
                            </div>
                            <div class="cf-upload-preview" id="previewWrap" style="display:none;">
                                <img id="previewImg" src="" alt="Preview">
                                <div class="cf-upload-overlay">
                                    <button type="button" onclick="removeNewCover(event)" class="cf-btn-remove"><i class="fas fa-trash"></i> Batal</button>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="coverInput" name="cover_image" accept="image/jpeg,image/jpg,image/png,image/webp" class="d-none" onchange="previewCover(event)">
                    </div>
                </div>

                {{-- Course Selection --}}
                <div class="cf-section">
                    <div class="cf-section-header">
                        <i class="fas fa-graduation-cap"></i><h5>Course dalam Bundle</h5>
                        <span class="ms-auto ca-badge ca-badge-purple" id="selectedCount"></span>
                    </div>
                    <div class="cf-section-body pb-0">
                        @error('course_ids')<div class="cf-error mb-3">{{ $message }}</div>@enderror

                        @php $selectedIds = old('course_ids', $bundle->courses->pluck('id')->toArray()); @endphp

                        <div class="bundle-search-wrap mb-3">
                            <i class="fas fa-search"></i>
                            <input type="text" id="courseSearch" placeholder="Cari course..." class="cf-input ps-5">
                        </div>
                        <div class="bundle-course-list">
                            @forelse($courses as $course)
                            <label class="bundle-course-item">
                                <input type="checkbox" name="course_ids[]" value="{{ $course->id }}"
                                    {{ in_array($course->id, $selectedIds) ? 'checked' : '' }}
                                    onchange="onCourseToggle()">
                                <div class="bundle-course-thumb">
                                    @if($course->cover_image)<img src="{{ $course->cover_url }}" alt="" loading="lazy">
                                    @else<div class="bundle-course-thumb-fallback"><i class="fas fa-graduation-cap"></i></div>@endif
                                </div>
                                <div class="bundle-course-info">
                                    <div class="bundle-course-name">{{ $course->judul }}</div>
                                    <div class="bundle-course-price">{{ $course->formatted_price }}</div>
                                </div>
                                <div class="bundle-course-check"><i class="fas fa-check-circle"></i></div>
                            </label>
                            @empty
                            <div class="text-center py-5 text-muted"><p>Belum ada course berbayar aktif.</p></div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="cf-sidebar">

                {{-- Stats --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-chart-bar"></i> Statistik</h6>
                    <div class="cf-stats-grid">
                        <div class="cf-stat-box"><div class="cf-stat-val">{{ number_format($bundle->enrollment_count) }}</div><div class="cf-stat-lbl">Enrollment</div></div>
                        <div class="cf-stat-box"><div class="cf-stat-val">{{ $bundle->courses->count() }}</div><div class="cf-stat-lbl">Course</div></div>
                        <div class="cf-stat-box"><div class="cf-stat-val">{{ $bundle->discount_percent }}%</div><div class="cf-stat-lbl">Diskon</div></div>
                        <div class="cf-stat-box"><div class="cf-stat-val">{{ $bundle->created_at->format('d M') }}</div><div class="cf-stat-lbl">Dibuat</div></div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-toggle-on"></i> Status</h6>
                    <div class="cf-status-options">
                        <label class="cf-radio-card {{ old('status', $bundle->status ? '1' : '0') == '1' ? 'active' : '' }}" for="status_active">
                            <input type="radio" name="status" id="status_active" value="1" {{ old('status', $bundle->status ? '1' : '0') == '1' ? 'checked' : '' }} class="d-none" onchange="updateRadioCard()">
                            <div class="cf-radio-icon cf-radio-green"><i class="fas fa-eye"></i></div>
                            <div><div class="cf-radio-label">Aktif</div><div class="cf-radio-desc">Siswa dapat melihat</div></div>
                        </label>
                        <label class="cf-radio-card {{ old('status', $bundle->status ? '1' : '0') == '0' ? 'active' : '' }}" for="status_inactive">
                            <input type="radio" name="status" id="status_inactive" value="0" {{ old('status', $bundle->status ? '1' : '0') == '0' ? 'checked' : '' }} class="d-none" onchange="updateRadioCard()">
                            <div class="cf-radio-icon cf-radio-gray"><i class="fas fa-eye-slash"></i></div>
                            <div><div class="cf-radio-label">Draft</div><div class="cf-radio-desc">Tersembunyi</div></div>
                        </label>
                    </div>
                </div>

                {{-- Discount --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-percent"></i> Diskon Bundle</h6>
                    <div class="cf-field">
                        <label class="cf-label">Persentase Diskon</label>
                        <div class="discount-slider-wrap">
                            <input type="range" name="discount_percent" id="discountRange"
                                min="0" max="100" step="5" value="{{ old('discount_percent', $bundle->discount_percent) }}"
                                oninput="updateDiscount(this.value)">
                            <div class="discount-value-badge" id="discountBadge">{{ old('discount_percent', $bundle->discount_percent) }}%</div>
                        </div>
                    </div>
                    <div class="price-preview-card">
                        <div class="price-row"><span>Harga Normal</span><span id="prevNormal" class="price-normal">{{ $bundle->formatted_harga_normal }}</span></div>
                        <div class="price-row"><span>Harga Bundle</span><span id="prevBundle" class="price-saving fw-bold">{{ $bundle->formatted_harga_bundle }}</span></div>
                        <div class="price-row"><span>Hemat</span>
                            <span id="prevSavings" class="text-success fw-semibold">Rp {{ number_format((float)$bundle->savings, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Validity --}}
                <div class="cf-card">
                    <h6 class="cf-card-title"><i class="fas fa-calendar-alt"></i> Masa Berlaku</h6>
                    <div class="cf-field">
                        <label class="cf-label">Mulai</label>
                        <input type="datetime-local" name="valid_start" class="cf-input" value="{{ old('valid_start', $bundle->valid_start?->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="cf-field">
                        <label class="cf-label">Selesai</label>
                        <input type="datetime-local" name="valid_end" class="cf-input" value="{{ old('valid_end', $bundle->valid_end?->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="cf-card" style="border-color:#fecaca;">
                    <h6 class="cf-card-title" style="color:#991b1b;"><i class="fas fa-exclamation-triangle" style="color:#dc2626;"></i> Zona Berbahaya</h6>
                    <p style="font-size:13px;color:#6b7280;margin-bottom:14px;">Menghapus bundle tidak menghapus course di dalamnya.</p>
                    <button type="button" class="cf-btn-danger-full" onclick="document.getElementById('deleteModal').style.display='flex'">
                        <i class="fas fa-trash"></i> Hapus Bundle
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Delete Modal --}}
    <div class="ca-modal-backdrop" id="deleteModal" style="display:none;">
        <div class="ca-modal">
            <div class="ca-modal-icon"><i class="fas fa-trash-alt"></i></div>
            <h4 class="ca-modal-title">Hapus Bundle?</h4>
            <p class="ca-modal-text">"<strong>{{ $bundle->nama }}</strong>" akan dihapus permanen. Course di dalamnya tidak akan ikut terhapus.</p>
            <div class="ca-modal-actions">
                <button class="ca-btn-gray" onclick="document.getElementById('deleteModal').style.display='none'">Batal</button>
                <form action="{{ route('admin.bundles.destroy', $bundle->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="ca-btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .cf-wrap{padding:32px;}
    .cf-topbar{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;position:sticky;top:57px;background:rgba(248,250,252,0.95);backdrop-filter:blur(12px);padding:12px 32px;z-index:1030;border-bottom:1px solid #f1f5f9;margin:-32px -32px 24px -32px;}
    .cf-back-btn{width:38px;height:38px;border-radius:50%;border:1px solid #e5e7eb;background:white;display:flex;align-items:center;justify-content:center;color:#374151;text-decoration:none;transition:all 0.2s;}
    .cf-back-btn:hover{border-color:#5b21b6;color:#5b21b6;}
    .cf-topbar-title{font-size:18px;font-weight:700;color:#111827;margin:0;}
    .cf-btn-primary{display:inline-flex;align-items:center;gap:6px;padding:9px 20px;background:#5b21b6;color:white;border:none;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;transition:background 0.2s;}
    .cf-btn-primary:hover{background:#4c1d95;}
    .cf-btn-secondary{display:inline-flex;align-items:center;gap:6px;padding:9px 20px;background:white;color:#374151;border:1px solid #d1d5db;border-radius:8px;font-weight:600;font-size:14px;text-decoration:none;}
    .cf-alert-success{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 18px;color:#166534;font-size:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px;}
    .cf-alert-danger{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:14px 18px;color:#991b1b;font-size:14px;margin-bottom:20px;display:flex;gap:12px;}
    .cf-grid{display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;}
    @media(max-width:1024px){.cf-grid{grid-template-columns:1fr;}}
    .cf-section{background:white;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;margin-bottom:20px;}
    .cf-section-header{display:flex;align-items:center;gap:12px;padding:16px 20px;background:#f9fafb;border-bottom:1px solid #e5e7eb;}
    .cf-section-header i{color:#5b21b6;font-size:16px;}
    .cf-section-header h5{margin:0;font-size:15px;font-weight:600;color:#111827;}
    .cf-section-body{padding:20px;}
    .cf-field{margin-bottom:20px;} .cf-field:last-child{margin-bottom:0;}
    .cf-label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;}
    .cf-label.required::after{content:'*';color:#dc2626;margin-left:4px;}
    .cf-input{width:100%;padding:11px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;color:#111827;background:white;transition:all 0.2s;resize:vertical;}
    .cf-input:focus{outline:none;border-color:#5b21b6;box-shadow:0 0 0 3px rgba(91,33,182,0.1);}
    .cf-input.is-invalid{border-color:#dc2626;}
    .cf-error{font-size:12px;color:#dc2626;margin-top:6px;}
    .cf-upload-area{border:2px dashed #d1d5db;border-radius:12px;min-height:180px;display:flex;align-items:center;justify-content:center;cursor:pointer;background:#f9fafb;position:relative;overflow:hidden;transition:all 0.2s;}
    .cf-upload-area:hover{border-color:#5b21b6;background:#f5f3ff;}
    .cf-upload-content{text-align:center;padding:24px;}
    .cf-upload-icon{font-size:40px;color:#c4b5fd;margin-bottom:12px;}
    .cf-upload-text{font-size:14px;font-weight:600;color:#374151;margin-bottom:4px;}
    .cf-upload-hint{font-size:12px;color:#9ca3af;margin:0;}
    .cf-upload-preview{width:100%;height:100%;position:absolute;inset:0;}
    .cf-upload-preview img{width:100%;height:100%;object-fit:cover;}
    .cf-upload-overlay{position:absolute;inset:0;background:rgba(0,0,0,0.45);display:flex;align-items:center;justify-content:center;opacity:0;transition:0.2s;}
    .cf-upload-preview:hover .cf-upload-overlay{opacity:1;}
    .cf-btn-remove{padding:8px 20px;background:#dc2626;color:white;border:none;border-radius:8px;font-weight:600;cursor:pointer;}
    .bundle-search-wrap{position:relative;}
    .bundle-search-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#9ca3af;}
    .bundle-course-list{display:flex;flex-direction:column;gap:8px;max-height:420px;overflow-y:auto;padding-bottom:4px;}
    .bundle-course-item{display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #e5e7eb;border-radius:10px;cursor:pointer;transition:all 0.15s;position:relative;}
    .bundle-course-item:hover{border-color:#c4b5fd;background:#fafafa;}
    .bundle-course-item input[type=checkbox]{position:absolute;opacity:0;pointer-events:none;}
    .bundle-course-item:has(input:checked){border-color:#5b21b6;background:#f5f3ff;}
    .bundle-course-thumb{width:44px;height:44px;border-radius:8px;overflow:hidden;flex-shrink:0;}
    .bundle-course-thumb img{width:44px;height:44px;object-fit:cover;}
    .bundle-course-thumb-fallback{width:44px;height:44px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#7c3aed;}
    .bundle-course-info{flex:1;min-width:0;}
    .bundle-course-name{font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .bundle-course-price{font-size:12px;color:#6b7280;margin-top:2px;}
    .bundle-course-check{color:#5b21b6;font-size:18px;opacity:0;transition:opacity 0.15s;}
    .bundle-course-item:has(input:checked) .bundle-course-check{opacity:1;}
    .cf-card{background:white;border:1px solid #e5e7eb;border-radius:12px;padding:18px;margin-bottom:16px;}
    .cf-card-title{font-size:14px;font-weight:700;color:#111827;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
    .cf-card-title i{color:#5b21b6;}
    .cf-stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
    .cf-stat-box{background:#f9fafb;border-radius:8px;padding:12px;text-align:center;}
    .cf-stat-val{font-size:18px;font-weight:700;color:#111827;}
    .cf-stat-lbl{font-size:11px;color:#9ca3af;margin-top:2px;}
    .cf-status-options{display:flex;flex-direction:column;gap:8px;}
    .cf-radio-card{display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #e5e7eb;border-radius:8px;cursor:pointer;transition:all 0.15s;}
    .cf-radio-card.active{border-color:#5b21b6;background:#f5f3ff;}
    .cf-radio-card:hover:not(.active){border-color:#c4b5fd;}
    .cf-radio-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
    .cf-radio-green{background:#dcfce7;color:#16a34a;}
    .cf-radio-gray{background:#f3f4f6;color:#6b7280;}
    .cf-radio-label{font-size:13px;font-weight:600;color:#111827;}
    .cf-radio-desc{font-size:11px;color:#9ca3af;margin-top:1px;}
    .discount-slider-wrap{display:flex;align-items:center;gap:12px;}
    .discount-slider-wrap input[type=range]{flex:1;accent-color:#5b21b6;cursor:pointer;height:6px;}
    .discount-value-badge{background:#5b21b6;color:white;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:700;min-width:52px;text-align:center;}
    .price-preview-card{background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:14px;margin-top:14px;}
    .price-row{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:#374151;padding:4px 0;border-bottom:1px solid #f3f4f6;}
    .price-row:last-child{border-bottom:none;}
    .price-normal{text-decoration:line-through;color:#9ca3af;}
    .price-saving{color:#5b21b6;}
    .cf-btn-danger-full{width:100%;padding:10px;background:#fef2f2;color:#dc2626;border:1px solid #fecaca;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all 0.15s;}
    .cf-btn-danger-full:hover{background:#dc2626;color:white;}
    .ca-modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,0.4);backdrop-filter:blur(4px);z-index:9999;display:flex;align-items:center;justify-content:center;}
    .ca-modal{background:white;border-radius:20px;padding:36px 32px;max-width:420px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.2);}
    .ca-modal-icon{width:64px;height:64px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;color:#dc2626;margin:0 auto 20px;}
    .ca-modal-title{font-size:20px;font-weight:700;margin-bottom:12px;color:#111827;}
    .ca-modal-text{color:#6b7280;font-size:14px;margin-bottom:28px;line-height:1.6;}
    .ca-modal-actions{display:flex;gap:12px;justify-content:center;}
    .ca-btn-gray{padding:10px 24px;background:#f3f4f6;border:1px solid #e5e7eb;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;}
    .ca-btn-danger{padding:10px 24px;background:#dc2626;color:white;border:none;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;}
    .ca-btn-danger:hover{background:#b91c1c;}
    .ca-badge{display:inline-flex;align-items:center;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;}
    .ca-badge-purple{background:#ede9fe;color:#5b21b6;}
    .text-success{color:#16a34a!important;}
</style>
@endpush

@push('scripts')
<script>
function previewCover(e) {
    const file = e.target.files[0]; if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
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
    @if($bundle->cover_image)
    document.getElementById('existingPreviewWrap').style.display = 'block';
    @else
    document.getElementById('uploadContent').classList.remove('d-none');
    @endif
}
const ua = document.getElementById('uploadArea');
['dragover','dragleave','drop'].forEach(ev => ua?.addEventListener(ev, e => {
    e.preventDefault();
    if (ev==='dragover') ua.style.borderColor='#5b21b6';
    if (ev==='dragleave') ua.style.borderColor='';
    if (ev==='drop') { ua.style.borderColor=''; document.getElementById('coverInput').files=e.dataTransfer.files; previewCover({target:{files:e.dataTransfer.files}}); }
}));
function updateRadioCard() {
    document.querySelectorAll('.cf-radio-card').forEach(c => c.classList.toggle('active', c.querySelector('input').checked));
}
document.getElementById('courseSearch')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.bundle-course-item').forEach(el => {
        el.style.display = el.querySelector('.bundle-course-name').textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
function onCourseToggle() {
    const checked = document.querySelectorAll('input[name="course_ids[]"]:checked');
    document.getElementById('selectedCount').textContent = checked.length + ' dipilih';
    recalcPreview();
}
function updateDiscount(v) {
    document.getElementById('discountBadge').textContent = v + '%';
    recalcPreview();
}
function recalcPreview() {
    const ids = Array.from(document.querySelectorAll('input[name="course_ids[]"]:checked')).map(el => el.value);
    const discount = document.getElementById('discountRange').value;
    fetch('{{ route("admin.bundles.preview-price") }}', {
        method:'POST',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json','Accept':'application/json'},
        body:JSON.stringify({course_ids:ids,discount_percent:discount})
    }).then(r=>r.json()).then(d=>{
        document.getElementById('prevNormal').textContent = d.formatted_normal;
        document.getElementById('prevBundle').textContent = d.formatted_bundle;
        document.getElementById('prevSavings').textContent = d.formatted_savings;
    });
}
document.getElementById('deleteModal')?.addEventListener('click', function(e){ if(e.target===this) this.style.display='none'; });
onCourseToggle();
</script>
@endpush
