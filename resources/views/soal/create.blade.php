@extends('layouts.simple')

@section('title', 'Buat Soal Baru')

@push('styles')
    <style>
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: #1e40af;
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .btn-secondary {
            background: #64748b;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-success {
            background: #10b981;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-danger {
            background: #ef4444;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        /* Toolbar Styles */
        .toolbar {
            background: #f8fafc;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
        }

        .toolbar-btn {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            margin: 2px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .toolbar-btn:hover {
            background: #e2e8f0;
        }

        .toolbar-btn.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        /* Content Editor */
        .content-editor {
            min-height: 200px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: white;
        }

        .content-editor:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Answer Options */
        .option-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .option-item:hover {
            border-color: #cbd5e1;
        }

        .option-item.correct {
            background: #f0fdf4;
            border-color: #10b981;
        }

        /* Session Panel */
        .session-panel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 20px;
        }

        .session-header {
            background: #1e40af;
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }

        .session-info {
            margin-bottom: 20px;
        }

        .session-info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .session-info-item span:first-child {
            color: #64748b;
            font-size: 14px;
        }

        .session-info-item span:last-child {
            font-weight: 600;
            color: #1e293b;
        }

        .question-numbers {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 15px;
        }

        .question-number {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .question-number:hover {
            border-color: #2563eb;
            color: #2563eb;
            transform: scale(1.05);
        }

        .question-number.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .question-number.answered {
            background: #10b981;
            color: white;
            border-color: #10b981;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <!-- Left Column - Question Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-plus-circle me-2"></i> Buat Soal Baru
                </div>
                <div class="card-body">
                    <form action="{{ route('soal.store') }}" method="POST" id="soalForm">
                        @csrf

                        <input type="hidden" name="sesi_id" value="{{ $sesi->id }}">
                        <input type="hidden" name="urutan" value="{{ $lastUrutan + 1 }}">

                        <div class="mb-4">
                            <label class="form-label">Tipe Soal</label>
                            <select name="tipe" id="tipeSoal" class="form-select" required onchange="switchTipeSoal(this.value)">
                                <option value="pilihan_ganda" selected>Pilihan Ganda</option>
                                <option value="essay">Essay</option>
                            </select>
                        </div>

                        <!-- Konten Soal -->
                        <div class="mb-4">
                            <label class="form-label">Konten<span class="text-danger">*</span></label>

                            <!-- Toolbar -->
                            <div class="toolbar">
                                <button type="button" class="toolbar-btn" onclick="execCmd('bold')"><i
                                        class="fas fa-bold"></i></button>
                                <button type="button" class="toolbar-btn" onclick="execCmd('italic')"><i
                                        class="fas fa-italic"></i></button>
                                <button type="button" class="toolbar-btn" onclick="execCmd('underline')"><i
                                        class="fas fa-underline"></i></button>
                                <span class="mx-2">|</span>
                                <button type="button" class="toolbar-btn" onclick="execCmd('justifyLeft')"><i
                                        class="fas fa-align-left"></i></button>
                                <button type="button" class="toolbar-btn" onclick="execCmd('justifyCenter')"><i
                                        class="fas fa-align-center"></i></button>
                                <button type="button" class="toolbar-btn" onclick="execCmd('justifyRight')"><i
                                        class="fas fa-align-right"></i></button>
                                <span class="mx-2">|</span>
                                <button type="button" class="toolbar-btn" onclick="execCmd('insertUnorderedList')"><i
                                        class="fas fa-list-ul"></i></button>
                                <button type="button" class="toolbar-btn" onclick="execCmd('insertOrderedList')"><i
                                        class="fas fa-list-ol"></i></button>
                                <span class="mx-2">|</span>
                                <button type="button" class="toolbar-btn" onclick="insertImage()"><i
                                        class="fas fa-image"></i></button>
                            </div>

                            <div class="content-editor" contenteditable="true" id="kontenEditor">
                                Salah satu nilai dalam pendidikan kita dengan bangsa adalah Pancasila. Dalam konteks
                                kehidupan kampus, penerapan nilai ini terlihat pada...
                            </div>
                            <textarea name="konten" id="kontenInput" style="display: none;" required></textarea>
                        </div>

                        <!-- Poin -->
                        <div class="mb-4">
                            <label class="form-label">Poin</label>
                            <input type="number" name="poin" class="form-control" value="1" min="1" required>
                        </div>

                        <!-- Opsi Jawaban (for Pilihan Ganda) -->
                        <div id="opsiJawabanContainer">
                            <div class="mb-3">
                                <label class="form-label">Opsi Jawaban</label>
                            </div>

                            <div id="opsiList">
                                <!-- Default 4 options -->
                            </div>

                            <button type="button" class="btn btn-success" onclick="addOption()">
                                <i class="fas fa-plus"></i> Tambah Opsi
                            </button>
                        </div>

                        <!-- Essay Area (hidden by default) -->
                        <div id="essayContainer" style="display: none;">
                            <div class="p-3 rounded mb-3" style="background: #f0f9ff; border: 1.5px dashed #38bdf8;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fas fa-pen-alt" style="color: #0284c7;"></i>
                                    <span class="fw-semibold" style="color: #0284c7;">Soal Essay</span>
                                </div>
                                <p class="text-muted small mb-3">
                                    Soal bertipe essay tidak memerlukan opsi jawaban. Peserta akan menuliskan jawaban secara bebas.
                                </p>
                                <label class="form-label" style="font-size: 13px;">Kunci Jawaban / Rubrik Penilaian <span class="text-muted">(Opsional)</span></label>
                                <textarea name="kunci_essay" class="form-control" rows="3"
                                    placeholder="Tuliskan kunci jawaban atau pedoman penilaian untuk pengajar..."
                                    style="font-size: 13px; resize: vertical;"></textarea>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Soal
                            </button>
                            <a href="{{ route('tugas.show', $sesi->tugas_id) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Session Panel -->
        <div class="col-lg-4">
            <div class="session-panel">
                <div class="session-header">
                    <span>SESI</span>
                    <button type="button" class="btn btn-sm btn-light" style="padding: 4px 12px;">
                        Essay <i class="fas fa-chevron-down"></i>
                    </button>
                </div>

                <div class="session-info">
                    <div class="session-info-item">
                        <span>Jumlah Soal</span>
                        <span>{{ $sesi->jumlah_soal }}</span>
                    </div>
                    <div class="session-info-item">
                        <span>Total Nilai</span>
                        <span>{{ $sesi->soal->sum('poin') }}</span>
                    </div>
                </div>

                <div>
                    <h6 class="fw-bold mb-3">Nomor Soal</h6>
                    <div class="question-numbers">
                        @foreach($sesi->soal as $item)
                            <a href="{{ route('soal.edit', $item->id) }}" class="question-number answered">
                                {{ $item->urutan }}
                            </a>
                        @endforeach
                        <div class="question-number active">
                            {{ $lastUrutan + 1 }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let optionCount = 0;

        // Initialize with 4 default options
        document.addEventListener('DOMContentLoaded', function () {
            for (let i = 0; i < 4; i++) {
                addOption();
            }

            // Update konten on form submit 
            document.getElementById('soalForm').addEventListener('submit', function (e) {
                const editor = document.getElementById('kontenEditor');
                document.getElementById('kontenInput').value = editor.innerHTML;

                // Jika essay, hapus required dari opsi jawaban agar tidak blokir submit
                if (document.getElementById('tipeSoal').value === 'essay') {
                    document.querySelectorAll('#opsiList textarea').forEach(t => t.removeAttribute('required'));
                    document.querySelectorAll('#opsiList input[type="radio"]').forEach(r => r.removeAttribute('required'));
                }
            });

            // Toggle opsi jawaban based on tipe soal
            document.getElementById('tipeSoal').addEventListener('change', function () {
                switchTipeSoal(this.value);
            });
        });

        /* ── Switch Tipe Soal ── */
        function switchTipeSoal(tipe) {
            const opsiContainer = document.getElementById('opsiJawabanContainer');
            const essayContainer = document.getElementById('essayContainer');

            if (tipe === 'essay') {
                // Fade out opsi jawaban
                if (opsiContainer) {
                    opsiContainer.style.transition = 'opacity 0.25s';
                    opsiContainer.style.opacity = '0';
                    setTimeout(() => {
                        opsiContainer.style.display = 'none';
                        opsiContainer.style.opacity = '1';
                    }, 250);
                }
                // Hapus required dari textarea jawaban
                document.querySelectorAll('#opsiList textarea').forEach(t => t.removeAttribute('required'));

                // Tampilkan essay container
                if (essayContainer) {
                    essayContainer.style.display = 'block';
                    essayContainer.style.opacity = '0';
                    essayContainer.style.transition = 'opacity 0.25s';
                    setTimeout(() => { essayContainer.style.opacity = '1'; }, 10);
                }
            } else {
                // Sembunyikan essay container
                if (essayContainer) {
                    essayContainer.style.transition = 'opacity 0.25s';
                    essayContainer.style.opacity = '0';
                    setTimeout(() => {
                        essayContainer.style.display = 'none';
                        essayContainer.style.opacity = '1';
                    }, 250);
                }
                // Tampilkan kembali opsi jawaban
                if (opsiContainer) {
                    opsiContainer.style.display = 'block';
                    opsiContainer.style.opacity = '0';
                    opsiContainer.style.transition = 'opacity 0.25s';
                    setTimeout(() => { opsiContainer.style.opacity = '1'; }, 10);
                }
                // Kembalikan required ke textarea jawaban
                document.querySelectorAll('#opsiList textarea').forEach(t => t.setAttribute('required', ''));
            }
        }

        function execCmd(command) {
            document.execCommand(command, false, null);
        }

        function insertImage() {
            const url = prompt('Masukkan URL gambar:');
            if (url) {
                document.execCommand('insertImage', false, url);
            }
        }

        function addOption() {
            optionCount++;
            const opsiList = document.getElementById('opsiList');
            const optionHtml = `
                    <div class="option-item" id="option${optionCount}">
                        <div class="d-flex align-items-start gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jawaban[${optionCount}][is_correct]" 
                                    id="correct${optionCount}" value="1">
                                <label class="form-check-label" for="correct${optionCount}">
                                    Benar
                                </label>
                            </div>
                            <div class="flex-grow-1">
                                <textarea name="jawaban[${optionCount}][konten]" class="form-control" 
                                    rows="2" placeholder="Masukkan opsi jawaban..." required></textarea>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeOption(${optionCount})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            opsiList.insertAdjacentHTML('beforeend', optionHtml);
        }

        function removeOption(id) {
            const option = document.getElementById('option' + id);
            if (option && document.querySelectorAll('.option-item').length > 2) {
                option.remove();
            } else {
                alert('Minimal harus ada 2 opsi jawaban!');
            }
        }
    </script>
@endpush