@extends('layouts.forms')

@section('title', 'Edit Soal - Google Forms Style')

@section('back_url', route('admin.tugas.edit', $sesi->tugas_id))

@section('header_title', $sesi->tugas->judul)

@push('styles')
    <style>
        /* UTBK Preview Overlay */
        .utbk-preview {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s;
            opacity: 1;
            transition: opacity 0.3s;
        }

        /* UTBK Container */
        .utbk-container {
            width: 95%;
            max-width: 1400px;
            height: 95vh;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        /* Header */
        .utbk-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: #673ab7;
            color: white;
        }

        .header-left h5 {
            margin: 0;
            font-weight: 600;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .question-counter {
            font-weight: 600;
            font-size: 14px;
        }

        .btn-close-preview {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-close-preview:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Main Content */
        .utbk-content {
            flex: 1;
            display: flex;
            overflow: hidden;
        }

        /* Question Navigator Sidebar */
        .question-navigator {
            width: 250px;
            background: #f5f5f5;
            padding: 20px;
            overflow-y: auto;
            border-right: 1px solid #e0e0e0;
        }

        .nav-title {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nav-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }

        .question-nav-item {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }

        .question-nav-item:hover {
            border-color: #673ab7;
            color: #673ab7;
        }

        .question-nav-item.active {
            background: #673ab7;
            border-color: #673ab7;
            color: white;
        }

        .question-nav-item.answered {
            background: #e8f5e9;
            border-color: #4caf50;
            color: #2e7d32;
        }

        .question-nav-item.answered.active {
            background: #673ab7;
            border-color: #673ab7;
            color: white;
        }

        .answered-counter {
            padding: 4px 12px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Question Area */
        .question-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            padding: 24px;
        }

        .question-card {
            background: white;
            flex: 1;
        }

        .question-number {
            font-size: 16px;
            font-weight: 700;
            color: #673ab7;
            margin-bottom: 16px;
        }

        .question-image {
            max-width: 600px;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .question-text {
            font-size: 18px;
            line-height: 1.6;
            color: #333;
            margin-bottom: 24px;
        }

        /* Answers Container */
        .answers-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .answer-option {
            display: flex;
            align-items: stretch;
        }

        .answer-radio {
            display: none;
        }

        .answer-label {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            background: white;
        }

        .answer-label:hover {
            border-color: #673ab7;
            background: #f3f0ff;
        }

        .answer-radio:checked+.answer-label {
            border-color: #673ab7;
            background: #ede7f6;
        }

        .answer-letter {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }

        .answer-radio:checked+.answer-label .answer-letter {
            background: #673ab7;
            color: white;
        }

        .answer-text {
            font-size: 16px;
            line-height: 1.5;
            color: #333;
        }

        /* Preview Navigation */
        .preview-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 2px solid #f0f0f0;
        }

        .btn-nav {
            padding: 12px 32px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-prev {
            background: #f5f5f5;
            color: #333;
        }

        .btn-prev:hover:not(:disabled) {
            background: #e0e0e0;
        }

        .btn-next {
            background: #673ab7;
            color: white;
        }

        .btn-next:hover:not(:disabled) {
            background: #5e35b1;
        }

        .btn-nav:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .utbk-content {
                flex-direction: column;
            }

            .question-navigator {
                width: 100%;
                max-height: 150px;
            }

            .nav-grid {
                grid-template-columns: repeat(10, 1fr);
            }

            .question-area {
                flex: 1;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Sidebar -->
    <div class="questions-sidebar">
        <div class="sidebar-header">
            <h6>QUESTION ({{ $sesi->jumlah_soal }})</h6>
            <button class="btn btn-sm btn-light" title="Buat Soal Baru"
                onclick="window.location='{{ route('admin.soal.create', ['sesi_id' => $sesi->id]) }}'">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <div class="questions-list">
            @foreach($sesi->soal as $item)
                <div class="question-item {{ $item->id == $soal->id ? 'active' : '' }}"
                    data-url="{{ route('admin.soal.edit', $item->id) }}"
                    onclick="window.location=this.dataset.url">
                    <div class="question-number">{{ $item->urutan }}. {{ Str::limit(strip_tags($item->konten), 30) }}</div>
                    <div class="question-type">
                        @php
                            if ($item->tipe === 'essay') {
                                echo '<i class="fas fa-pen-alt"></i> Essay';
                            } else {
                                $correctCount = $item->jawaban->where('is_correct', true)->count();
                                $hasImage = $item->jawaban->where('image_path', '!=', null)->count() > 0;

                                if ($hasImage) {
                                    echo '<i class="fas fa-image"></i> Answer with image';
                                } elseif ($correctCount > 1) {
                                    echo '<i class="fas fa-check-square"></i> Multiple answer';
                                } else {
                                    echo '<i class="fas fa-check-circle"></i> Multiple choice';
                                }
                            }
                        @endphp
                    </div>
                </div>
            @endforeach
        </div>

        <div class="sidebar-footer mt-auto p-3 bg-light rounded">
            <a href="{{ route('admin.tugas.edit', $sesi->tugas_id) }}" class="btn btn-sm btn-secondary w-100 mb-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Tugas
            </a>
            <div class="small">
                <i class="fas fa-clipboard-check me-2"></i> Result Screen
            </div>
            <div class="text-muted" style="font-size: 11px;">Set your Passed/Failed message</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.soal.update', $soal->id) }}" method="POST" id="soalForm"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="is_required" id="isRequiredInput" value="1">

            <!-- Question Card -->
            <div class="question-card">
                <div class="question-header">
                    <div style="flex: 1;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="fas fa-check-circle" id="tipeIconEdit"></i>
                            <select name="tipe" id="tipeSelectEdit" class="form-select form-select-sm" style="width: auto;" onchange="switchTipeSoalEdit(this.value)">
                                <option value="pilihan_ganda" {{ $soal->tipe == 'pilihan_ganda' ? 'selected' : '' }}>Multiple choice</option>
                                <option value="essay" {{ $soal->tipe == 'essay' ? 'selected' : '' }}>Essay</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <strong>Question {{ $soal->urutan }}</strong>
                        </div>

                        <textarea name="konten" class="question-title-input"
                            placeholder="What does UI stand for in the context of design?" rows="2"
                            required>{{ strip_tags($soal->konten) }}</textarea>

                        {{-- Description field (hidden by default) --}}
                        <div id="descriptionWrapper" style="display:none; margin-top:8px;">
                            <textarea name="deskripsi" class="question-title-input" rows="2"
                                id="deskripsiInput"
                                placeholder="Tambahkan deskripsi atau petunjuk pengerjaan soal..."
                                style="font-size:13px; color:#64748b;">{{ strip_tags($soal->deskripsi ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        {{-- ── Required Toggle ── --}}
                        <div class="form-check form-switch mb-0" title="Soal wajib dijawab oleh peserta">
                            <input class="form-check-input" type="checkbox"
                                id="requiredToggle"
                                onchange="toggleRequired(this.checked)"
                                {{ ($soal->is_required ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="requiredToggle">Required</label>
                        </div>
                        {{-- Optional badge (muncul saat Required OFF) --}}
                        <span id="optionalBadge" class="badge bg-secondary" style="display:none; font-size:11px;">Optional</span>

                        {{-- ── Three-dot Dropdown ── --}}
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-light"
                                id="soalOptionsBtn"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                title="Opsi Soal">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:220px;">
                                <li><h6 class="dropdown-header"><i class="fas fa-cog me-1"></i>Opsi Soal</h6></li>

                                {{-- 1. Tambah Deskripsi --}}
                                <li>
                                    <button type="button" class="dropdown-item" onclick="toggleDescription()">
                                        <i class="fas fa-align-left me-2 text-primary"></i>
                                        <span id="descBtnLabel">Tambah Deskripsi</span>
                                        <small class="d-block text-muted" style="padding-left:24px;">Petunjuk atau keterangan soal</small>
                                    </button>
                                </li>

                                {{-- 2. Duplikat Soal --}}
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('admin.soal.create', ['sesi_id' => $sesi->id]) }}"
                                        title="Buat soal baru di sesi yang sama">
                                        <i class="fas fa-copy me-2 text-success"></i>
                                        Duplikat / Tambah Soal Baru
                                        <small class="d-block text-muted" style="padding-left:24px;">Buka form soal baru</small>
                                    </a>
                                </li>

                                {{-- 3. Acak Urutan Jawaban --}}
                                <li>
                                    <button type="button" class="dropdown-item" onclick="shuffleAnswers()">
                                        <i class="fas fa-random me-2 text-warning"></i>
                                        Acak Urutan Jawaban
                                        <small class="d-block text-muted" style="padding-left:24px;">Shuffle opsi jawaban di form</small>
                                    </button>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                {{-- 4. Hapus Soal --}}
                                <li>
                                    <button type="button" class="dropdown-item text-danger" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>
                                        Hapus Soal Ini
                                        <small class="d-block" style="padding-left:24px; color:#fca5a5;">Tindakan tidak bisa dibatalkan</small>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Question Image (optional) -->
                <div class="mb-3 position-relative">
                    <input type="file" id="questionImageInput" name="question_image" accept="image/*" style="display: none;"
                        onchange="previewQuestionImage(event)">

                    <div id="imageUploadArea"
                        class="bg-light rounded p-4 text-center"
                        style="border: 2px dashed #dadce0; cursor: pointer; {{ $soal->image_path ? 'display:none;' : '' }}"
                        onclick="document.getElementById('questionImageInput').click()">
                        <i class="fas fa-image fa-2x text-muted mb-2"></i>
                        <p class="text-muted small mb-0">Click to add image</p>
                    </div>

                    <div id="imagePreviewContainer" style="{{ $soal->image_path ? '' : 'display:none;' }}">
                        <div class="position-relative">
                            @php
                                $imgUrl = $soal->image_path
                                    ? asset('storage/' . $soal->image_path)
                                    : '';
                            @endphp
                            <img id="questionImagePreview"
                                 src="{{ $imgUrl }}"
                                 onload="this.style.display='block';"
                                 onerror="this.style.display='none'; document.getElementById('imageUploadArea').style.display=''; document.getElementById('imagePreviewContainer').style.display='none';"
                                 style="max-width: 100%; max-height: 400px; border-radius: 8px; display: {{ $soal->image_path ? 'block' : 'none' }}; object-fit: contain;">
                            <button type="button" onclick="removeQuestionImage()"
                                class="btn btn-sm btn-danger position-absolute" style="top: 10px; right: 10px;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Answer Type Selector -->
                <div class="mb-3" id="answerTypeWrapperEdit">
                    <label class="form-label fw-bold">Answer Type</label>
                    <select id="answerTypeSelector" class="form-select" onchange="switchAnswerType(this.value)">
                        @php
                            $correctCount = $soal->jawaban->where('is_correct', true)->count();
                            $hasImages = $soal->jawaban->whereNotNull('image_path')->count() > 0;
                            $currentType = $hasImages ? 'image' : ($correctCount > 1 ? 'multiple' : 'single');
                        @endphp
                        <option value="single" {{ $currentType == 'single' ? 'selected' : '' }}>Multiple Choice (A, B, C, D)</option>
                            <option value="multiple" {{ $currentType == 'multiple' ? 'selected' : '' }}>Multiple Answer (Checkbox)</option>
                            <option value="image" {{ $currentType == 'image' ? 'selected' : '' }}>Answer with Image</option>
                        </select>
                    </div>

            
            <!-- SINGLE Answer Area - One source of truth -->
            <div id="answersArea" class="answers-grid mb-3">
                @foreach($soal->jawaban as $index => $jawaban)
                @php
                    $letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
                    $letter = $letters[$index] ?? ($index + 1);
                @endphp
                <div class="option-item" id="option_{{ $index }}" data-index="{{ $index }}">
                    <div class="d-flex align-items-center gap-2 w-100">
                        <div class="drag-handle">
                            <i class="fas fa-grip-vertical"></i>
                        </div>
                        
                        <!-- Letter Label (A, B, C, D) - shown for non-image types -->
                        <div class="answer-letter-label" style="width: 32px; height: 32px; border-radius: 50%; background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: #666; flex-shrink: 0; border: 2px solid #ddd; margin-right: 8px;">
                            {{ $letter }}
                        </div>
                        
                        <!-- Checkbox/Radio (dynamically switched) -->
                        <div class="form-check">
                            <input class="form-check-input answer-selector" 
                                   type="{{ $currentType == 'multiple' ? 'checkbox' : 'radio' }}" 
                                   name="{{ $currentType == 'multiple' ? 'answer_selected[]' : 'answer_selected' }}"
                                   id="answer_{{ $index }}"
                                   data-index="{{ $index }}"
                                   {{ $jawaban->is_correct ? 'checked' : '' }}
                                   onchange="updateCorrect(this.dataset.index, this.checked, this.type)">
                        </div>
                        
                        <!-- Image upload (shown only for image type) -->
                        <div class="answer-image-wrapper" style="display: {{ $currentType == 'image' ? 'block' : 'none' }};">
                            @if($jawaban->image_path)
                            <div class="mb-2">
                                <img src="{{ $jawaban->image_url }}" class="answer-preview-img" loading="lazy" decoding="async" style="max-width: 150px; border-radius: 8px;">
                            </div>
                            @endif
                            <input type="file" class="form-control form-control-sm mb-2" 
                                   name="jawaban[{{ $index }}][image]" 
                                   accept="image/*">
                            <!-- Hidden input to keep old image reference -->
                            <input type="hidden" name="jawaban[{{ $index }}][old_image]" value="{{ $jawaban->image_path }}">
                            <input type="hidden" name="jawaban[{{ $index }}][id]" value="{{ $jawaban->id }}">
                        </div>
                        
                        <!-- Answer text -->
                        <textarea class="option-input" 
                               name="jawaban[{{ $index }}][konten]" 
                               placeholder="Option {{ $index + 1 }}" 
                               required rows="1" oninput="autoExpand(this)">{{ $jawaban->konten }}</textarea>
                        
                        <!-- Hidden input for is_correct -->
                        <input type="hidden" 
                               name="jawaban[{{ $index }}][is_correct]" 
                               value="{{ $jawaban->is_correct ? '1' : '0' }}" 
                               id="correct_{{ $index }}"
                               class="is-correct-input">
                        
                        <!-- Delete button -->
                        <div class="delete-option" onclick="removeOption(this.closest('.option-item').dataset.index)">
                            <i class="fas fa-trash"></i>
                        </div>
                    </div>
                    <!-- Per-Option Pembahasan (Only for single Choice) -->
                    <div class="per-option-pembahasan w-100 mt-2 ps-5 pe-2" style="display: {{ $currentType == 'single' ? 'block' : 'none' }}">
                        <label class="small text-muted fw-bold mb-1"><i class="fas fa-bullhorn text-info"></i> Deskripsi/Pembahasan Opsi {{ $letter }}:</label>
                        <textarea name="jawaban[{{ $index }}][pembahasan]" class="summernote-option">{{ $jawaban->pembahasan }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>

            <div id="addAnswerBtnWrapperEdit">
                <button type="button" class="add-option-btn" onclick="addOption()">
                    <i class="fas fa-plus me-2"></i>Add answers
                </button>
            </div>

            <!-- Pembahasan Area -->
            <div class="mb-3 mt-4 pt-3 border-top" id="globalPembahasanWrapper" style="display: {{ $soal->tipe == 'essay' || $currentType == 'multiple' || $currentType == 'image' ? 'block' : 'none' }}">
                <label class="form-label fw-bold d-flex align-items-center gap-2" id="globalPembahasanLabel">
                    <i class="fas fa-lightbulb text-warning"></i> 
                    {{ $soal->tipe == 'essay' ? 'Panduan Penilaian & Kriteria Jawaban' : 'Pembahasan Soal' }}
                    <span class="badge bg-light text-dark border fw-normal" style="font-size: 11px;">Opsional</span>
                </label>
                <p class="text-muted small mb-2" id="globalPembahasanDesc">
                    {{ $soal->tipe == 'essay' ? 'Jelaskan kriteria jawaban yang diharapkan atau rubrik penilaian untuk essay ini.' : 'Penjelasan mengenai kombinasi jawaban yang benar.' }}
                </p>
                <textarea id="pembahasanEditor" name="pembahasan" class="form-control">{{ old('pembahasan', $soal->pembahasan) }}</textarea>
            </div>

            {{-- Essay answer area (hidden by default) --}}
            <div id="essayAreaEdit" style="display: {{ $soal->tipe == 'essay' ? 'block' : 'none' }}; margin-bottom: 20px;">
                <div class="p-3 rounded" style="background: #f8fafc; border: 1.5px dashed #94a3b8;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fas fa-pen-alt text-muted"></i>
                        <span class="text-muted small fw-semibold">Area Jawaban Essay</span>
                    </div>
                    <p class="text-muted small mb-0">
                        Soal bertipe essay tidak memerlukan opsi jawaban. Peserta akan mengetikkan jawaban secara bebas.
                    </p>
                    <textarea name="kunci_essay" class="form-control mt-3" rows="3"
                        placeholder="(Opsional) Kunci jawaban / rubrik penilaian untuk referensi pengajar..."
                        style="font-size: 13px; resize: vertical;">{{ $soal->kunci_essay }}</textarea>
                </div>
            </div>

            <!-- Settings -->
            <div class="question-settings">
                <div class="setting-item">
                    <label class="setting-label">Randomize Order</label>
                    <select class="setting-input">
                        <option>Keep choices in current order</option>
                        <option>Randomize</option>
                    </select>
                </div>
                
                <div class="setting-item">
                    <label class="setting-label">Estimation time</label>
                    <input type="number" class="setting-input" name="estimation_time" 
                        value="10" style="width: 80px;"> Mins
                </div>
                
                <div class="setting-item">
                    <label class="setting-label">Mark as point</label>
                    <input type="number" class="setting-input" name="poin" 
                        value="{{ $soal->poin }}" style="width: 80px;"> Points
                    <i class="fas fa-star text-warning ms-2"></i>
                </div>
            </div>
        </div>

                <!-- Submit Button -->
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary px-5" id="btnSaveChanges" onclick="submitEditForm()">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

{{-- Hidden form for delete --}}
<form id="deleteForm" action="{{ route('admin.soal.destroy', $soal->id) }}" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Hapus Soal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus soal ini?</p>
                <div class="p-3 bg-light rounded">
                    <strong>Soal {{ $soal->urutan }}:</strong>
                    {{ Str::limit(strip_tags($soal->konten), 80) }}
                </div>
                <p class="text-danger mt-2 mb-0 small"><i class="fas fa-warning me-1"></i>Semua jawaban/opsi soal ini juga akan ikut terhapus.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('deleteForm').submit()">
                    <i class="fas fa-trash me-1"></i>Ya, Hapus Soal
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script type="application/json" id="sesiSoalData">{!! json_encode($sesi->soal->toArray(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/json" id="previewMetaData">{!! json_encode(['soalId' => $soal->id, 'currentIndex' => $soal->urutan - 1, 'optionCount' => $soal->jawaban->count(), 'imageBaseUrl' => asset('storage')], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>
    <script>
        const previewMeta = JSON.parse(document.getElementById('previewMetaData').textContent || '{}');
        let optionCount = Number(previewMeta.optionCount || 0);

        /* ── Auto Expand Textarea ── */
        function autoExpand(field) {
            field.style.height = 'inherit';
            field.style.height = field.scrollHeight + 'px';
        }
        
        // expand already filled textareas on load
        $(document).ready(function() {
            $('.option-input').each(function() {
                autoExpand(this);
            });
        });

        /* ── Switch Tipe Soal (Admin Edit) ── */
        function switchTipeSoalEdit(tipe) {
            const answersArea        = document.getElementById('answersArea');
            const essayArea          = document.getElementById('essayAreaEdit');
            const answerTypeWrapper  = document.getElementById('answerTypeWrapperEdit');
            const addBtnWrapper      = document.getElementById('addAnswerBtnWrapperEdit');
            const tipeIcon           = document.getElementById('tipeIconEdit');

            if (tipe === 'essay') {
                if (answersArea) { answersArea.style.transition = 'opacity 0.25s'; answersArea.style.opacity = '0'; setTimeout(() => { answersArea.style.display = 'none'; answersArea.style.opacity = '1'; }, 250); }
                if (answerTypeWrapper) { answerTypeWrapper.style.display = 'none'; }
                if (addBtnWrapper) { addBtnWrapper.style.display = 'none'; }
                if (essayArea) {
                    essayArea.style.display = 'block';
                    essayArea.style.opacity = '0';
                    essayArea.style.transition = 'opacity 0.25s';
                    setTimeout(() => { essayArea.style.opacity = '1'; }, 10);
                }
                document.querySelectorAll('#answersArea input.option-input').forEach(i => i.removeAttribute('required'));
                if (tipeIcon) tipeIcon.className = 'fas fa-pen-alt';
            } else {
                if (essayArea) { essayArea.style.transition = 'opacity 0.25s'; essayArea.style.opacity = '0'; setTimeout(() => { essayArea.style.display = 'none'; essayArea.style.opacity = '1'; }, 250); }
                if (answersArea) {
                    answersArea.style.display = 'block';
                    answersArea.style.opacity = '0';
                    answersArea.style.transition = 'opacity 0.25s';
                    setTimeout(() => { answersArea.style.opacity = '1'; }, 10);
                }
                if (answerTypeWrapper) { answerTypeWrapper.style.display = 'block'; }
                if (addBtnWrapper) { addBtnWrapper.style.display = 'block'; }
                document.querySelectorAll('#answersArea input.option-input').forEach(i => i.setAttribute('required', ''));
                if (tipeIcon) tipeIcon.className = 'fas fa-check-circle';

                // Restore Pembahasan Layout depending on answerTypeSelector
                const ansType = document.getElementById('answerTypeSelector')?.value || 'single';
                if (ansType === 'multiple' || ansType === 'image') {
                     const gWrapper = document.getElementById('globalPembahasanWrapper');
                     const gLabel = document.getElementById('globalPembahasanLabel');
                     const gDesc = document.getElementById('globalPembahasanDesc');
                     if (gWrapper) gWrapper.style.display = 'block';
                     if (gLabel) gLabel.innerHTML = '<i class="fas fa-lightbulb text-warning"></i> Pembahasan Soal';
                     if (gDesc) gDesc.innerHTML = 'Penjelasan mengenai kombinasi jawaban yang benar.';
                     document.querySelectorAll('.per-option-pembahasan').forEach(el => el.style.display = 'none');
                } else {
                     const gWrapper = document.getElementById('globalPembahasanWrapper');
                     if (gWrapper) gWrapper.style.display = 'none';
                     document.querySelectorAll('.per-option-pembahasan').forEach(el => el.style.display = 'block');
                }
            }
            console.log('[switchTipeSoalEdit] switched to:', tipe);
        }

        /* ── Init ── */
        document.addEventListener('DOMContentLoaded', function() {
            const tipeEl = document.getElementById('tipeSelectEdit');
            if (tipeEl) switchTipeSoalEdit(tipeEl.value);

            // Initialize Summernote
            $('#pembahasanEditor').summernote({
                placeholder: 'Tuliskan deskripsi/pembahasan secara mendetail (bisa format teks, list)...',
                tabsize: 2,
                height: 150,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
            initOptionSummernote();
        });

        function initOptionSummernote() {
            $('.summernote-option').each(function() {
                if (!$(this).data('summernote')) {
                    $(this).summernote({
                        placeholder: 'Tuliskan pembahasan kenapa opsi ini benar/salah...',
                        tabsize: 2, height: 90,
                        toolbar: [['style', ['bold', 'italic', 'clear']]]
                    });
                }
            });
        }

        // Switch answer type (single/multiple/image)
        function switchAnswerType(type) {
            console.log('Switching to answer type:', type);

            const selectors = document.querySelectorAll('.answer-selector');
            const imageWrappers = document.querySelectorAll('.answer-image-wrapper');

            selectors.forEach((input, index) => {
                const hiddenInput = document.getElementById('correct_' + index);
                const wasChecked = input.checked;

                // Switch input type
                if (type === 'multiple') {
                    input.type = 'checkbox';
                    input.name = 'answer_selected[]';
                    input.checked = wasChecked;
                } else {
                    input.type = 'radio';
                    input.name = 'answer_selected';
                    // For radio, only keep first checked one
                    if (type === 'single' || type === 'image') {
                        if (index > 0 && wasChecked) {
                            input.checked = false;
                            if (hiddenInput) {
                                hiddenInput.value = '0';
                            }
                        }
                    }
                }

                console.log(`Answer ${index}: type=${input.type}, checked=${input.checked}`);
            });

            // Show/hide image upload fields
            imageWrappers.forEach(wrapper => {
                wrapper.style.display = type === 'image' ? 'block' : 'none';
            });

            // Handle Pembahasan layout visibility
            if (type === 'multiple' || type === 'image') {
                const gWrapper = document.getElementById('globalPembahasanWrapper');
                const gLabel = document.getElementById('globalPembahasanLabel');
                const gDesc = document.getElementById('globalPembahasanDesc');
                if (gWrapper) gWrapper.style.display = 'block';
                if (gLabel) gLabel.innerHTML = '<i class="fas fa-lightbulb text-warning"></i> Pembahasan Soal';
                if (gDesc) gDesc.innerHTML = 'Penjelasan mengenai kombinasi jawaban yang benar.';
                document.querySelectorAll('.per-option-pembahasan').forEach(el => el.style.display = 'none');
            } else { // single
                const gWrapper = document.getElementById('globalPembahasanWrapper');
                if (gWrapper) gWrapper.style.display = 'none';
                document.querySelectorAll('.per-option-pembahasan').forEach(el => el.style.display = 'block');
            }
        }

        // Update is_correct hidden input when checkbox/radio changes
        function updateCorrect(index, isChecked, inputType) {
            const hiddenInput = document.getElementById('correct_' + index);

            console.log('updateCorrect called - index:', index, 'checked:', isChecked, 'type:', inputType);

            if (hiddenInput) {
                if (inputType === 'radio') {
                    // For radio: first uncheck all, then check only selected
                    document.querySelectorAll('.is-correct-input').forEach(input => {
                        input.value = '0';
                    });
                    hiddenInput.value = isChecked ? '1' : '0';
                } else {
                    // For checkbox: just toggle this one
                    hiddenInput.value = isChecked ? '1' : '0';
                }

                console.log('Set hidden input correct_' + index + ' to:', hiddenInput.value);
            } else {
                console.error('Hidden input not found for index:', index);
            }
        }

        function addOption() {
            const currentType = document.getElementById('answerTypeSelector').value;
            const inputType = currentType === 'multiple' ? 'checkbox' : 'radio';
            const inputName = currentType === 'multiple' ? 'answer_selected[]' : 'answer_selected';
            const letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
            
            const idx = ++optionCount; // Increment optionCount and use it as idx
            const area = document.getElementById('answersArea');
            area.insertAdjacentHTML('beforeend', `
            <div class="option-item" id="option_${idx}" data-index="${idx}">
                <div class="d-flex align-items-center gap-2 w-100">
                    <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                    <div class="answer-letter-label" style="width: 32px; height: 32px; border-radius: 50%; background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: #666; flex-shrink: 0; border: 2px solid #ddd; margin-right: 8px;">
                        ${letters[idx] || (idx+1)}
                    </div>
                    <div class="form-check">
                        <input class="form-check-input answer-selector" 
                               type="${inputType}" 
                               name="${inputName}" 
                               id="answer_${idx}" 
                               data-index="${idx}"
                               onchange="updateCorrect(${idx}, this.checked, this.type)">
                    </div>
                    <div class="answer-image-wrapper" style="display: ${currentType === 'image' ? 'block' : 'none'};">
                        <input type="file" class="form-control form-control-sm mb-2" name="jawaban[${idx}][image]" accept="image/*">
                    </div>
                    <textarea class="option-input" name="jawaban[${idx}][konten]" placeholder="Option ${idx + 1}" required rows="1" oninput="autoExpand(this)"></textarea>
                    <input type="hidden" name="jawaban[${idx}][is_correct]" value="0" id="correct_${idx}" class="is-correct-input">
                    <div class="delete-option" onclick="removeOption(${idx})"><i class="fas fa-trash"></i></div>
                </div>
                <div class="per-option-pembahasan w-100 mt-2 ps-5 pe-2" style="display: ${currentType === 'single' ? 'block' : 'none'}">
                    <label class="small text-muted fw-bold mb-1"><i class="fas fa-bullhorn text-info"></i> Deskripsi/Pembahasan Opsi ${letters[idx] || (idx + 1)}:</label>
                    <textarea name="jawaban[${idx}][pembahasan]" class="summernote-option"></textarea>
                </div>
            </div>`);
            initOptionSummernote();
        }

    function removeOption(id) {
        const option = document.getElementById('option_' + id);
        if(option && document.querySelectorAll('#answersArea .option-item').length > 2) {
            option.remove();
        } else {
            alert('Minimal harus ada 2 opsi jawaban!');
        }
    }


        function setCorrect(id) {
            // Legacy function - now handled by updateCorrect
            // Keep for backward compatibility
            document.querySelectorAll('[id^="correct_"]').forEach(input => {
                input.value = '0';
            });

            const correctInput = document.getElementById('correct_' + id);
            if(correctInput) {
                correctInput.value = '1';
            }
        }

        // UTBK-style Preview function
        let currentQuestionIndex = 0;
        let allQuestions = [];
        let userAnswers = {}; // Store user answers

        function openPreview() {
            // BUGFIX: Reset allQuestions first so stale data from previous preview never persists
            allQuestions = [];
            userAnswers = {};

            let sesiSoal;
            try {
                sesiSoal = JSON.parse(document.getElementById('sesiSoalData').textContent);
            } catch (e) {
                console.error('[openPreview] JSON parse failed:', e);
                alert('Gagal membuka preview: data soal tidak valid. Coba refresh halaman.');
                return;
            }

            const currentSoalId = Number(previewMeta.soalId || 0);

            allQuestions = sesiSoal.map((soal) => {
                // Soal yang sedang diedit → baca dari form (live data)
                if (soal.id === currentSoalId) {
                    const answerType = document.getElementById('answerTypeSelector').value;
                    const isMultiple = answerType === 'multiple';

                    const answersFromForm = [];
                    document.querySelectorAll('#answersArea .option-item').forEach((item) => {
                        const kontenInput = item.querySelector('input[name^="jawaban"][name$="[konten]"]');
                        const correctInput = item.querySelector('input[name^="jawaban"][name$="[is_correct]"]');
                        if (kontenInput && correctInput) {
                            answersFromForm.push({
                                konten: kontenInput.value,
                                is_correct: correctInput.value === '1',
                                image_path: null
                            });
                        }
                    });

                    return {
                        id: soal.id,
                        urutan: soal.urutan,
                        konten: document.querySelector('textarea[name="konten"]')?.value || soal.konten,
                        image_path: soal.image_path || null,
                        jawaban: answersFromForm,
                        isMultipleAnswer: isMultiple,
                    };
                }

                // Soal lain → pakai data dari DB
                const correctCount = soal.jawaban ? soal.jawaban.filter(j => j.is_correct).length : 0;
                return {
                    id: soal.id,
                    urutan: soal.urutan,
                    konten: soal.konten,
                    image_path: soal.image_path || null,
                    jawaban: soal.jawaban || [],
                    isMultipleAnswer: correctCount > 1,
                };
            });

            currentQuestionIndex = Number(previewMeta.currentIndex || 0);

            renderPreview();
        }

        function renderPreview() {
            const currentQuestion = allQuestions[currentQuestionIndex];

            // Check if preview already exists
            const existingPreview = document.querySelector('.utbk-preview');

            if (existingPreview) {
                // Just update the content without re-rendering
                updatePreviewContent();
                return;
            }

            // Question navigator (initial render)
            let navigatorHtml = '';
            allQuestions.forEach((q, index) => {
                const isAnswered = userAnswers[index] !== undefined;
                const classes = [
                    'question-nav-item',
                    index === currentQuestionIndex ? 'active' : '',
                    isAnswered ? 'answered' : ''
                ].filter(Boolean).join(' ');

                navigatorHtml += `
                    <div class="${classes}" 
                         onclick="jumpToQuestion(${index})"
                         data-question-index="${index}">
                        ${q.urutan}
                    </div>
                `;
            });

            // Answer options with saved answer - RESPECT isMultipleAnswer
            let answersHtml = '';
            const savedAnswer = userAnswers[currentQuestionIndex];
            const inputType = currentQuestion.isMultipleAnswer ? 'checkbox' : 'radio';

            console.log('Initial render - inputType:', inputType);

            currentQuestion.jawaban.forEach((jawaban, index) => {
                const label = String.fromCharCode(65 + index);

                let isChecked = '';
                if (inputType === 'checkbox') {
                    isChecked = savedAnswer && savedAnswer.includes(index) ? 'checked' : '';
                } else {
                    isChecked = savedAnswer === index ? 'checked' : '';
                }

                answersHtml += `
                    <div class="answer-option">
                        <input type="${inputType}" 
                               name="preview_answer${inputType === 'checkbox' ? '[]' : ''}" 
                               id="ans_${index}" 
                               class="answer-radio" 
                               ${isChecked}
                               onchange="saveAnswer(${index}, '${inputType}')">
                        <label for="ans_${index}" class="answer-label">
                            <span class="answer-letter">${label}</span>
                            <span class="answer-text">${jawaban.konten}</span>
                        </label>
                    </div>
                `;
            });

            const hasImage = currentQuestion.image_path;
            const imageUrl = hasImage && previewMeta.imageBaseUrl ? previewMeta.imageBaseUrl + '/' + currentQuestion.image_path : '';

            const previewHtml = `
                <div class="utbk-preview" onclick="if(event.target === this) closePreview()">
                    <div class="utbk-container">
                        <!-- Header -->
                        <div class="utbk-header">
                            <div class="header-left">
                                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Preview Tryout</h5>
                            </div>
                            <div class="header-right">
                                <span class="question-counter">Question ${currentQuestionIndex + 1} of ${allQuestions.length}</span>
                                <span class="answered-counter">${Object.keys(userAnswers).length} Answered</span>
                                <button onclick="closePreview()" class="btn-close-preview">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="utbk-content">
                            <!-- Question Navigator Sidebar -->
                            <div class="question-navigator">
                                <h6 class="nav-title">QUESTION NAVIGATOR</h6>
                                <div class="nav-grid" id="navGrid">
                                    ${navigatorHtml}
                                </div>
                            </div>

                            <!-- Question Area -->
                            <div class="question-area">
                                <div class="question-card">
                                    <div class="question-number" id="questionNumber">Question ${currentQuestion.urutan}</div>
                                    <div id="questionImageContainer">
                                        ${hasImage ? `<img src="${imageUrl}" class="question-image" alt="Question Image" loading="lazy" decoding="async">` : ''}
                                    </div>
                                    <div class="question-text" id="questionText">${currentQuestion.konten}</div>

                                    <div class="answers-container" id="answersContainer">
                                        ${answersHtml}
                                    </div>
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="preview-navigation">
                                    <button onclick="previousQuestion()" 
                                            class="btn-nav btn-prev" 
                                            id="btnPrev"
                                            ${currentQuestionIndex === 0 ? 'disabled' : ''}>
                                        <i class="fas fa-arrow-left me-2"></i>Previous
                                    </button>
                                    <button onclick="nextQuestion()" 
                                            class="btn-nav btn-next" 
                                            id="btnNext"
                                            ${currentQuestionIndex === allQuestions.length - 1 ? 'disabled' : ''}>
                                        Next<i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', previewHtml);
        }

        function updatePreviewContent() {
            const currentQuestion = allQuestions[currentQuestionIndex];
            if (!currentQuestion) return;

            const totalQuestions = allQuestions.length;
            const answeredCount = Object.keys(userAnswers).length;

            // Render question number and text
            document.getElementById('questionNumber').textContent = `Question ${currentQuestion.urutan}`;
            document.getElementById('questionText').innerHTML = currentQuestion.konten;

            // Question image — always reset innerHTML to prevent stale image from previous question
            const questionImageContainer = document.getElementById('questionImageContainer');
            if (currentQuestion.image_path) {
                questionImageContainer.innerHTML = `<img src="/storage/${currentQuestion.image_path}" class="question-image" alt="Question Image" loading="lazy" decoding="async">`;
                questionImageContainer.style.display = 'block';
            } else {
                questionImageContainer.innerHTML = ''; // BUGFIX: clear stale image
                questionImageContainer.style.display = 'none';
            }

            // Determine input type based on isMultipleAnswer flag
            const inputType = currentQuestion.isMultipleAnswer ? 'checkbox' : 'radio';
            const inputName = currentQuestion.isMultipleAnswer ? `preview_answer[]` : `preview_answer`;
            
            console.log('Rendering preview - isMultipleAnswer:', currentQuestion.isMultipleAnswer, 'inputType:', inputType);

            // ADD INSTRUCTION FOR MULTIPLE ANSWER
            let instructionHtml = '';
            if (currentQuestion.isMultipleAnswer) {
                instructionHtml = `
                    <div style="background: #e8f4fd; border-left: 4px solid #2196F3; padding: 12px 16px; margin-bottom: 16px; border-radius: 4px;">
                        <i class="fas fa-info-circle" style="color: #2196F3; margin-right: 8px;"></i>
                        <strong style="color: #1976D2;">Multiple Answer:</strong> 
                        <span style="color: #555;">Pilih semua jawaban yang benar</span>
                    </div>
                `;
            }

            // Render answers
            let answersHtml = instructionHtml;
            const letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
            const savedAnswer = userAnswers[currentQuestionIndex];
            
            currentQuestion.jawaban.forEach((jawaban, index) => {
                const answerId = `ans_${index}`;
                const isChecked = inputType === 'checkbox'
                    ? savedAnswer && savedAnswer.includes(index)
                    : savedAnswer === index;

                if (currentQuestion.isMultipleAnswer) {
                    // MULTIPLE ANSWER: Show real checkbox (no letters)
                    answersHtml += `
                        <label class="answer-option" style="border: 2px solid #ddd; border-radius: 8px; padding: 14px 16px; margin-bottom: 12px; cursor: pointer; display: flex; align-items: center; transition: all 0.2s; background: #fff;">
                            <input type="checkbox" 
                                   name="${inputName}" 
                                   value="${index}" 
                                   id="${answerId}"
                                   ${isChecked ? 'checked' : ''}
                                   onchange="saveAnswer(${index}, '${inputType}')"
                                   style="width: 20px; height: 20px; cursor: pointer; margin-right: 12px; accent-color: #673ab7;">
                            <div class="answer-text" style="font-size: 16px; line-height: 1.5; color: #333; flex: 1;">
                                ${jawaban.konten}
                            </div>
                        </label>
                    `;
                } else {
                    // MULTIPLE CHOICE: Show with A, B, C, D letters
                    answersHtml += `
                        <div class="answer-option">
                            <input type="radio" 
                                   name="${inputName}" 
                                   value="${index}" 
                                   id="${answerId}"
                                   class="answer-radio"
                                   ${isChecked ? 'checked' : ''}
                                   onchange="saveAnswer(${index}, '${inputType}')">
                            <label for="${answerId}" class="answer-label">
                                <span class="answer-letter">${letters[index]}</span>
                                <span class="answer-text">${jawaban.konten}</span>
                            </label>
                        </div>
                    `;
                }
            });

            document.getElementById('answersContainer').innerHTML = answersHtml;

            // Update navigation
            document.querySelector('.answered-counter').textContent = `${answeredCount} Answered`;
            document.querySelector('.question-counter').textContent = `Question ${currentQuestionIndex + 1} of ${totalQuestions}`;

            // Update navigator
            document.querySelectorAll('.question-nav-item').forEach((item, index) => {
                item.classList.toggle('active', index === currentQuestionIndex);
                const isAnswered = userAnswers[index] !== undefined;
                if (isAnswered) item.classList.add('answered');
            });

            // Update buttons
            document.getElementById('btnPrev').disabled = currentQuestionIndex === 0;
            document.getElementById('btnNext').disabled = currentQuestionIndex === allQuestions.length - 1;
        }

        function saveAnswer(answerIndex, inputType) {
            if (inputType === 'checkbox') {
                // For multiple answer, store array of selected answers
                const checkboxes = document.querySelectorAll('input[name="preview_answer[]"]:checked');
                const selectedIndexes = Array.from(checkboxes).map(cb => parseInt(cb.id.replace('ans_', '')));
                userAnswers[currentQuestionIndex] = selectedIndexes.length > 0 ? selectedIndexes : undefined;
            } else {
                // For single choice, store single answer
                userAnswers[currentQuestionIndex] = answerIndex;
            }

            // Only update navigator, not full re-render
            const navItems = document.querySelectorAll('.question-nav-item');
            if (userAnswers[currentQuestionIndex] !== undefined) {
                navItems[currentQuestionIndex].classList.add('answered');
            } else {
                navItems[currentQuestionIndex].classList.remove('answered');
            }
            document.querySelector('.answered-counter').textContent = 
                `${Object.keys(userAnswers).length} Answered`;
        }

        function nextQuestion() {
            if (currentQuestionIndex < allQuestions.length - 1) {
                currentQuestionIndex++;
                updatePreviewContent();
            }
        }

        function previousQuestion() {
            if (currentQuestionIndex > 0) {
                currentQuestionIndex--;
                updatePreviewContent();
            }
        }

        function jumpToQuestion(index) {
            currentQuestionIndex = index;
            updatePreviewContent();
        }

        function closePreview() {
            const modal = document.querySelector('.utbk-preview');
            if (modal) {
                modal.style.opacity = '0';
                setTimeout(() => modal.remove(), 300);
            }
        }

        // Question image preview — uses style.display consistently (same as create page)
        function previewQuestionImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('questionImagePreview').src = e.target.result;
                document.getElementById('imageUploadArea').style.display = 'none';
                document.getElementById('imagePreviewContainer').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        function removeQuestionImage() {
            document.getElementById('questionImageInput').value = '';
            document.getElementById('questionImagePreview').src = '';
            document.getElementById('imageUploadArea').style.display = '';
            document.getElementById('imagePreviewContainer').style.display = 'none';
        }

        /* ── Submit edit form with validation ── */
        function submitEditForm() {
            const form = document.getElementById('soalForm');
            if (!form) { console.error('soalForm not found'); return; }

            const tipe = document.getElementById('tipeSelectEdit')?.value || 'pilihan_ganda';
            const konten = form.querySelector('textarea[name="konten"]');
            if (!konten || !konten.value.trim()) {
                alert('Pertanyaan tidak boleh kosong.');
                if (konten) konten.focus();
                return;
            }

            if (tipe !== 'essay') {
                let emptyOpt = false;
                form.querySelectorAll('input.option-input').forEach(i => { if (!i.value.trim()) emptyOpt = true; });
                if (emptyOpt) { alert('Semua opsi jawaban harus diisi.'); return; }

                let hasCorrect = false;
                form.querySelectorAll('.is-correct-input').forEach(i => { if (i.value === '1') hasCorrect = true; });
                if (!hasCorrect) { alert('Pilih salah satu jawaban yang benar.'); return; }
            }

            const btn = document.getElementById('btnSaveChanges');
            if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...'; }
            form.submit();
        }

        // Submit form (called by Publish button)
        function submitForm() {
            const form = document.getElementById('soalForm');
            if (form) {
                form.submit();
            } else {
                console.error('Form not found!');
            }
        }

        /* ─── Required Toggle ─────────────────────────────────── */
        function toggleRequired(isChecked) {
            document.getElementById('isRequiredInput').value = isChecked ? '1' : '0';
            document.getElementById('optionalBadge').style.display = isChecked ? 'none' : 'inline-block';

            // Visual feedback on the konten textarea
            const konten = document.querySelector('textarea[name="konten"]');
            if (konten) {
                if (isChecked) {
                    konten.style.borderBottomColor = '';
                } else {
                    konten.style.borderBottomColor = '#94a3b8';
                    konten.removeAttribute('required');
                }
            }
        }

        /* ─── Tambah / Sembunyikan Deskripsi ─────────────────── */
        function toggleDescription() {
            const wrapper = document.getElementById('descriptionWrapper');
            const label   = document.getElementById('descBtnLabel');
            const input   = document.getElementById('deskripsiInput');
            const isHidden = wrapper.style.display === 'none';

            wrapper.style.display = isHidden ? 'block' : 'none';
            label.textContent     = isHidden ? 'Sembunyikan Deskripsi' : 'Tambah Deskripsi';

            if (isHidden) input.focus();

            // Close dropdown
            const btn = document.getElementById('soalOptionsBtn');
            if (btn) bootstrap.Dropdown.getInstance(btn)?.hide();
        }

        /* ─── Acak Urutan Jawaban ─────────────────────────────── */
        function shuffleAnswers() {
            const area = document.getElementById('answersArea');
            if (!area) return;

            const items = Array.from(area.querySelectorAll('.option-item'));
            // Fisher-Yates shuffle
            for (let i = items.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                area.insertBefore(items[j], items[i]);
                [items[i], items[j]] = [items[j], items[i]];
            }

            // Re-assign letter labels after shuffle
            const letters = ['A','B','C','D','E','F','G','H','I','J'];
            area.querySelectorAll('.option-item .answer-letter-label').forEach((label, idx) => {
                label.textContent = letters[idx] || (idx + 1);
            });

            // Close dropdown
            const btn = document.getElementById('soalOptionsBtn');
            if (btn) bootstrap.Dropdown.getInstance(btn)?.hide();
        }

        /* ─── Konfirmasi Hapus Soal ──────────────────────────── */
        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        // Run on page load: restore description field if deskripsi has value
        document.addEventListener('DOMContentLoaded', () => {
            const deskripsi = document.getElementById('deskripsiInput');
            if (deskripsi && deskripsi.value.trim()) {
                document.getElementById('descriptionWrapper').style.display = 'block';
                document.getElementById('descBtnLabel').textContent = 'Sembunyikan Deskripsi';
            }
            // Initialize required state from toggle's initial state
            const toggle = document.getElementById('requiredToggle');
            if (toggle) toggleRequired(toggle.checked);
        });
    </script>
@endpush
