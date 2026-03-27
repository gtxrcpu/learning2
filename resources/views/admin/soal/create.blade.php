@extends('layouts.forms')

@section('title', 'Buat Soal Baru - Google Forms Style')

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

        /* Button Styles Fix */
        .add-option-btn {
            background: transparent;
            border: none;
            color: #673ab7;
            font-weight: 600;
            padding: 8px 16px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s;
            margin-top: 8px;
            border-radius: 4px;
        }

        .add-option-btn:hover {
            background: #f5f3ff;
            color: #5e35b1;
        }

        .delete-option {
            cursor: pointer;
            color: #94a3b8;
            /* Slate 400 */
            padding: 10px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
        }

        .delete-option:hover {
            color: #ef4444;
            /* Red 500 */
            background: #fef2f2;
            border-radius: 50%;
        }

        .drag-handle {
            color: #cbd5e1;
            /* Slate 300 */
            cursor: move;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .drag-handle:hover {
            color: #64748b;
            /* Slate 500 */
        }
    </style>
@endpush

@section('content')
    <!-- Sidebar -->
    <div class="questions-sidebar">
        <div class="sidebar-header">
            <h6 id="sidebarCounter">QUESTION (<span id="soalCount">{{ $sesi->jumlah_soal }}</span>)</h6>
            <!-- Add New Question Button (AJAX) -->
            <button type="button" class="btn btn-sm btn-light" title="Buat Soal Baru" onclick="addNewQuestion()">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <div class="questions-list">
            @foreach($sesi->soal as $item)
                <div class="question-item" data-url="{{ route('admin.soal.edit', $item->id) }}"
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
            <!-- Placeholder for Current New Question -->
            <div class="question-item active" id="currentQuestionPlaceholder">
                <div class="question-number" id="currentQuestionLabel">New Question</div>
                <div class="question-type">
                    <i class="fas fa-pen"></i> Editing...
                </div>
            </div>
        </div>

        <div class="sidebar-footer mt-auto p-3 bg-light rounded">
            <a href="{{ route('admin.tugas.edit', $sesi->tugas_id) }}" class="btn btn-sm btn-secondary w-100 mb-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Tugas
            </a>
            <a href="{{ route('admin.soal.bulk-create', ['sesi_id' => $sesi->id]) }}"
                class="btn btn-sm btn-outline-primary w-100">
                <i class="fas fa-bolt me-1"></i> Mode Cepat (Bulk)
            </a>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastContainer"
        style="position:fixed; top:80px; right:24px; z-index:9999; display:flex; flex-direction:column; gap:10px;"></div>

    <!-- Main Content -->
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert" id="validationErrors">
                <i class="fas fa-exclamation-triangle me-2"></i><strong>Gagal menyimpan soal:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.soal.store') }}" method="POST" id="soalForm" enctype="multipart/form-data" novalidate autocomplete="off">
            @csrf
            <input type="hidden" name="sesi_id" value="{{ $sesi->id }}">
            <input type="hidden" name="urutan" id="uranInput" value="{{ ($sesi->soal->max('urutan') ?? 0) + 1 }}">
            <input type="hidden" name="is_required" id="isRequiredInput" value="1">

            <!-- Question Card -->
            <div class="question-card">
                <div class="question-header">
                    <div style="flex: 1;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="fas fa-check-circle" id="tipeIcon"></i>
                            <select name="tipe" id="tipeSelect" class="form-select form-select-sm" style="width: auto;" onchange="switchTipeSoal(this.value)">
                                <option value="pilihan_ganda" selected>Multiple choice</option>
                                <option value="essay">Essay</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <strong>Question {{ ($sesi->soal->max('urutan') ?? 0) + 1 }}</strong>
                        </div>

                        <textarea name="konten" class="question-title-input" placeholder="Tulis pertanyaan Anda di sini..."
                            rows="2" required>{{ old('konten') }}</textarea>

                        {{-- Description field (hidden by default) --}}
                        <div id="descriptionWrapper" style="display:none; margin-top:8px;">
                            <textarea name="deskripsi" class="question-title-input" rows="2" id="deskripsiInput"
                                placeholder="Tambahkan deskripsi atau petunjuk pengerjaan soal..."
                                style="font-size:13px; color:#64748b;">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        {{-- ── Required Toggle ── --}}
                        <div class="form-check form-switch mb-0" title="Soal wajib dijawab oleh peserta">
                            <input class="form-check-input" type="checkbox" id="requiredToggle"
                                onchange="toggleRequired(this.checked)" checked>
                            <label class="form-check-label small" for="requiredToggle">Required</label>
                        </div>
                        {{-- Optional badge (muncul saat Required OFF) --}}
                        <span id="optionalBadge" class="badge bg-secondary"
                            style="display:none; font-size:11px;">Optional</span>

                        {{-- ── Three-dot Dropdown ── --}}
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-light" id="soalOptionsBtn" data-bs-toggle="dropdown"
                                aria-expanded="false" title="Opsi Soal">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:220px;">
                                <li>
                                    <h6 class="dropdown-header"><i class="fas fa-cog me-1"></i>Opsi Soal</h6>
                                </li>

                                {{-- 1. Tambah Deskripsi --}}
                                <li>
                                    <button type="button" class="dropdown-item" onclick="toggleDescription()">
                                        <i class="fas fa-align-left me-2 text-primary"></i>
                                        <span id="descBtnLabel">Tambah Deskripsi</span>
                                        <small class="d-block text-muted" style="padding-left:24px;">Petunjuk atau
                                            keterangan soal</small>
                                    </button>
                                </li>

                                {{-- 2. Acak Urutan Jawaban --}}
                                <li>
                                    <button type="button" class="dropdown-item" onclick="shuffleAnswers()">
                                        <i class="fas fa-random me-2 text-warning"></i>
                                        Acak Urutan Jawaban
                                        <small class="d-block text-muted" style="padding-left:24px;">Shuffle opsi jawaban di
                                            form</small>
                                    </button>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                {{-- 3. Reset Form --}}
                                <li>
                                    <button type="button" class="dropdown-item text-danger" onclick="confirmResetForm()">
                                        <i class="fas fa-undo me-2"></i>
                                        Reset Form
                                        <small class="d-block" style="padding-left:24px; color:#fca5a5;">Hapus semua isian
                                            soal ini</small>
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

                    <div id="imageUploadArea" class="bg-light rounded p-4 text-center"
                        style="border: 2px dashed #dadce0; cursor: pointer;"
                        onclick="document.getElementById('questionImageInput').click()">
                        <i class="fas fa-image fa-2x text-muted mb-2"></i>
                        <p class="text-muted small mb-0">Click to add image</p>
                    </div>

                    <div id="imagePreviewContainer" style="display: none;">
                        <div class="position-relative">
                            <img id="questionImagePreview" src="" loading="lazy" decoding="async"
                                style="max-width: 100%; max-height: 400px; border-radius: 8px;">
                            <button type="button" onclick="removeQuestionImage()"
                                class="btn btn-sm btn-danger position-absolute" style="top: 10px; right: 10px;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Answer Type Selector -->
                <div class="mb-3" id="answerTypeSelectorWrapper">
                    <label class="form-label fw-bold">Answer Type</label>
                    <select id="answerTypeSelector" class="form-select" onchange="switchAnswerType(this.value)">
                        <option value="single" selected>Multiple Choice (A, B, C, D)</option>
                        <option value="multiple">Multiple Answer (Checkbox)</option>
                        <option value="image">Answer with Image</option>
                    </select>
                </div>

                <!-- SINGLE Answer Area - One source of truth -->
                <div id="answersArea" class="answers-grid mb-3">
                    @php
                        $letters = ['A', 'B', 'C', 'D'];
                    @endphp
                    @foreach($letters as $index => $letter)
                        <div class="option-item" id="option_{{ $index }}" data-index="{{ $index }}">
                            <!-- Inner Row for option content -->
                            <div class="d-flex align-items-center gap-2 w-100">
                                <div class="drag-handle">
                                    <i class="fas fa-grip-vertical"></i>
                                </div>

                                <!-- Letter Label (A, B, C, D) -->
                                <div class="answer-letter-label"
                                    style="width: 32px; height: 32px; border-radius: 50%; background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: #666; flex-shrink: 0; border: 2px solid #ddd; margin-right: 8px;">
                                    {{ $letter }}
                                </div>

                                <!-- Checkbox/Radio -->
                                <div class="form-check">
                                    <input class="form-check-input answer-selector" type="radio" name="answer_selected"
                                        id="answer_{{ $index }}" data-index="{{ $index }}"
                                        onchange="updateCorrect(this.dataset.index, this.checked, this.type)">
                                </div>

                                <!-- Image upload (hidden by default) -->
                                <div class="answer-image-wrapper" style="display: none;">
                                    <input type="file" class="form-control form-control-sm mb-2" name="jawaban[{{ $index }}][image]"
                                        accept="image/*">
                                </div>

                                <!-- Answer text -->
                                <textarea class="option-input" 
                                    name="jawaban[{{ $index }}][konten]"
                                    placeholder="Option {{ $index + 1 }}" 
                                    required rows="1" oninput="autoExpand(this)"></textarea>

                                <!-- Hidden input for is_correct -->
                                <input type="hidden" name="jawaban[{{ $index }}][is_correct]" value="0" id="correct_{{ $index }}"
                                    class="is-correct-input">

                                <!-- Delete button -->
                                <div class="delete-option" onclick="removeOption(this.closest('.option-item').dataset.index)">
                                    <i class="fas fa-trash"></i>
                                </div>
                            </div>
                            <!-- Per-Option Pembahasan (Only for single Choice) -->
                            <div class="per-option-pembahasan w-100 mt-2 ps-5 pe-2">
                                <label class="small text-muted fw-bold mb-1"><i class="fas fa-bullhorn text-info"></i> Deskripsi/Pembahasan Opsi {{ $letter }}:</label>
                                <textarea name="jawaban[{{ $index }}][pembahasan]" class="summernote-option"></textarea>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Essay answer area (hidden by default) --}}
                <div id="essayArea" style="display: none; margin-bottom: 12px;">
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
                            style="font-size: 13px; resize: vertical;"></textarea>
                    </div>
                </div>

                <div id="addAnswerBtnWrapper">
                    <button type="button" class="add-option-btn btn btn-outline-primary"
                        onclick="addOption(); return false;"
                        style="display: inline-flex !important; align-items: center; gap: 8px; padding: 10px 20px; margin-top: 16px; font-weight: 600;">
                        <i class="fas fa-plus"></i>Add answers
                    </button>
                </div>

                <!-- Pembahasan Area (Global / Essay / Checkbox) -->
                <div class="mb-3 mt-4 pt-3 border-top" id="globalPembahasanWrapper" style="display: none;">
                    <label class="form-label fw-bold d-flex align-items-center gap-2" id="globalPembahasanLabel">
                        <i class="fas fa-lightbulb text-warning"></i> Pembahasan Soal
                        <span class="badge bg-light text-dark border fw-normal" style="font-size: 11px;">Opsional</span>
                    </label>
                    <p class="text-muted small mb-2" id="globalPembahasanDesc">Penjelasan mengenai jawaban yang benar. (Bisa menggunakan teks tebal, miring, list, dll)</p>
                    <textarea name="pembahasan" id="pembahasanEditor" class="form-control">{{ old('pembahasan') }}</textarea>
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
                        <input type="number" class="setting-input" name="estimation_time" value="10" style="width: 80px;">
                        Mins
                    </div>

                    <div class="setting-item">
                        <label class="setting-label">Mark as point</label>
                        <input type="number" class="setting-input" name="poin" value="10" style="width: 80px;"> Points
                        <i class="fas fa-star text-warning ms-2"></i>
                    </div>
                </div>
            </div>

            <!-- Sticky Footer for Actions -->
            <div class="sticky-footer mt-4"
                style="position: sticky; bottom: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; z-index: 100;">
                <div class="text-muted small">
                    <i class="fas fa-info-circle me-1"></i> Jangan lupa simpan perubahan
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary px-4" id="btnSave" onclick="submitNormal()">
                        <span id="btnSaveIcon"><i class="fas fa-save me-2"></i></span>
                        <span id="btnSaveSpinner" class="spinner-border spinner-border-sm me-2" role="status"
                            style="display:none;"></span>
                        <span id="btnSaveText">Simpan Soal</span>
                    </button>
                    <button type="button" class="btn btn-outline-primary px-4" id="btnSaveAnother" onclick="saveAjax()">
                        <span id="btnAnotherIcon"><i class="fas fa-plus-circle me-2"></i></span>
                        <span id="btnAnotherSpinner" class="spinner-border spinner-border-sm me-2" role="status"
                            style="display:none;"></span>
                        <span id="btnAnotherText">Simpan & Buat Lagi</span>
                    </button>
                </div>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
    <style>
        .soal-toast {
            min-width: 280px;
            max-width: 380px;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .15);
            animation: slideInRight 0.3s ease;
            transition: all 0.3s;
        }

        .soal-toast.toast-success {
            background: #16a34a;
            color: #fff;
        }

        .soal-toast.toast-error {
            background: #dc2626;
            color: #fff;
        }

        .soal-toast.toast-info {
            background: #2563eb;
            color: #fff;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(120%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        #questionImagePreview {
            cursor: pointer;
            transition: opacity 0.2s;
        }

        #questionImagePreview:hover {
            opacity: .85;
        }

        .question-item.just-added {
            animation: highlightNew 1.5s ease;
        }

        @keyframes highlightNew {

            0%,
            50% {
                background: #eff6ff;
                border-color: #2563eb;
            }

            100% {
                background: transparent;
                border-color: transparent;
            }
        }
    </style>

    <script>
        window.onerror = function(msg, url, line, col, error) {
            const errDiv = document.createElement('div');
            errDiv.style.cssText = 'position:fixed;top:0;left:0;right:0;background:red;color:white;z-index:99999;padding:15px;font-family:monospace;';
            errDiv.innerHTML = `<strong>JS Error:</strong> ${msg} <br><strong>Line:</strong> ${line}:${col}`;
            document.body.appendChild(errDiv);
            return false;
        };
    </script>
    <script>
        /* ── State ── */
        let optionCount = 4;
        let totalSoal = {{ $sesi->jumlah_soal }};
        let nextUrutan = {{ ($sesi->soal->max('urutan') ?? 0) + 1 }};
        const STORE_URL = '{{ route('admin.soal.store') }}';
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        console.log('[SoalCreate] script ready, nextUrutan=' + nextUrutan);

        $(document).ready(function() {
            // Initialize Global Summernote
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
            // Initialize Option Summernote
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

        /* ── Double-submit guard ── */
        let _saving = false;

        /* ── AJAX Save ("Simpan & Buat Lagi") ── */
        async function saveAjax() {
            if (_saving) {
                console.warn('[saveAjax] already saving, ignored.');
                return;
            }

            const form = document.getElementById('soalForm');

            // Client-side validation
            const konten = form.querySelector('textarea[name="konten"]');
            if (!konten || !konten.value.trim()) {
                showToast('error', 'Pertanyaan tidak boleh kosong.');
                if (konten) konten.focus();
                return;
            }

            const currentTipe = document.getElementById('tipeSelect')?.value || 'pilihan_ganda';

            if (currentTipe !== 'essay') {
                let emptyOption = false;
                form.querySelectorAll('input.option-input').forEach(inp => {
                    if (!inp.value.trim()) emptyOption = true;
                });
                if (emptyOption) {
                    showToast('error', 'Semua opsi jawaban harus diisi.');
                    return;
                }

                let hasCorrect = false;
                form.querySelectorAll('.is-correct-input').forEach(inp => {
                    if (inp.value === '1') hasCorrect = true;
                });
                if (!hasCorrect) {
                    showToast('error', 'Pilih salah satu jawaban yang benar (centang lingkaran di samping opsi).');
                    return;
                }
            }

            _saving = true;
            setBtnLoading('btnSaveAnother', true);
            document.getElementById('btnSave').disabled = true;

            // Safety timeout: auto-reset after 15s to prevent permanent stuck state
            const safetyTimer = setTimeout(() => {
                if (_saving) {
                    console.warn('[saveAjax] safety timeout triggered — resetting buttons');
                    _saving = false;
                    setBtnLoading('btnSaveAnother', false);
                    document.getElementById('btnSave').disabled = false;
                    showToast('error', 'Permintaan timeout. Coba lagi.');
                }
            }, 15000);

            // Sync urutan
            const uranInput = document.getElementById('uranInput');
            if (uranInput) uranInput.value = nextUrutan;

            const formData = new FormData(form);
            formData.set('save_action', 'create_another');
            formData.set('urutan', String(nextUrutan));
            formData.set('_token', CSRF_TOKEN);

            console.log('[saveAjax] posting urutan=' + nextUrutan);

            try {
                const res = await fetch(STORE_URL, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    // redirect: 'error' agar fetch tidak silently follow redirect ke halaman HTML
                    redirect: 'error',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-Ajax-Request': '1',
                    },
                });

                console.log('[saveAjax] status=' + res.status);

                // Pastikan response adalah JSON, bukan HTML (redirect)
                const contentType = res.headers.get('content-type') || '';
                if (!contentType.includes('application/json')) {
                    console.error('[saveAjax] server returned non-JSON (redirect/HTML?), content-type:', contentType);
                    showToast('error', 'Server tidak mengembalikan JSON. Periksa log Laravel.');
                    return;
                }

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    console.error('[saveAjax] bad JSON parse', e);
                    showToast('error', 'Response tidak valid dari server.');
                    return;
                }

                console.log('[saveAjax] data:', data);

                if (res.ok && data.success) {
                    appendSoalToSidebar(data.soal);
                    totalSoal = data.total_soal;
                    nextUrutan = data.next_urutan;
                    document.getElementById('soalCount').textContent = totalSoal;
                    if (uranInput) uranInput.value = nextUrutan;
                    resetForm();
                    showToast('success', '✓ Soal #' + (totalSoal) + ' disimpan. Silakan buat soal berikutnya.');
                } else if (res.status === 422 && data.errors) {
                    console.warn('[saveAjax] validation errors:', data.errors);
                    showValidationErrors(data.errors);
                } else {
                    showToast('error', data.message || 'Gagal menyimpan soal.');
                }
            } catch (err) {
                // TypeError 'Failed to fetch' terjadi karena redirect: 'error' menolak redirect
                if (err.name === 'TypeError' && String(err.message).toLowerCase().includes('redirect')) {
                    console.error('[saveAjax] server redirected instead of returning JSON. Check AJAX header detection.', err);
                    showToast('error', 'Server melakukan redirect. Pastikan X-Ajax-Request header diterima.');
                } else {
                    console.error('[saveAjax] network/fetch error:', err);
                    showToast('error', 'Terjadi kesalahan jaringan: ' + err.message);
                }
            } finally {
                clearTimeout(safetyTimer);
                _saving = false;
                setBtnLoading('btnSaveAnother', false);
                document.getElementById('btnSave').disabled = false;
            }
        }

        /* ── Reset form ── */
        function resetForm() {
            const form = document.getElementById('soalForm');
            const ta = form.querySelector('textarea[name="konten"]');
            if (ta) ta.value = '';

            const tipeEl = document.getElementById('tipeSelect');
            if (tipeEl) { tipeEl.value = 'pilihan_ganda'; switchTipeSoal('pilihan_ganda'); }

            const poin = form.querySelector('input[name="poin"]');
            if (poin) poin.value = 10;

            const sel = document.getElementById('answerTypeSelector');
            if (sel) sel.value = 'single';

            const area = document.getElementById('answersArea');
            if (area) {
                const letters = ['A', 'B', 'C', 'D'];
                area.innerHTML = letters.map((l, i) => `
                        <div class="option-item" id="option_${i}" data-index="${i}">
                            <div class="d-flex align-items-center gap-2 w-100">
                                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                                <div class="answer-letter-label" style="width:32px;height:32px;border-radius:50%;background:#f5f5f5;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#666;flex-shrink:0;border:2px solid #ddd;margin-right:8px;">${l}</div>
                                <div class="form-check">
                                    <input class="form-check-input answer-selector" type="radio" name="answer_selected"
                                           id="answer_${i}" data-index="${i}" onchange="updateCorrect(${i}, this.checked, this.type)">
                                </div>
                                <div class="answer-image-wrapper" style="display:none;">
                                    <input type="file" class="form-control form-control-sm mb-2" name="jawaban[${i}][image]" accept="image/*">
                                </div>
                                <textarea class="option-input" name="jawaban[${i}][konten]" placeholder="Option ${i + 1}" required rows="1" oninput="autoExpand(this)"></textarea>
                                <input type="hidden" name="jawaban[${i}][is_correct]" value="0" id="correct_${i}" class="is-correct-input">
                                <div class="delete-option" onclick="removeOption(${i})"><i class="fas fa-trash"></i></div>
                            </div>
                            <div class="per-option-pembahasan w-100 mt-2 ps-5 pe-2">
                                <label class="small text-muted fw-bold mb-1"><i class="fas fa-bullhorn text-info"></i> Deskripsi/Pembahasan Opsi ${l}:</label>
                                <textarea name="jawaban[${i}][pembahasan]" class="summernote-option"></textarea>
                            </div>
                        </div>`).join('');
                initOptionSummernote();
            }
            optionCount = 4;

            removeQuestionImage();

            const ajaxErr = document.getElementById('ajaxValidationErrors');
            if (ajaxErr) ajaxErr.remove();

            const card = document.querySelector('.question-card');
            if (card) card.scrollIntoView({ behavior: 'smooth', block: 'start' });

            const lbl = document.getElementById('currentQuestionLabel');
            if (lbl) lbl.textContent = 'New Question #' + (totalSoal + 1);
        }

        /* ── Append soal to sidebar ── */
        function appendSoalToSidebar(soal) {
            const list = document.querySelector('.questions-list');
            const placeholder = document.getElementById('currentQuestionPlaceholder');
            if (!list || !placeholder) return;

            const item = document.createElement('div');
            item.className = 'question-item just-added';
            item.dataset.url = soal.edit_url;
            item.onclick = () => window.location = soal.edit_url;
            item.innerHTML = `<div class="question-number">${soal.urutan}. ${soal.konten}</div>
                                  <div class="question-type">${soal.tipe === 'essay' ? '<i class="fas fa-pen-alt"></i> Essay' : '<i class="fas fa-check-circle"></i> Multiple choice'}</div>`;
            list.insertBefore(item, placeholder);

            const lbl = document.getElementById('currentQuestionLabel');
            if (lbl) lbl.textContent = 'New Question #' + (totalSoal + 1);
        }

        /* ── Add new question from sidebar + button ── */
        function addNewQuestion() {
            const konten = document.querySelector('textarea[name="konten"]');
            if (konten && konten.value.trim()) {
                if (!confirm('Soal yang sedang diedit belum disimpan.\nBuang perubahan dan mulai soal baru?')) return;
            }
            resetForm();
            document.querySelector('textarea[name="konten"]')?.focus();
        }

        /* ── Show AJAX validation errors ── */
        function showValidationErrors(errors) {
            const old = document.getElementById('ajaxValidationErrors');
            if (old) old.remove();

            const msgs = Object.values(errors).flat();
            const box = document.createElement('div');
            box.id = 'ajaxValidationErrors';
            box.className = 'alert alert-danger alert-dismissible fade show';
            box.innerHTML = `<i class="fas fa-exclamation-triangle me-2"></i><strong>Gagal menyimpan:</strong>
                    <ul class="mb-0 mt-1">${msgs.map(m => `<li>${m}</li>`).join('')}</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
            const form = document.getElementById('soalForm');
            form.parentElement.insertBefore(box, form);
            box.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        /* ── Toast ── */
        function showToast(type, message) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'times-circle' : 'info-circle';
            const toast = document.createElement('div');
            toast.className = `soal-toast toast-${type}`;
            toast.innerHTML = `<i class="fas fa-${icon}"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(120%)';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        /* ── Button loading helper ── */
        function setBtnLoading(btnId, loading) {
            const map = {
                btnSave: { icon: 'btnSaveIcon', spinner: 'btnSaveSpinner', text: 'btnSaveText', labels: ['Simpan Soal', 'Menyimpan...'] },
                btnSaveAnother: { icon: 'btnAnotherIcon', spinner: 'btnAnotherSpinner', text: 'btnAnotherText', labels: ['Simpan & Buat Lagi', 'Menyimpan...'] },
            };
            const c = map[btnId]; if (!c) return;
            document.getElementById(c.icon).style.display = loading ? 'none' : '';
            document.getElementById(c.spinner).style.display = loading ? 'inline-block' : 'none';
            document.getElementById(c.text).textContent = loading ? c.labels[1] : c.labels[0];
            document.getElementById(btnId).disabled = loading;
        }

        /* ── Switch answer type ── */
        function switchAnswerType(type) {
            document.querySelectorAll('.answer-selector').forEach((input, index) => {
                const hidden = document.getElementById('correct_' + index);
                const was = input.checked;
                if (type === 'multiple') {
                    input.type = 'checkbox'; input.name = 'answer_selected[]'; input.checked = was;
                } else {
                    input.type = 'radio'; input.name = 'answer_selected';
                    if (index > 0 && was) { input.checked = false; if (hidden) hidden.value = '0'; }
                }
            });
            document.querySelectorAll('.answer-image-wrapper').forEach(w => w.style.display = type === 'image' ? 'block' : 'none');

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

        /* ── Update is_correct hidden value ── */
        function updateCorrect(index, isChecked, inputType) {
            const h = document.getElementById('correct_' + index);
            if (!h) return;
            if (inputType === 'radio') document.querySelectorAll('.is-correct-input').forEach(i => i.value = '0');
            h.value = isChecked ? '1' : '0';
        }

        /* ── Add option ── */
        function addOption() {
            const sel = document.getElementById('answerTypeSelector');
            if (!sel) return;
            const type = sel.value;
            const inputType = type === 'multiple' ? 'checkbox' : 'radio';
            const inputName = type === 'multiple' ? 'answer_selected[]' : 'answer_selected';
            const letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];
            const idx = optionCount++;

            const area = document.getElementById('answersArea');
            if (!area) return;
            area.insertAdjacentHTML('beforeend', `
                    <div class="option-item" id="option_${idx}" data-index="${idx}">
                        <div class="d-flex align-items-center gap-2 w-100">
                            <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                            <div class="answer-letter-label" style="width:32px;height:32px;border-radius:50%;background:#f5f5f5;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;color:#666;flex-shrink:0;border:2px solid #ddd;margin-right:8px;">
                                ${letters[idx] || (idx + 1)}
                            </div>
                            <div class="form-check">
                                <input class="form-check-input answer-selector" type="${inputType}" name="${inputName}"
                                       id="answer_${idx}" data-index="${idx}" onchange="updateCorrect(${idx}, this.checked, this.type)">
                            </div>
                            <div class="answer-image-wrapper" style="display:${type === 'image' ? 'block' : 'none'};">
                                <input type="file" class="form-control form-control-sm mb-2" name="jawaban[${idx}][image]" accept="image/*">
                            </div>
                            <textarea class="option-input" name="jawaban[${idx}][konten]" placeholder="Option ${idx + 1}" required rows="1" oninput="autoExpand(this)"></textarea>
                            <input type="hidden" name="jawaban[${idx}][is_correct]" value="0" id="correct_${idx}" class="is-correct-input">
                            <div class="delete-option" onclick="removeOption(${idx})"><i class="fas fa-trash"></i></div>
                        </div>
                        <div class="per-option-pembahasan w-100 mt-2 ps-5 pe-2" style="${type === 'multiple' ? 'display:none;' : ''}">
                            <label class="small text-muted fw-bold mb-1"><i class="fas fa-bullhorn text-info"></i> Deskripsi/Pembahasan Opsi ${letters[idx] || (idx + 1)}:</label>
                            <textarea name="jawaban[${idx}][pembahasan]" class="summernote-option"></textarea>
                        </div>
                    </div>`);
            initOptionSummernote();
            document.getElementById('option_' + idx)?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        /* ── Remove option ── */
        function removeOption(id) {
            const opt = document.getElementById('option_' + id);
            if (opt && document.querySelectorAll('#answersArea .option-item').length > 2) {
                opt.remove();
            } else {
                showToast('info', 'Minimal harus ada 2 opsi jawaban.');
            }
        }

        /* ── Image preview ── */
        function previewQuestionImage(event) {
            const file = event.target.files[0]; if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('questionImagePreview').src = e.target.result;
                document.getElementById('imageUploadArea').style.display = 'none';
                document.getElementById('imagePreviewContainer').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        function removeQuestionImage() {
            const inp = document.getElementById('questionImageInput'); if (inp) inp.value = '';
            const prev = document.getElementById('questionImagePreview'); if (prev) prev.src = '';
            const area = document.getElementById('imageUploadArea'); if (area) area.style.display = 'block';
            const cont = document.getElementById('imagePreviewContainer'); if (cont) cont.style.display = 'none';
        }

        /* ── Publish button (header) ── */
        /* ── submitNormal: validate then POST (tombol Simpan Soal) ── */
        function submitNormal() {
            if (_saving) {
                console.warn('[submitNormal] blocked — already saving');
                return;
            }
            const form = document.getElementById('soalForm');

            const konten = form.querySelector('textarea[name="konten"]');
            if (!konten || !konten.value.trim()) {
                showToast('error', 'Pertanyaan tidak boleh kosong.');
                if (konten) konten.focus();
                return;
            }
            const currentTipeNormal = document.getElementById('tipeSelect')?.value || 'pilihan_ganda';

            if (currentTipeNormal !== 'essay') {
                let emptyOpt = false;
                form.querySelectorAll('input.option-input').forEach(i => { if (!i.value.trim()) emptyOpt = true; });
                if (emptyOpt) { showToast('error', 'Semua opsi jawaban harus diisi.'); return; }

                let hasCorrect = false;
                form.querySelectorAll('.is-correct-input').forEach(i => { if (i.value === '1') hasCorrect = true; });
                if (!hasCorrect) { showToast('error', 'Pilih salah satu jawaban yang benar.'); return; }
            }

            // Validation passed — add save_action field
            _saving = true;
            let actionInput = form.querySelector('input[name="save_action"]');
            if (!actionInput) {
                actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'save_action';
                form.appendChild(actionInput);
            }
            actionInput.value = 'save';

            setBtnLoading('btnSave', true);
            document.getElementById('btnSaveAnother').disabled = true;
            sessionStorage.setItem('soal_saving', '1');
            form.submit();
        }

        function submitForm() { submitNormal(); } // alias lama
        function openPreview() { showToast('info', 'Fitur preview dalam pengembangan.'); }

        /* ── Required toggle ── */
        function toggleRequired(isChecked) {
            document.getElementById('isRequiredInput').value = isChecked ? '1' : '0';
            document.getElementById('optionalBadge').style.display = isChecked ? 'none' : 'inline-block';
            const konten = document.querySelector('textarea[name="konten"]');
            if (konten) konten.style.borderBottomColor = isChecked ? '' : '#94a3b8';
        }

        /* ── Description toggle ── */
        function toggleDescription() {
            const wrapper = document.getElementById('descriptionWrapper');
            const label = document.getElementById('descBtnLabel');
            const input = document.getElementById('deskripsiInput');
            const show = wrapper.style.display === 'none';
            wrapper.style.display = show ? 'block' : 'none';
            label.textContent = show ? 'Sembunyikan Deskripsi' : 'Tambah Deskripsi';
            if (show) input.focus();
            const btn = document.getElementById('soalOptionsBtn');
            if (btn) bootstrap.Dropdown.getInstance(btn)?.hide();
        }

        /* ── Shuffle answers ── */
        function shuffleAnswers() {
            const area = document.getElementById('answersArea'); if (!area) return;
            const items = Array.from(area.querySelectorAll('.option-item'));
            for (let i = items.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                area.insertBefore(items[j], items[i]);
                [items[i], items[j]] = [items[j], items[i]];
            }
            const letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
            area.querySelectorAll('.option-item .answer-letter-label').forEach((lbl, idx) => {
                lbl.textContent = letters[idx] || (idx + 1);
            });
            const btn = document.getElementById('soalOptionsBtn');
            if (btn) bootstrap.Dropdown.getInstance(btn)?.hide();
        }

        /* ── Confirm reset form ── */
        function confirmResetForm() {
            const btn = document.getElementById('soalOptionsBtn');
            if (btn) bootstrap.Dropdown.getInstance(btn)?.hide();
            if (confirm('Reset semua isian soal ini?\nTindakan ini tidak bisa dibatalkan.')) {
                resetForm();
                showToast('info', 'Form berhasil direset.');
            }
        }

        /* ── Switch Tipe Soal (pilihan_ganda <-> essay) ── */
        function switchTipeSoal(tipe) {
            const answersArea        = document.getElementById('answersArea');
            const essayArea          = document.getElementById('essayArea');
            const answerTypeWrapper  = document.getElementById('answerTypeSelectorWrapper');
            const addBtnWrapper      = document.getElementById('addAnswerBtnWrapper');
            const tipeIcon           = document.getElementById('tipeIcon');

            if (tipe === 'essay') {
                // Sembunyikan semua elemen pilihan ganda
                if (answersArea)       { answersArea.style.transition = 'opacity 0.25s'; answersArea.style.opacity = '0'; setTimeout(() => { answersArea.style.display = 'none'; answersArea.style.opacity = '1'; }, 250); }
                if (answerTypeWrapper) { answerTypeWrapper.style.display = 'none'; }
                if (addBtnWrapper)     { addBtnWrapper.style.display = 'none'; }

                // Tampilkan essay area
                if (essayArea) {
                    essayArea.style.display = 'block';
                    essayArea.style.opacity = '0';
                    essayArea.style.transition = 'opacity 0.25s';
                    setTimeout(() => { essayArea.style.opacity = '1'; }, 10);
                }

                // Remove required
                document.querySelectorAll('#answersArea input.option-input').forEach(i => i.removeAttribute('required'));

                // Global Pembahasan layout for essay
                const gWrapper = document.getElementById('globalPembahasanWrapper');
                const gLabel = document.getElementById('globalPembahasanLabel');
                const gDesc = document.getElementById('globalPembahasanDesc');
                if (gWrapper) gWrapper.style.display = 'block';
                if (gLabel) gLabel.innerHTML = '<i class="fas fa-lightbulb text-warning"></i> Panduan Penilaian & Kriteria Jawaban';
                if (gDesc) gDesc.innerHTML = 'Jelaskan kriteria jawaban yang diharapkan atau rubrik penilaian untuk essay ini.';
                document.querySelectorAll('.per-option-pembahasan').forEach(el => el.style.display = 'none');

                // Update icon
                if (tipeIcon) { tipeIcon.className = 'fas fa-pen-alt'; }

            } else {
                // Sembunyikan essay area
                if (essayArea) { essayArea.style.transition = 'opacity 0.25s'; essayArea.style.opacity = '0'; setTimeout(() => { essayArea.style.display = 'none'; essayArea.style.opacity = '1'; }, 250); }

                // Tampilkan kembali elemen pilihan ganda
                if (answersArea) {
                    answersArea.style.display = 'block';
                    answersArea.style.opacity = '0';
                    answersArea.style.transition = 'opacity 0.25s';
                    setTimeout(() => { answersArea.style.opacity = '1'; }, 10);
                }
                if (answerTypeWrapper) { answerTypeWrapper.style.display = 'block'; }
                if (addBtnWrapper)     { addBtnWrapper.style.display = 'block'; }

                // Restore required
                document.querySelectorAll('#answersArea input.option-input').forEach(i => i.setAttribute('required', ''));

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

                // Update icon
                if (tipeIcon) { tipeIcon.className = 'fas fa-check-circle'; }
            }

            console.log('[switchTipeSoal] switched to:', tipe);
        }

        /* ── Init ── */
        (function () {
            // Jika halaman direload saat sedang saving (server redirect back),
            // reset tombol agar user tidak stuck
            if (sessionStorage.getItem('soal_saving')) {
                sessionStorage.removeItem('soal_saving');
                _saving = false;
                setBtnLoading('btnSave', false);
                const ab = document.getElementById('btnSaveAnother');
                if (ab) ab.disabled = false;
                console.log('[init] button recovered from interrupted save.');
            }

            // Init tipe soal sesuai nilai awal dropdown (misal saat old() terisi)
            const tipeEl = document.getElementById('tipeSelect');
            if (tipeEl) switchTipeSoal(tipeEl.value);

            // Scroll ke error validasi server jika ada
            const errBox = document.getElementById('validationErrors');
            if (errBox) errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Image preview click
            const preview = document.getElementById('questionImagePreview');
            if (preview) {
                preview.addEventListener('click', () => document.getElementById('questionImageInput').click());
                preview.title = 'Klik untuk ganti gambar';
            }
        })();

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
    </script>
@endpush