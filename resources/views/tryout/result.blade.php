@extends('layouts.main')

@section('title', 'Hasil Tryout - ' . $tugas->judul)

@push('styles')
    <style>
        body { background-color: #f8fafc; }

        /* ── Sidebar ── */
        .result-sidebar {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 25px;
            position: sticky;
            top: 20px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .score-circle {
            width: 150px; height: 150px;
            border-radius: 50%;
            background: var(--score-gradient);
            color: white;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px var(--score-shadow);
        }
        .score-value { font-size: 48px; font-weight: 800; line-height: 1; }
        .score-label { font-size: 14px; opacity: 0.9; }

        /* ── Stats ── */
        .stats-mini-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px; margin-bottom: 25px;
        }
        .stat-item-mini {
            background: #f1f5f9; padding: 15px;
            border-radius: 12px; text-align: center;
        }
        .stat-val { font-weight: 700; font-size: 18px; color: #1e293b; }
        .stat-lbl { font-size: 12px; color: #64748b; }

        /* ── Nav Grid ── */
        .nav-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px; margin-top: 20px;
        }
        .nav-box {
            aspect-ratio: 1;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px; font-weight: 600; font-size: 14px;
            text-decoration: none; transition: all 0.2s;
        }
        .nav-box.correct  { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .nav-box.correct:hover { background: #166534; color: white; }
        .nav-box.incorrect { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .nav-box.incorrect:hover { background: #991b1b; color: white; }

        /* ── Question Card ── */
        .question-card {
            background: white; border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            padding: 0; margin-bottom: 20px;
            border-left: 5px solid transparent;
            transition: box-shadow 0.25s, transform 0.2s;
            overflow: hidden; position: relative;
        }
        .question-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.09); }

        /* ── Clickable header ── */
        .q-card-header {
            padding: 20px 25px 16px;
            cursor: pointer; user-select: none;
            display: flex; flex-direction: column; gap: 12px;
            position: relative;
        }
        .q-card-header::after {
            content: ''; position: absolute; inset: 0;
            background: rgba(99,102,241,0); transition: background 0.2s;
            pointer-events: none;
        }
        .q-card-header:hover::after   { background: rgba(99,102,241,0.03); }
        .q-card-header.ripple-active::after { background: rgba(99,102,241,0.08); }

        /* ── Collapsible body ── */
        .q-card-body {
            padding: 0 25px; overflow: hidden;
            max-height: 0;
            transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1),
                        padding 0.3s ease, opacity 0.3s ease;
            opacity: 0;
        }
        .q-card-body.expanded { max-height: 4000px; padding: 0 25px 20px; opacity: 1; }

        /* ── Chevron indicator ── */
        .q-expand-indicator {
            display: flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; border-radius: 50%;
            background: #f1f5f9; color: #64748b; font-size: 12px;
            flex-shrink: 0; transition: transform 0.3s, background 0.2s, color 0.2s;
        }
        .question-card.is-open .q-expand-indicator {
            transform: rotate(180deg); background: #6366f1; color: white;
        }

        .question-card.status-correct  { border-left-color: #10b981; }
        .question-card.status-correct.is-open  { box-shadow: 0 8px 32px rgba(16,185,129,0.12); }
        .question-card.status-incorrect { border-left-color: #ef4444; }
        .question-card.status-incorrect.is-open { box-shadow: 0 8px 32px rgba(239,68,68,0.1); }

        .q-pembahasan-hint {
            font-size: 12px; color: #94a3b8;
            display: flex; align-items: center; gap: 5px;
        }
        .question-card.is-open .q-pembahasan-hint { display: none; }

        .q-header { display: flex; justify-content: space-between; margin-bottom: 20px; }

        /* ── Answer blocks ── */
        .answer-block {
            background: #f8fafc; border-radius: 12px;
            padding: 15px; margin-top: 15px; border: 1px solid #e2e8f0;
        }
        .answer-block.user-correct { background: #f0fdf4; border-color: #bbf7d0; }
        .answer-block.user-wrong   { background: #fef2f2; border-color: #fecaca; }
        .answer-label {
            font-size: 12px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 8px; display: block;
        }

        /* ── Action buttons ── */
        .btn-action {
            display: block; width: 100%; padding: 15px;
            border-radius: 12px; font-weight: 600;
            text-align: center; transition: all 0.2s; margin-bottom: 15px;
        }

        /* ── Mobile ── */
        @media (max-width: 991px) {
            .result-sidebar { position: relative; top: 0; margin-bottom: 30px; }
            .nav-grid { grid-template-columns: repeat(10, 1fr); }
        }

        /* ── Pembahasan ── */
        .pembahasan-wrapper { margin-top: 16px; border-top: 2px dashed #e2e8f0; padding-top: 14px; }
        .pembahasan-toggle-btn { display: none !important; }
        .pembahasan-per-opsi { display: flex; flex-direction: column; gap: 10px; }

        .pembahasan-opsi-item {
            border-radius: 10px; padding: 12px 14px;
            border: 1.5px solid #e2e8f0; background: white;
            transition: box-shadow 0.2s;
        }
        .pembahasan-opsi-item:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .pembahasan-opsi-item.opsi-correct       { border-color: #86efac; background: #f0fdf4; }
        .pembahasan-opsi-item.opsi-wrong-picked  { border-color: #fca5a5; background: #fff1f2; }
        .pembahasan-opsi-item.opsi-neutral       { opacity: 0.85; }

        .opsi-header { display: flex; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
        .opsi-letter {
            width: 28px; height: 28px; border-radius: 50%;
            background: #e2e8f0; display: flex;
            align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; flex-shrink: 0;
        }
        .opsi-correct .opsi-letter      { background: #bbf7d0; color: #166534; }
        .opsi-wrong-picked .opsi-letter { background: #fecaca; color: #991b1b; }
        .opsi-konten { flex: 1; font-size: 14px; line-height: 1.5; padding-top: 4px; }
        .opsi-badges { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }

        .badge-pill {
            font-size: 11px; font-weight: 600;
            padding: 3px 10px; border-radius: 99px;
            display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;
        }
        .badge-correct        { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .badge-wrong          { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .badge-correct-picked { background: #bbf7d0; color: #14532d; border: 1px solid #4ade80; }

        .opsi-pembahasan-text {
            margin-top: 10px; padding: 10px 12px;
            background: rgba(255,255,255,0.7); border-radius: 8px;
            border-left: 3px solid #60a5fa; font-size: 14px; line-height: 1.65;
        }
        .opsi-pembahasan-label {
            display: block; font-size: 12px; font-weight: 700;
            color: #3b82f6; margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .pembahasan-global {
            background: white; border: 1.5px solid #c7d2fe;
            border-radius: 10px; padding: 16px;
        }
        .pembahasan-global-label {
            font-weight: 700; font-size: 14px; color: #4338ca;
            margin-bottom: 10px; display: flex; align-items: center;
        }

        .pembahasan-body-inner {
            border: 1.5px solid #fcd34d; border-radius: 10px;
            padding: 16px; background: #fffbeb;
        }

        .rich-html-content { line-height: 1.7; font-size: 14px; color: #374151; word-break: break-word; }
        .rich-html-content p        { margin-bottom: 0.5rem; }
        .rich-html-content ul,
        .rich-html-content ol       { padding-left: 1.5rem; }
        .rich-html-content img      { max-width: 100%; border-radius: 8px; margin: 8px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .rich-html-content video    { max-width: 100%; border-radius: 8px; }

        .no-pembahasan-note {
            margin-top: 16px; font-size: 12px; color: #94a3b8;
            font-style: italic; padding: 8px 12px;
            background: #f8fafc; border-radius: 8px; border: 1px dashed #cbd5e1;
        }

        /* ── Toolbar ── */
        .soal-list-toolbar {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-bottom: 16px; flex-wrap: wrap; gap: 10px;
        }
        .soal-list-toolbar .toolbar-info { font-size: 13px; color: #64748b; font-weight: 500; }
        .toolbar-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-toolbar {
            padding: 6px 14px; border-radius: 8px;
            font-size: 13px; font-weight: 600;
            border: 1.5px solid #e2e8f0; background: white;
            color: #475569; cursor: pointer; transition: all 0.2s;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-toolbar:hover  { background: #6366f1; color: white; border-color: #6366f1; }
        .btn-toolbar.active { background: #6366f1; color: white; border-color: #6366f1; }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        <div class="row g-4">
            <!-- Sidebar (Left) -->
            <div class="col-lg-4">
                <div class="result-sidebar">
                    <h5 class="fw-bold mb-4 text-center">{{ $tugas->judul }}</h5>

                    <!-- Score Circle -->
                    <div class="score-circle" style="
                        --score-gradient: {{ $tryoutSiswa->total_nilai >= 700
                            ? 'linear-gradient(135deg, #10b981 0%, #059669 100%)'
                            : 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)' }};
                        --score-shadow: {{ $tryoutSiswa->total_nilai >= 700
                            ? 'rgba(16, 185, 129, 0.4)'
                            : 'rgba(245, 158, 11, 0.4)' }};">
                        <span class="score-value">{{ number_format($tryoutSiswa->total_nilai, 0) }}</span>
                        <span class="score-label">Skor Akhir</span>
                    </div>

                    <div class="text-center mb-3"><small class="text-muted">Skala: 0-1000</small></div>

                    <div class="text-center mb-4">
                        @if($tryoutSiswa->status == 'timeout')
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Waktu Habis</span>
                        @elseif($tryoutSiswa->status == 'diskualifikasi')
                            <span class="badge bg-danger px-3 py-2 rounded-pill">Diskualifikasi</span>
                        @else
                            <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                        @endif
                    </div>

                    <!-- Mini Stats -->
                    <div class="stats-mini-grid">
                        <div class="stat-item-mini">
                            <div class="stat-val text-success">{{ $benarCount }}</div>
                            <div class="stat-lbl">Benar</div>
                        </div>
                        <div class="stat-item-mini">
                            <div class="stat-val text-danger">{{ $salahCount }}</div>
                            <div class="stat-lbl">Salah</div>
                        </div>
                        <div class="stat-item-mini">
                            <div class="stat-val">
                                @php
                                    $diffInSeconds = $tryoutSiswa->waktu_mulai->diffInSeconds($tryoutSiswa->waktu_selesai);
                                    $jam = floor($diffInSeconds / 3600);
                                    $mnt = floor(($diffInSeconds % 3600) / 60);
                                    $dtk = $diffInSeconds % 60;
                                    if ($jam > 0)       echo $jam . 'j ' . $mnt . 'm';
                                    elseif ($mnt > 0)   echo $mnt . 'm ' . $dtk . 'd';
                                    else                echo $dtk . 'd';
                                @endphp
                            </div>
                            <div class="stat-lbl">Durasi</div>
                        </div>
                        <div class="stat-item-mini">
                            <div class="stat-val">{{ $totalSoal }}</div>
                            <div class="stat-lbl">Total Soal</div>
                        </div>
                    </div>

                    <!-- Per-Materi -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3 small text-uppercase text-muted">Skor Per Materi</h6>
                        @if(isset($materiScores) && count($materiScores) > 0)
                            <div class="materi-breakdown">
                                @foreach($materiScores as $materi)
                                    <div class="materi-item mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold">{{ $materi['kode'] }} - {{ $materi['nama'] }}</span>
                                            <span class="text-muted small">{{ $materi['skor'] }} <small>({{ $materi['benar'] }}/{{ $materi['total'] }})</small></span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar materi-progress" data-percent="{{ $materi['percent'] }}" role="progressbar"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small">Data per-materi tidak tersedia untuk tryout ini.</p>
                        @endif
                    </div>

                    <!-- Chart -->
                    <div class="mb-4" style="height: 180px; position: relative;">
                        <canvas id="scoreChart" data-benar="{{ $benarCount }}" data-salah="{{ $salahCount }}"></canvas>
                    </div>

                    <!-- Nav Grid -->
                    <h6 class="fw-bold mb-3 small text-uppercase text-muted">Navigasi Soal</h6>
                    <div class="nav-grid">
                        @foreach($results as $res)
                            <a href="#soal-{{ $res['nomor'] }}"
                               class="nav-box {{ $res['is_correct'] ? 'correct' : 'incorrect' }}"
                               title="Soal {{ $res['nomor'] }}">
                                {{ $res['nomor'] }}
                            </a>
                        @endforeach
                    </div>

                    <hr class="my-4">

                    <a href="{{ route('tryout.cover', $tugas->id) }}" class="btn btn-primary btn-action text-white">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Halaman Tryout
                    </a>
                    <button class="btn btn-light btn-action text-muted" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> Cetak Hasil
                    </button>
                </div>
            </div>

            <!-- Detail Content (Right) -->
            <div class="col-lg-8">
                <!-- Toolbar -->
                <div class="soal-list-toolbar">
                    <span class="toolbar-info">
                        <i class="fas fa-list-ol me-1"></i>
                        {{ $totalSoal }} soal &bull; {{ $benarCount }} benar &bull; {{ $salahCount }} salah
                    </span>
                    <div class="toolbar-actions">
                        <button class="btn-toolbar" onclick="expandAll()">
                            <i class="fas fa-expand-alt"></i> Buka Semua
                        </button>
                        <button class="btn-toolbar" onclick="collapseAll()">
                            <i class="fas fa-compress-alt"></i> Tutup Semua
                        </button>
                        <button class="btn-toolbar" id="btnExclusive" onclick="toggleExclusive(this)"
                                title="Mode Eksklusif: hanya satu soal terbuka sekaligus">
                            <i class="fas fa-layer-group"></i> Eksklusif
                        </button>
                    </div>
                </div>

                @foreach($results as $result)
                    @php
                        $pb            = $result['pembahasan'];
                        $tipe          = $result['soal']->tipe;
                        $hasGlobal     = !empty($pb['global']);
                        $hasPerOpsi    = $tipe === 'pilihan_ganda'
                                         && collect($pb['per_opsi'])->filter(fn($o) => !empty($o['pembahasan']))->isNotEmpty();
                        $hasPembahasan = $hasGlobal || $hasPerOpsi;
                    @endphp

                    <div id="soal-{{ $result['nomor'] }}"
                         class="question-card {{ $result['is_correct'] ? 'status-correct' : 'status-incorrect' }}"
                         data-nomor="{{ $result['nomor'] }}"
                         data-has-pembahasan="{{ $hasPembahasan ? 'true' : 'false' }}">

                        {{-- ── Clickable Header ── --}}
                        <div class="q-card-header" onclick="toggleCard(this.closest('.question-card'))">
                            <div class="q-header">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-light text-dark border">Soal No. {{ $result['nomor'] }}</span>
                                    @if($hasPembahasan)
                                        <span class="badge"
                                              style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;font-size:11px;">
                                            <i class="fas fa-lightbulb me-1"></i>Ada Pembahasan
                                        </span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if($result['is_correct'])
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                            <i class="fas fa-check me-1"></i> Benar (+{{ $result['poin'] }} Poin)
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                            <i class="fas fa-times me-1"></i> Salah (0 Poin)
                                        </span>
                                    @endif
                                    <span class="q-expand-indicator">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="text-dark" style="font-size:1.05rem;line-height:1.6;pointer-events:none;">
                                {!! $result['soal']->konten !!}
                            </div>

                            <div class="q-pembahasan-hint">
                                <i class="fas fa-hand-pointer"></i>
                                Klik untuk melihat jawaban{{ $hasPembahasan ? ' & pembahasan' : '' }}
                            </div>
                        </div>

                        {{-- ── Collapsible Body ── --}}
                        <div class="q-card-body">

                            {{-- Answer blocks --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="answer-block {{ $result['is_correct'] ? 'user-correct' : 'user-wrong' }} h-100">
                                        <span class="answer-label {{ $result['is_correct'] ? 'text-success' : 'text-danger' }}">Jawaban Anda</span>
                                        <div class="fw-medium">
                                            @php
                                                $jawabanSiswa = $result['jawaban_siswa'];
                                                $displaySiswa = 'Tidak dijawab';
                                                if (is_object($jawabanSiswa))                         $displaySiswa = $jawabanSiswa->konten;
                                                elseif (is_string($jawabanSiswa) && $jawabanSiswa)   $displaySiswa = $jawabanSiswa;
                                            @endphp
                                            {!! $displaySiswa !!}
                                        </div>
                                    </div>
                                </div>

                                @if($tipe == 'pilihan_ganda')
                                    <div class="col-md-6">
                                        <div class="answer-block h-100" style="background:#f0f9ff;border-color:#bae6fd;">
                                            <span class="answer-label text-primary">Kunci Jawaban</span>
                                            <div class="fw-medium text-dark">
                                                @if(is_string($result['jawaban_benar']))
                                                    {{ $result['jawaban_benar'] }}
                                                @elseif(is_object($result['jawaban_benar']))
                                                    {{ $result['jawaban_benar']->konten }}
                                                @else
                                                    Tidak tersedia
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <div class="answer-block h-100 bg-light">
                                            <span class="answer-label text-muted">Kunci Jawaban</span>
                                            <div class="text-muted fst-italic">Jawaban essay dinilai manual.</div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- ── Pembahasan ── --}}
                            @if($hasPembahasan)
                                <div class="pembahasan-wrapper">
                                    <div class="pembahasan-body-inner">

                                        {{-- Per-option (pilihan_ganda only) --}}
                                        @if($tipe === 'pilihan_ganda' && count($pb['per_opsi']) > 0)
                                            @php $letters = ['A','B','C','D','E','F','G','H','I','J']; @endphp
                                            <div class="pembahasan-per-opsi">
                                                @foreach($pb['per_opsi'] as $oi => $opsi)
                                                    @php
                                                        $isBenar   = $opsi['is_correct'];
                                                        $dipilih   = $opsi['dipilih'];
                                                        $opsiClass = $isBenar ? 'opsi-correct'
                                                                   : ($dipilih ? 'opsi-wrong-picked' : 'opsi-neutral');
                                                    @endphp
                                                    <div class="pembahasan-opsi-item {{ $opsiClass }}">
                                                        <div class="opsi-header">
                                                            <span class="opsi-letter">{{ $letters[$oi] ?? ($oi+1) }}</span>
                                                            <span class="opsi-konten">{!! $opsi['konten'] !!}</span>
                                                            <span class="opsi-badges">
                                                                @if($isBenar)
                                                                    <span class="badge-pill badge-correct">
                                                                        <i class="fas fa-check-circle"></i> Jawaban Benar
                                                                    </span>
                                                                @endif
                                                                @if($dipilih && !$isBenar)
                                                                    <span class="badge-pill badge-wrong">
                                                                        <i class="fas fa-times-circle"></i> Kamu Pilih
                                                                    </span>
                                                                @elseif($dipilih && $isBenar)
                                                                    <span class="badge-pill badge-correct-picked">
                                                                        <i class="fas fa-star"></i> Kamu Pilih ✓
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        </div>
                                                        @if(!empty($opsi['pembahasan']))
                                                            <div class="opsi-pembahasan-text">
                                                                <span class="opsi-pembahasan-label">
                                                                    <i class="fas fa-info-circle me-1"></i>Penjelasan:
                                                                </span>
                                                                <div class="rich-html-content">{!! $opsi['pembahasan'] !!}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- Global pembahasan --}}
                                        @if($hasGlobal)
                                            <div class="pembahasan-global {{ $tipe === 'pilihan_ganda' && $hasPerOpsi ? 'mt-3' : '' }}">
                                                <div class="pembahasan-global-label">
                                                    <i class="fas fa-book-open me-2"></i>
                                                    {{ $tipe === 'essay' ? 'Panduan Penilaian & Kriteria Jawaban' : 'Pembahasan Lengkap' }}
                                                </div>
                                                <div class="rich-html-content">{!! $pb['global'] !!}</div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @else
                                <div class="no-pembahasan-note">
                                    <i class="fas fa-clock me-1"></i> Pembahasan belum tersedia untuk soal ini.
                                </div>
                            @endif

                        </div>{{-- /q-card-body --}}

                    </div>{{-- /question-card --}}
                @endforeach

                <div class="text-center py-5 text-muted">
                    <small>— Akhir dari daftar soal —</small>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        /* ── Card Toggle System (global scope so onclick="" works) ── */
        let exclusiveMode = false;

        function toggleCard(card) {
            const isOpen = card.classList.contains('is-open');
            const hdr    = card.querySelector('.q-card-header');
            hdr.classList.add('ripple-active');
            setTimeout(() => hdr.classList.remove('ripple-active'), 300);
            if (isOpen) {
                closeCard(card);
            } else {
                if (exclusiveMode) {
                    document.querySelectorAll('.question-card.is-open').forEach(c => {
                        if (c !== card) closeCard(c);
                    });
                }
                openCard(card);
            }
        }

        function openCard(card) {
            const body = card.querySelector('.q-card-body');
            card.classList.add('is-open');
            body.classList.add('expanded');
            body.style.maxHeight = body.scrollHeight + 'px';
            body.addEventListener('transitionend', () => {
                if (card.classList.contains('is-open')) body.style.maxHeight = 'none';
            }, { once: true });
        }

        function closeCard(card) {
            const body = card.querySelector('.q-card-body');
            body.style.maxHeight = body.scrollHeight + 'px';
            requestAnimationFrame(() => {
                body.classList.remove('expanded');
                body.style.maxHeight = '0';
            });
            card.classList.remove('is-open');
        }

        function expandAll() {
            document.querySelectorAll('.question-card:not(.is-open)').forEach(openCard);
        }

        function collapseAll() {
            document.querySelectorAll('.question-card.is-open').forEach(closeCard);
        }

        function toggleExclusive(btn) {
            exclusiveMode = !exclusiveMode;
            btn.classList.toggle('active', exclusiveMode);
            if (exclusiveMode) {
                [...document.querySelectorAll('.question-card.is-open')]
                    .forEach((c, i) => { if (i > 0) closeCard(c); });
            }
        }

        function togglePembahasan() { /* legacy no-op */ }

        /* ── Init ── */
        document.addEventListener('DOMContentLoaded', function () {

            /* Chart */
            const chartEl = document.getElementById('scoreChart');
            if (chartEl) {
                new Chart(chartEl.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Benar', 'Salah'],
                        datasets: [{
                            data: [Number(chartEl.dataset.benar || 0), Number(chartEl.dataset.salah || 0)],
                            backgroundColor: ['#10b981', '#ef4444'],
                            borderWidth: 0, hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8 } } },
                        cutout: '70%'
                    }
                });
            }

            /* Progress bars */
            document.querySelectorAll('.materi-progress').forEach(bar => {
                bar.style.width    = (bar.dataset.percent || '0') + '%';
                bar.style.background = 'linear-gradient(90deg, #5b21b6, #7c3aed)';
            });

            /* Sidebar nav */
            document.querySelectorAll('a[href^="#soal-"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (!target) return;
                    if (!target.classList.contains('is-open')) toggleCard(target);
                    setTimeout(() => target.scrollIntoView({ behavior: 'smooth', block: 'start' }), 60);
                });
            });
        });
    </script>
@endpush
