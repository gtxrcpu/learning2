@extends('layouts.simple')

@section('title', 'Input Soal (Bulk / Cepat)')

@push('styles')
    <style>
        :root {
            --primary-purple: #5b21b6;
            --secondary-purple: #7c3aed;
            --surface-color: #ffffff;
            --bg-color: #f8fafc;
        }

        body {
            background-color: var(--bg-color);
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            background: var(--surface-color);
            margin-bottom: 24px;
        }

        .card-top-border {
            height: 10px;
            background: linear-gradient(90deg, var(--primary-purple) 0%, var(--secondary-purple) 100%);
            border-radius: 16px 16px 0 0;
        }

        .card-header {
            background: transparent;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 24px;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--secondary-purple) 100%);
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }

        /* Format Guide */
        .format-guide {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 20px;
            font-size: 0.9rem;
            color: #475569;
        }

        .format-guide code {
            background: #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            color: #be185d;
            font-weight: 600;
        }

        /* Editor Area */
        .paste-area {
            min-height: 400px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            font-family: 'Menlo', 'Monaco', 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            resize: vertical;
            background: #fafafa;
        }

        .paste-area:focus {
            outline: none;
            border-color: var(--secondary-purple);
            background: white;
        }

        /* Stats Bar */
        .stats-bar {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 24px;
            display: flex;
            gap: 32px;
            margin-bottom: 24px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Preview Items */
        .preview-question {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
        }

        .preview-question.valid {
            border-left: 5px solid #10b981;
        }

        .preview-question.invalid {
            border-left: 5px solid #ef4444;
        }

        .preview-question h6 {
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.5;
        }

        .preview-answer {
            padding: 10px 16px;
            border: 1px solid #f1f5f9;
            border-radius: 8px;
            margin-bottom: 8px;
            background: #f8fafc;
            display: flex;
            align-items: center;
        }

        .preview-answer.correct {
            border-color: #10b981;
            background: #ecfdf5;
            color: #047857;
            font-weight: 600;
        }

        .preview-errors {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 12px;
            color: #991b1b;
            font-size: 12px;
        }

        /* Sticky Footer */
        .sticky-footer {
            position: sticky;
            bottom: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            margin-top: 32px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4" style="max-width: 1000px;">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Mode Cepat (Bulk Import)</h4>
                <p class="text-muted mb-0">Import banyak soal sekaligus untuk {{ $sesi->nama }}</p>
            </div>
            <a href="{{ route('admin.tugas.edit', $sesi->tugas_id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <form action="{{ route('admin.soal.bulk-store') }}" method="POST" id="bulkForm">
            @csrf
            <input type="hidden" name="sesi_id" value="{{ $sesi->id }}">
            <input type="hidden" name="parsed_questions" id="parsedQuestions">
            <input type="hidden" name="backup_path" id="backupPath">

            <!-- Editor Card -->
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Upload File Soal</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="toggleGuide()">
                            <i class="fas fa-info-circle me-1"></i> Lihat Format
                        </button>
                    </div>

                    <div class="format-guide mb-3" id="formatGuide" style="display: none;">
                        <p class="mb-2 fw-bold">📋 Cara Termudah: Pakai Word!</p>
                        <div class="alert alert-success py-2 px-3 mb-3">
                            <small><i class="fas fa-star me-1"></i> <strong>Rekomendasi:</strong> Ketik di Word, lalu Save
                                As → Plain Text (.txt). Jauh lebih mudah!</small>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white py-2">
                                        <small><strong>✅ Cara Pakai Word (MUDAH)</strong></small>
                                    </div>
                                    <div class="card-body p-3">
                                        <ol class="mb-0 ps-3" style="font-size: 13px;">
                                            <li>Buka Microsoft Word</li>
                                            <li>Ketik soal dengan format:
                                                <pre class="bg-light p-2 rounded mt-1 mb-1" style="font-size: 11px;">PERTANYAAN|A|B|C|D|E|KUNCI
        Ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Bogor||A
        Presiden pertama?|Soekarno|Hatta||||A</pre>
                                            </li>
                                            <li><strong>File → Save As</strong></li>
                                            <li>Pilih: <strong>Plain Text (*.txt)</strong></li>
                                            <li>Upload file .txt ke sini</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-secondary">
                                    <div class="card-header bg-secondary text-white py-2">
                                        <small><strong>Aturan Format</strong></small>
                                    </div>
                                    <div class="card-body p-3">
                                        <ul class="mb-0 ps-3" style="font-size: 13px;">
                                            <li><strong>Pemisah:</strong> Pakai <code>|</code> (Shift + \)</li>
                                            <li><strong>Header:</strong> Baris pertama wajib header</li>
                                            <li><strong>Opsi kosong:</strong> Langsung skip dengan <code>||</code></li>
                                            <li><strong>Minimal:</strong> Pertanyaan + 2 opsi + Kunci</li>
                                            <li><strong>Format:</strong> .txt, .csv, atau .xlsx</li>
                                        </ul>
                                        <div class="alert alert-info py-1 px-2 mt-2 mb-0">
                                            <small><i class="fas fa-keyboard me-1"></i> Tombol <code>|</code> ada di atas
                                                Enter</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-3 rounded border">
                            <small class="text-muted d-block mb-2"><strong>Contoh Isi File:</strong></small>
                            <pre class="bg-white p-2 rounded mb-0" style="font-size: 12px;">PERTANYAAN|A|B|C|D|E|KUNCI
        Ibu kota Indonesia?|Jakarta|Bandung|Surabaya|Bogor||A
        Presiden pertama Indonesia?|Soekarno|Hatta||||A
        2 + 2 = ?|3|4|5|||B
        Warna bendera Indonesia?|Merah Putih|Biru Putih||||A
        Planet terdekat matahari?|Merkurius|Venus|Bumi|||A</pre>
                        </div>
                    </div>

                    <input type="file" class="form-control mb-3" id="uploadFile" accept=".xlsx,.csv,.txt,.docx,.doc">
                    <div class="d-flex justify-content=" between align-items-center">
                        <div class="text-muted small">Minimal 100 soal per sesi untuk performa optimal</div>
                        <button type="button" class="btn btn-primary" id="validateBtn">
                            <i class="fas fa-sync-alt me-2"></i>Validasi & Preview
                        </button>
                    </div>
                </div>
            </div>

            <!-- Preview Section -->
            <div id="previewSection" style="display: none;">
                <h5 class="fw-bold mb-3 px-2">Hasil Preview</h5>

                <!-- Stats -->
                <div class="stats-bar">
                    <div class="stat-item">
                        <div class="stat-value text-primary" id="totalQuestions">0</div>
                        <div class="stat-label">Total Soal</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value text-success" id="validQuestions">0</div>
                        <div class="stat-label">Valid</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value text-danger" id="errorQuestions">0</div>
                        <div class="stat-label">Error</div>
                    </div>
                </div>

                <div id="previewContent"></div>
            </div>

            <!-- Sticky Footer Actions -->
            <div class="sticky-footer" id="actionFooter" style="display: none;">
                <div class="text-muted">
                    <i class="fas fa-check-circle text-success me-1"></i>
                    Siap menyimpan <strong id="readyCount">0</strong> soal valid
                </div>
                <button type="submit" class="btn btn-primary btn-lg shadow-lg">
                    <i class="fas fa-save me-2"></i>Simpan Semua Soal
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        let parsedData = [];

        function toggleGuide() {
            const guide = document.getElementById('formatGuide');
            guide.style.display = guide.style.display === 'none' ? 'block' : 'none';
        }

        const validateBtn = document.getElementById('validateBtn');
        validateBtn.addEventListener('click', async function () {
            const fileInput = document.getElementById('uploadFile');
            const file = fileInput.files[0];
            if (!file) {
                alert('Silakan pilih file Excel/CSV terlebih dahulu!');
                return;
            }

            const formData = new FormData();
            formData.append('file', file);
            formData.append('sesi_id', '{{ $sesi->id }}');
            formData.append('_token', '{{ csrf_token() }}');

            validateBtn.disabled = true;
            validateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';

            try {
                const response = await fetch("{{ route('admin.soal.bulk-validate') }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                    }
                });
                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Validasi gagal');
                }
                parsedData = data.data.items || [];
                document.getElementById('backupPath').value = data.data.backup || '';
                displayPreview();
            } catch (e) {
                alert(e.message || 'Terjadi kesalahan saat validasi');
            } finally {
                validateBtn.disabled = false;
                validateBtn.innerHTML = '<i class="fas fa-sync-alt me-2"></i>Validasi & Preview';
            }
        });

        function displayPreview() {
            const previewSection = document.getElementById('previewSection');
            const previewContent = document.getElementById('previewContent');
            const actionFooter = document.getElementById('actionFooter');

            if (parsedData.length === 0) {
                previewSection.style.display = 'none';
                actionFooter.style.display = 'none';
                return;
            }

            let html = '';
            let validCount = 0;
            let errorCount = 0;

            parsedData.forEach(q => {
                if (q.valid) validCount++;
                else errorCount++;

                html += `
                                    <div class="preview-question ${q.valid ? 'valid' : 'invalid'}">
                                        <h6><span class="badge ${q.valid ? 'bg-success' : 'bg-danger'} me-2">No. ${q.number}</span> ${q.text}</h6>
                                        <div class="ps-3">
                                            ${q.options.map((opt, i) => `
                                                <div class="preview-answer ${i === q.answer ? 'correct' : ''}">
                                                    <span class="fw-bold me-2">${'ABCDE'[i]}.</span> ${opt}
                                                    ${i === q.answer ? '<i class="fas fa-check-circle ms-auto text-success"></i>' : ''}
                                                </div>
                                            `).join('')}
                                        </div>
                                        ${q.errors && q.errors.length > 0 ? `<div class="preview-errors">${q.errors.join(' • ')}</div>` : ''}
                                    </div>
                                `;
            });

            previewContent.innerHTML = html;
            previewSection.style.display = 'block';

            // Update Stats
            document.getElementById('totalQuestions').textContent = parsedData.length;
            document.getElementById('validQuestions').textContent = validCount;
            document.getElementById('errorQuestions').textContent = errorCount;

            // Handle Footer
            if (validCount > 0) {
                actionFooter.style.display = 'flex';
                document.getElementById('readyCount').textContent = validCount;
                document.getElementById('parsedQuestions').value = JSON.stringify(parsedData);
            } else {
                actionFooter.style.display = 'none';
            }

            // Scroll to preview
            previewSection.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endpush