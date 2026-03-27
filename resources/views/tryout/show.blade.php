@extends('layouts.simple')

@section('title', 'Tryout - ' . ($tugas->judul ?? 'Ujian'))

@push('styles')
    <style>
        /* Modern Professional Color Scheme */
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary: #0d9488;
            --accent: #f97316;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --neutral-50: #f8fafc;
            --neutral-100: #f1f5f9;
            --neutral-200: #e2e8f0;
            --neutral-300: #cbd5e1;
            --neutral-600: #475569;
            --neutral-700: #334155;
            --neutral-900: #0f172a;
        }

        body {
            background: var(--neutral-50);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Clean Modern Timer */
        .timer-box {
            background: white;
            border: 2px solid var(--primary);
            color: var(--neutral-900);
            padding: 20px 24px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .timer-box:hover {
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
            transform: translateY(-1px);
        }

        .timer-display {
            font-size: 42px;
            font-weight: 700;
            font-family: 'SF Mono', 'Consolas', monospace;
            letter-spacing: 3px;
            color: var(--primary);
            line-height: 1;
        }

        .timer-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--neutral-600);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .timer-warning {
            border-color: var(--danger);
            animation: pulse-border 1.5s ease-in-out infinite;
        }

        .timer-warning .timer-display {
            color: var(--danger);
        }

        @keyframes pulse-border {

            0%,
            100% {
                border-color: var(--danger);
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            50% {
                border-color: #fca5a5;
                box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
            }
        }

        /* Modern Question Card */
        .question-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--neutral-200);
        }

        .question-header {
            background: var(--primary);
            color: white;
            padding: 16px 24px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .question-header i {
            font-size: 16px;
        }

        .question-content {
            padding: 28px;
            min-height: 300px;
        }

        .question-text {
            font-size: 16px;
            line-height: 1.7;
            color: var(--neutral-900);
            margin-bottom: 28px;
            font-weight: 400;
        }

        /* Clean Answer Options */
        .answer-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .answer-option {
            background: white;
            padding: 16px 20px;
            border-radius: 10px;
            border: 2px solid var(--neutral-200);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .answer-option:hover {
            border-color: var(--primary-light);
            background: var(--neutral-50);
            transform: translateX(2px);
        }

        .answer-option.selected {
            background: #eff6ff;
            border-color: var(--primary);
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.1);
        }

        .answer-radio {
            width: 20px;
            height: 20px;
            border: 2px solid var(--neutral-300);
            border-radius: 50%;
            position: relative;
            flex-shrink: 0;
            transition: all 0.2s;
        }

        .answer-radio::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
            transition: transform 0.2s;
        }

        .answer-option input[type="radio"] {
            display: none;
        }

        .answer-option.selected .answer-radio {
            border-color: var(--primary);
        }

        .answer-option.selected .answer-radio::after {
            transform: translate(-50%, -50%) scale(1);
        }

        .answer-label {
            flex: 1;
            font-size: 15px;
            color: var(--neutral-700);
            cursor: pointer;
            user-select: none;
            line-height: 1.5;
        }

        .answer-option.selected .answer-label {
            color: var(--primary-dark);
            font-weight: 500;
        }

        /* Navigation Buttons */
        .navigation-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--neutral-200);
        }

        .nav-btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
        }

        .nav-btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.3);
        }

        .nav-btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(37, 99, 235, 0.3);
            color: white;
        }

        .nav-btn-secondary {
            background: white;
            color: var(--neutral-600);
            border: 2px solid var(--neutral-200);
        }

        .nav-btn-secondary:hover {
            background: var(--neutral-50);
            border-color: var(--neutral-300);
            color: var(--neutral-700);
        }

        /* Modern Navigation Panel */
        .nav-panel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 20px;
            border: 1px solid var(--neutral-200);
        }

        .nav-panel-header {
            background: var(--primary);
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nav-panel-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--neutral-700);
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .question-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .question-num {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px solid var(--neutral-200);
            border-radius: 8px;
            font-weight: 600;
            color: var(--neutral-600);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            font-size: 13px;
        }

        .question-num:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: scale(1.05);
            background: var(--neutral-50);
        }

        .question-num.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
        }

        .question-num.answered {
            background: var(--success);
            color: white;
            border-color: var(--success);
        }

        .question-num.answered:hover {
            background: #059669;
        }

        .question-num.marked {
            background: var(--accent) !important;
            color: white;
            border-color: var(--accent) !important;
        }

        .question-num.marked:hover {
            background: #ea580c !important;
        }

        .question-num.answered.marked {
            background: var(--success) !important;
            border: 3px solid var(--accent) !important;
            box-shadow: 0 0 0 2px white;
        }

        .progress-card {
            background: white;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--neutral-200);
            margin-bottom: 16px;
        }

        .progress-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .progress-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: var(--neutral-600);
        }

        .progress-meta {
            font-size: 12px;
            font-weight: 600;
            color: var(--neutral-900);
        }

        .progress-bar {
            height: 8px;
            border-radius: 999px;
            background: var(--neutral-200);
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--primary);
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .progress-foot {
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
        }

        .quiz-panel {
            background: #0f172a;
            color: white;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .quiz-panel-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            opacity: 0.7;
            margin-bottom: 12px;
        }

        .quiz-score {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .quiz-score-item {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 12px;
            text-align: center;
        }

        .quiz-score-value {
            font-size: 22px;
            font-weight: 800;
        }

        .quiz-score-label {
            font-size: 11px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            opacity: 0.7;
        }

        .quiz-badges {
            margin-top: 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .quiz-badge {
            background: rgba(255, 255, 255, 0.12);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .quiz-toast {
            position: fixed;
            bottom: 24px;
            left: 24px;
            background: #111827;
            color: white;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 600;
            display: none;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .filter-chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .chip {
            border: 1px solid #e5e7eb;
            background: white;
            color: #6b7280;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 600;
            cursor: pointer;
        }

        .chip.active {
            background: var(--purple-gradient);
            color: white;
            border-color: transparent;
        }

        /* Progress Stats */
        .progress-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .stat-item {
            text-align: center;
            padding: 12px;
            background: #f9fafb;
            border-radius: 10px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-purple);
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        /* Mark Button */
        .btn-mark {
            background: white;
            color: var(--accent);
            border: 2px solid var(--accent);
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn-mark:hover {
            background: var(--accent);
            color: white;
        }

        .btn-mark.marked {
            background: var(--accent);
            color: white;
        }

        /* Finish Button */
        .btn-finish {
            background: var(--success);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            font-size: 15px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
            transition: all 0.2s;
        }

        .btn-finish:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            color: white;
        }

        /* Security Blocker */
        #security-blocker {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.95) 0%, rgba(30, 64, 175, 0.97) 100%);
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .security-content {
            max-width: 500px;
            padding: 40px;
        }

        .security-icon {
            font-size: 64px;
            margin-bottom: 24px;
            color: #fbbf24;
        }

        .security-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .security-text {
            font-size: 15px;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 32px;
        }

        .btn-start-exam {
            background: white;
            color: var(--primary-purple);
            padding: 16px 40px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            transition: all 0.2s;
        }

        .btn-start-exam:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        /* Violation Toast */
        .violation-toast {
            position: fixed;
            top: 24px;
            right: 24px;
            background: var(--danger-red);
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            z-index: 10000;
            display: none;
            font-weight: 600;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(0);
            }
        }

        /* Essay Textarea */
        .essay-textarea {
            width: 100%;
            min-height: 200px;
            padding: 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            line-height: 1.6;
            resize: vertical;
            transition: all 0.2s;
        }

        .essay-textarea:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(91, 33, 182, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navigation-actions {
                flex-wrap: wrap;
                gap: 8px;
            }

            .navigation-actions .nav-btn {
                flex: 1;
                justify-content: center;
                padding: 12px 10px;
                font-size: 13.5px;
                white-space: nowrap;
                margin: 0 !important;
            }

            .navigation-actions .nav-btn[data-action="save-essay"] {
                flex-basis: 100%;
                order: -1;
                margin-bottom: 8px !important;
                padding: 14px 10px;
            }

            .timer-display {
                font-size: 36px;
            }

            .question-content {
                padding: 20px 16px;
            }

            .question-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .nav-panel {
                position: static;
                margin-top: 24px;
            }

            .progress-card {
                margin-top: 16px;
            }
        }

        /* Mobile Scroll & Floating Question Btn */
        .mobile-q-scroll {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding-bottom: 10px;
            scrollbar-width: none;
        }

        .mobile-q-scroll::-webkit-scrollbar {
            display: none;
        }

        .mobile-q-bubble {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            border: 2px solid var(--neutral-200);
            background: white;
            color: var(--neutral-600);
            transition: all 0.2s;
        }

        .mobile-q-bubble.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }

        .mobile-q-bubble.answered {
            background: var(--success);
            color: white;
            border-color: var(--success);
        }

        .mobile-q-bubble.marked {
            background: var(--accent) !important;
            color: white;
            border-color: var(--accent) !important;
        }

        .mobile-q-bubble.answered.marked {
            border: 3px solid var(--accent) !important;
            box-shadow: 0 0 0 2px white;
            background: var(--success) !important;
        }

        .slider-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 12px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--neutral-200);
            margin-bottom: 16px;
        }

        .slider-btn {
            background: var(--neutral-100);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--neutral-600);
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .slider-btn:hover {
            background: var(--primary-light);
            color: white;
        }

        .floating-q-btn {
            position: fixed;
            bottom: 30px;
            right: 24px;
            z-index: 1040;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
            border: none;
            background: var(--primary);
            color: white;
            transition: transform 0.2s;
        }

        .floating-q-btn:active {
            transform: scale(0.95);
        }

        .offcanvas-q-grid .question-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            padding: 10px;
        }

        .offcanvas-q-grid .question-num {
            height: 52px;
            border-radius: 12px;
            font-size: 16px;
            width: 100%;
            aspect-ratio: auto;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
    </style>
@endpush

@section('content')
    @php
        $answeredCount = count($userAnswers);
        $totalSoal = $sesi->jumlah_soal;
        $progressPercent = $totalSoal > 0 ? round(($answeredCount / $totalSoal) * 100) : 0;
        $prevUrl = $currentNumber > 1 ? route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $currentNumber - 1]) : '';
        $nextUrl = $currentNumber < $sesi->jumlah_soal ? route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $currentNumber + 1]) : '';
    @endphp
    @if($tugas->tipe === 'ujian')
        <div id="security-blocker" style="display: flex;">
            <div class="security-content">
                <div class="security-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h2 class="security-title">Mode Ujian Aman</h2>
                <p class="security-text">
                    Sistem anti-cheat aktif. Dilarang membuka tab lain atau aplikasi lain selama ujian.
                    Pelanggaran akan tercatat otomatis.
                </p>
                <button onclick="startExamSecurity()" class="btn-start-exam">
                    <i class="fas fa-play me-2"></i>Mulai Ujian
                </button>
            </div>
        </div>

        <div id="violation-toast" class="violation-toast">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <span id="violation-message">Pelanggaran terdeteksi!</span>
        </div>
    @endif

    @if($tugas->tipe === 'quiz')
        <div id="quiz-toast" class="quiz-toast"></div>
    @endif

    <div class="container-fluid" style="padding: 24px;">
        <div class="row">
            <!-- Full Width Question Column -->
            <div class="col-lg-10 mx-auto">
                <!-- Enhanced Timer -->
                <div class="timer-box" id="timerBox">
                    <div class="timer-label">Sisa Waktu</div>
                    <div class="timer-display" id="timerDisplay">
                        {{ floor($tryoutSiswa->sisa_waktu / 60) }}:{{ str_pad($tryoutSiswa->sisa_waktu % 60, 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
                <div class="mb-3">
                    <span class="badge-status badge-available">{{ strtoupper($tugas->tipe) }}</span>
                </div>
                <div class="progress-card">
                    <div class="progress-head">
                        <div class="progress-title">Progress</div>
                        <div class="progress-meta" id="progressMeta">{{ $answeredCount }}/{{ $totalSoal }}</div>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-bar-fill" id="progressFill" style="width: {{ $progressPercent }}%;"></div>
                    </div>
                    <div class="progress-foot">
                        <span id="progressPercent">{{ $progressPercent }}%</span>
                        @if($tugas->tipe === 'quiz')
                            <span id="quizStreakLabel">Streak 0</span>
                        @endif
                    </div>
                </div>

                <!-- Horizontal Scroll Navigation with Arrows -->
                <div class="d-block mb-3">
                    <div class="slider-wrapper">
                        <button type="button" class="slider-btn"
                            onclick="document.getElementById('mobileQScroll').scrollBy({left: -150, behavior: 'smooth'})">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="mobile-q-scroll" id="mobileQScroll">
                            @foreach($sesi->soal as $item)
                                <a href="{{ route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $item->urutan]) }}"
                                    class="mobile-q-bubble question-num {{ $item->urutan == $currentNumber ? 'active' : '' }} {{ isset($userAnswers[$item->id]) ? 'answered' : '' }}"
                                    data-soal-id="{{ $item->id }}" id="scroll-nav-{{ $item->id }}">
                                    {{ $item->urutan }}
                                </a>
                            @endforeach
                        </div>
                        <button type="button" class="slider-btn"
                            onclick="document.getElementById('mobileQScroll').scrollBy({left: 150, behavior: 'smooth'})">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Modern Question Card -->
                <div class="question-card">
                    <div class="question-header">
                        <i class="fas fa-file-alt"></i>
                        <span>SOAL NOMOR {{ $currentNumber }}</span>
                    </div>
                    <div class="question-content">
                        @if($soal)
                            <!-- Question Image (if exists) -->
                            @if($soal->image_path)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $soal->image_path) }}" alt="Question Image" loading="lazy"
                                        decoding="async"
                                        style="max-width: 100%; max-height: 400px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                                </div>
                            @endif

                            <!-- Question Text -->
                            <div class="question-text">
                                {!! $soal->konten !!}
                            </div>

                            <!-- Mark Button -->
                            <div class="mb-4">
                                <button type="button" class="btn-mark" id="markBtn" data-soal-id="{{ $soal->id }}"
                                    onclick="toggleMark(this.dataset.soalId)">
                                    <i class="fas fa-flag"></i>
                                    <span id="markText">Tandai Ragu</span>
                                </button>
                            </div>

                            <!-- Answer Options -->
                            @if($soal->tipe == 'pilihan_ganda')
                                @php
                                    $correctCount = $soal->jawaban->where('is_correct', true)->count();
                                    $isMultipleAnswer = $correctCount > 1;
                                @endphp

                                @if($isMultipleAnswer)
                                    <!-- Multiple Answer Instruction -->
                                    <div
                                        style="background: #e8f4fd; border-left: 4px solid #2196F3; padding: 12px 16px; margin-bottom: 20px; border-radius: 8px;">
                                        <i class="fas fa-info-circle" style="color: #2196F3; margin-right: 8px;"></i>
                                        <strong style="color: #1976D2;">Multiple Answer:</strong>
                                        <span style="color: #555;">Pilih semua jawaban yang benar</span>
                                    </div>
                                @endif

                                <div class="answer-options">
                                    @foreach($soal->jawaban as $index => $jawaban)
                                        @if($isMultipleAnswer)
                                            <!-- Checkbox for Multiple Answer -->
                                            @php
                                                $savedAnswers = isset($userAnswers[$soal->id]) ? (is_array($userAnswers[$soal->id]) ? $userAnswers[$soal->id] : [$userAnswers[$soal->id]]) : [];
                                                $isChecked = in_array($jawaban->id, $savedAnswers);
                                            @endphp
                                            <label class="answer-option {{ $isChecked ? 'selected' : '' }}">
                                                <input type="checkbox" name="jawaban_{{ $soal->id }}[]" value="{{ $jawaban->id }}"
                                                    data-soal-id="{{ $soal->id }}" {{ $isChecked ? 'checked' : '' }}
                                                    onchange="selectMultipleAnswer(this, this.dataset.soalId)"
                                                    style="width: 20px; height: 20px; cursor: pointer; margin-right: 12px; accent-color: var(--primary-purple);">
                                                <span class="answer-label" style="flex: 1;">{{ $jawaban->konten }}</span>
                                            </label>
                                        @else
                                            <!-- Radio for Single Answer -->
                                            <label
                                                class="answer-option {{ isset($userAnswers[$soal->id]) && $userAnswers[$soal->id] == $jawaban->id ? 'selected' : '' }}"
                                                data-soal-id="{{ $soal->id }}" data-jawaban-id="{{ $jawaban->id }}"
                                                onclick="selectAnswer(this, this.dataset.soalId, this.dataset.jawabanId)">
                                                <div class="answer-radio"></div>
                                                <input type="radio" name="jawaban_{{ $soal->id }}" value="{{ $jawaban->id }}" {{ isset($userAnswers[$soal->id]) && $userAnswers[$soal->id] == $jawaban->id ? 'checked' : '' }}>
                                                <span class="answer-label">{{ $jawaban->konten }}</span>
                                            </label>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="navigation-actions">
                                    @if($currentNumber > 1)
                                        <a href="{{ route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $currentNumber - 1]) }}"
                                            class="nav-btn nav-btn-secondary">
                                            <i class="fas fa-chevron-left"></i>
                                            Sebelumnya
                                        </a>
                                    @endif

                                    @if($currentNumber < $sesi->jumlah_soal)
                                        <a href="{{ route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $currentNumber + 1]) }}"
                                            class="nav-btn nav-btn-primary ms-auto">
                                            Selanjutnya
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @else
                                        <button form="finishForm" type="button" class="nav-btn ms-auto"
                                            style="background:#10b981; color:white; border-color:#10b981;"
                                            onclick="if(confirm('Apakah Anda yakin ingin menyelesaikan tryout ini?')) document.getElementById('finishForm').submit();">
                                            <i class="fas fa-check-circle me-2"></i> Selesai
                                        </button>
                                    @endif
                                </div>
                            @else
                                <!-- Essay Answer -->
                                <textarea name="jawaban_essay" class="essay-textarea" placeholder="Tulis jawaban Anda di sini..."
                                    id="essayAnswer">{{ $userAnswers[$soal->id] ?? '' }}</textarea>

                                <div class="navigation-actions">
                                    @if($currentNumber > 1)
                                        <a href="{{ route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $currentNumber - 1]) }}"
                                            class="nav-btn nav-btn-secondary">
                                            <i class="fas fa-chevron-left"></i>
                                            Sebelumnya
                                        </a>
                                    @endif

                                    <button type="button" class="nav-btn nav-btn-primary" data-action="save-essay"
                                        data-soal-id="{{ $soal->id }}">
                                        <i class="fas fa-save"></i>
                                        Simpan Jawaban
                                    </button>

                                    @if($currentNumber < $sesi->jumlah_soal)
                                        <a href="{{ route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $currentNumber + 1]) }}"
                                            class="nav-btn nav-btn-primary">
                                            Selanjutnya
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @else
                                        <button form="finishForm" type="button" class="nav-btn ms-auto"
                                            style="background:#10b981; color:white; border-color:#10b981;"
                                            onclick="if(confirm('Apakah Anda yakin ingin menyelesaikan tryout ini?')) document.getElementById('finishForm').submit();">
                                            <i class="fas fa-check-circle me-2"></i> Selesai
                                        </button>
                                    @endif
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info">
                                Tidak ada soal tersedia
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <form action="{{ route('tryout.finish', $tryoutSiswa->id) }}" method="POST" id="finishForm"
                style="display: none;">
                @csrf
                <input type="hidden" name="violation_flag" id="violationFlag" value="0">
            </form>
        </div>

        <!-- Floating Question Button -->
        <button class="floating-q-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasQuestionGrid">
            <i class="fas fa-th"></i>
        </button>

        <!-- Question Grid Offcanvas -->
        <div class="offcanvas offcanvas-bottom offcanvas-q-grid" tabindex="-1" id="offcanvasQuestionGrid"
            style="height: 60vh; border-top-left-radius: 20px; border-top-right-radius: 20px;">
            <div class="offcanvas-header border-bottom">
                <h6 class="offcanvas-title fw-bold text-primary"><i class="fas fa-th me-2"></i>Daftar Soal (<span
                        id="mobileAnsweredCount">{{ count($userAnswers) }}</span>/{{ $totalSoal }})</h6>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div class="question-grid">
                    @foreach($sesi->soal as $item)
                        <a href="{{ route('tryout.show', ['tryoutSiswa' => $tryoutSiswa->id, 'nomor' => $item->urutan]) }}"
                            class="question-num {{ $item->urutan == $currentNumber ? 'active' : '' }} {{ isset($userAnswers[$item->id]) ? 'answered' : '' }}"
                            data-soal-id="{{ $item->id }}" id="mobile-nav-{{ $item->id }}">
                            {{ $item->urutan }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <input type="hidden" id="tryoutData" data-tryout-siswa-id="{{ $tryoutSiswa->id }}"
            data-sisa-waktu="{{ $tryoutSiswa->sisa_waktu }}" data-current-number="{{ $currentNumber }}"
            data-current-soal-id="{{ $soal->id ?? 0 }}" data-session-token="{{ $tryoutSiswa->session_token }}"
            data-tryout-type="{{ $tugas->tipe }}" data-total-soal="{{ $totalSoal }}"
            data-answered-count="{{ $answeredCount }}" data-prev-url="{{ $prevUrl }}" data-next-url="{{ $nextUrl }}">
    </div>
@endsection

@push('scripts')
    <script>
            const tryoutData = document.getElementById('tryoutData');
            const tryoutSiswaId = Number(tryoutData?.dataset.tryoutSiswaId || 0);
            const currentNumber = Number(tryoutData?.dataset.currentNumber || 0);
            let sisaWaktu = Number(tryoutData?.dataset.sisaWaktu || 0);
            let currentSoalId = Number(tryoutData?.dataset.currentSoalId || 0);
            const sessionToken = String(tryoutData?.dataset.sessionToken || '');
            const tryoutType = String(tryoutData?.dataset.tryoutType || '');
            const totalSoal = Number(tryoutData?.dataset.totalSoal || 0);
            let answeredCount = Number(tryoutData?.dataset.answeredCount || 0);
            const prevUrl = String(tryoutData?.dataset.prevUrl || '');
            const nextUrl = String(tryoutData?.dataset.nextUrl || '');
            let timerInterval;
            let isInternalNav = false;
            let heartbeatInterval;
            let quizPoints = 0;
            let quizStreak = 0;
            const answeredSet = new Set();
            const pointsKey = 'quiz_points_' + tryoutSiswaId;
            const streakKey = 'quiz_streak_' + tryoutSiswaId;
            document.querySelectorAll('.question-num.answered').forEach((item) => {
                const soalId = Number(item.dataset.soalId || 0);
                if (soalId) answeredSet.add(soalId);
            });

            if (tryoutType === 'quiz') {
                quizPoints = Number(localStorage.getItem(pointsKey) || 0);
                quizStreak = Number(localStorage.getItem(streakKey) || 0);
                updateQuizUI();
            }

            function updateProgressUI() {
                const remaining = Math.max(0, totalSoal - answeredCount);
                const percent = totalSoal > 0 ? Math.round((answeredCount / totalSoal) * 100) : 0;
                const answeredEl = document.getElementById('answeredCount');
                const remainingEl = document.getElementById('remainingCount');
                const metaEl = document.getElementById('progressMeta');
                const fillEl = document.getElementById('progressFill');
                const percentEl = document.getElementById('progressPercent');
                const mobileAns = document.getElementById('mobileAnsweredCount');

                if (answeredEl) answeredEl.textContent = answeredCount;
                if (remainingEl) remainingEl.textContent = remaining;
                if (metaEl) metaEl.textContent = `${answeredCount}/${totalSoal}`;
                if (fillEl) fillEl.style.width = `${percent}%`;
                if (percentEl) percentEl.textContent = `${percent}%`;
                if (mobileAns) mobileAns.textContent = answeredCount;
            }

            function updateQuizUI() {
                const pointsEl = document.getElementById('quizPoints');
                const streakEl = document.getElementById('quizStreak');
                const streakLabel = document.getElementById('quizStreakLabel');
                if (pointsEl) pointsEl.textContent = quizPoints;
                if (streakEl) streakEl.textContent = quizStreak;
                if (streakLabel) streakLabel.textContent = `Streak ${quizStreak}`;

                const badgesEl = document.getElementById('quizBadges');
                if (!badgesEl) return;
                badgesEl.innerHTML = '';
                const badgeDefs = [
                    { min: 3, label: 'Pemanasan' },
                    { min: 7, label: 'Konsisten' },
                    { min: 12, label: 'Jagoan' },
                ];
                badgeDefs.forEach((badge) => {
                    if (answeredSet.size >= badge.min) {
                        const span = document.createElement('span');
                        span.className = 'quiz-badge';
                        span.textContent = badge.label;
                        badgesEl.appendChild(span);
                    }
                });
            }

            function showQuizToast(message) {
                const toast = document.getElementById('quiz-toast');
                if (!toast) return;
                toast.textContent = message;
                toast.style.display = 'block';
                setTimeout(() => {
                    toast.style.display = 'none';
                }, 1200);
            }

            function getActiveFilter() {
                const activeChip = document.querySelector('#filterChips .chip.active');
                return activeChip ? activeChip.dataset.filter : 'all';
            }

            function setAnsweredState(soalId, isAnswered) {
                if (!soalId) return;
                const navItem = document.getElementById('nav-' + soalId);
                const scrollNavItem = document.getElementById('scroll-nav-' + soalId);
                const mobileNavItem = document.getElementById('mobile-nav-' + soalId);

                if (isAnswered && !answeredSet.has(soalId)) {
                    answeredSet.add(soalId);
                    answeredCount = Math.min(totalSoal, answeredCount + 1);
                    if (navItem) navItem.classList.add('answered');
                    if (scrollNavItem) scrollNavItem.classList.add('answered');
                    if (mobileNavItem) mobileNavItem.classList.add('answered');

                    updateProgressUI();
                    if (tryoutType === 'quiz') {
                        quizPoints += 10;
                        quizStreak += 1;
                        localStorage.setItem(pointsKey, String(quizPoints));
                        localStorage.setItem(streakKey, String(quizStreak));
                        updateQuizUI();
                        showQuizToast('Mantap! +10 poin');
                    }
                    if (tryoutType === 'latihan') {
                        applyQuestionFilter(getActiveFilter());
                    }
                    return;
                }

                if (!isAnswered && answeredSet.has(soalId)) {
                    answeredSet.delete(soalId);
                    answeredCount = Math.max(0, answeredCount - 1);
                    if (navItem) navItem.classList.remove('answered');
                    if (scrollNavItem) scrollNavItem.classList.remove('answered');
                    if (mobileNavItem) mobileNavItem.classList.remove('answered');

                    updateProgressUI();
                    if (tryoutType === 'latihan') {
                        applyQuestionFilter(getActiveFilter());
                    }
                }
            }

            // ==========================================
            // SECURITY LAYER 1: PREVENT BROWSER NAVIGATION
            // ==========================================

            // Prevent back button (push fake state)
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                history.go(1); // Move forward again
                alert('⚠️ Navigasi browser tidak diizinkan selama ujian!\nGunakan navigasi soal di dalam halaman.');
            };

            // ==========================================
            // SECURITY LAYER 2: HEARTBEAT & ACTIVITY TRACKER
            // ==========================================

            // Send heartbeat every 30 seconds to update last_activity
            function sendHeartbeat() {
                fetch('{{ route("tryout.heartbeat", $tryoutSiswa->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        current_question: currentNumber,
                        session_token: sessionToken,
                        timestamp: Date.now()
                    })
                }).catch(error => {
                    console.error('Heartbeat failed:', error);
                });
            }

            // Start heartbeat
            heartbeatInterval = setInterval(sendHeartbeat, 30000); // Every 30 seconds

            // ==========================================
            // TIMER: Use ONLY SERVER value as source of truth
            // ==========================================

            // CRITICAL: Do NOT read from sessionStorage - it causes bugs
            // Always use server-provided sisaWaktu value

            const isSecureExam = tryoutType === 'ujian';
            let violationCount = 0;
            const maxViolations = isSecureExam ? 1 : 0;
            let isExamActive = false;

            // Global listener to detect internal navigation - PREVENT "Leave Site" ALERT
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                const button = e.target.closest('button[type="submit"]');

                // If clicking internal link (question nav, prev/next)
                if (link && link.href && link.href.includes('/tryout/')) {
                    isInternalNav = true;
                    isExamActive = false; // Disable warnings for this navigation
                }

                const saveEssayButton = e.target.closest('[data-action="save-essay"]');
                if (saveEssayButton) {
                    const soalId = Number(saveEssayButton.dataset.soalId || 0);
                    saveEssay(soalId);
                }

                // If clicking finish button
                if (button && button.closest('#finishForm')) {
                    isInternalNav = true;
                    isExamActive = false;
                }
            });

            // Update display immediately on load
            updateTimerDisplay();

            // Timer countdown
            function startTimer() {
                // Clear any existing timer first to prevent multiple timers
                if (timerInterval) {
                    clearInterval(timerInterval);
                }

                timerInterval = setInterval(() => {
                    sisaWaktu--;

                    if (sisaWaktu <= 0) {
                        clearInterval(timerInterval);
                        autoSubmit();
                        return;
                    }

                    // Add warning class when < 5 minutes
                    if (sisaWaktu <= 300) {
                        document.getElementById('timerBox')?.classList.add('timer-warning');
                    }

                    updateTimerDisplay();

                    // Save to database every 5 seconds
                    if (sisaWaktu % 5 === 0) {
                        saveTimeToDatabase();
                    }
                }, 1000);
            }

            function updateTimerDisplay() {
                const minutes = Math.floor(sisaWaktu / 60);
                const seconds = sisaWaktu % 60;
                const display = document.getElementById('timerDisplay');
                if (display) {
                    display.textContent = minutes + ':' + String(seconds).padStart(2, '0');
                }
            }

            function autoSubmit() {
                clearInterval(timerInterval);
                document.getElementById('finishForm').submit();
            }

            // Save time to database
            function saveTimeToDatabase() {
                return fetch(`/tryout/${tryoutSiswaId}/answer`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        sisa_waktu: sisaWaktu,
                        session_token: sessionToken
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        // Berhasil menyimpan sisa_waktu tanpa membebani antarmuka console
                    })
                    .catch(error => console.error('Error saving time:', error));
            }

            // Force finish with reason
            function forceFinish(reason) {
                alert(reason);
                const flagInput = document.getElementById('violationFlag');
                if (flagInput) flagInput.value = '1';
                sessionStorage.removeItem(timerKey);
                document.getElementById('finishForm').submit();
            }

            // Select answer and auto-save
            function selectAnswer(element, soalId, jawabanId) {
                // Remove selected class from all options
                document.querySelectorAll('.answer-option').forEach(item => {
                    item.classList.remove('selected');
                });

                // Add selected class to clicked option
                element.classList.add('selected');

                // Check the radio button
                element.querySelector('input[type="radio"]').checked = true;

                // Save answer
                saveAnswer(soalId, jawabanId);
                setAnsweredState(Number(soalId), true);
                if (tryoutType === 'quiz' && nextUrl) {
                    isInternalNav = true;
                    setTimeout(() => {
                        window.location.href = nextUrl;
                    }, 350);
                }
            }

            // Select multiple answer (checkbox)
            function selectMultipleAnswer(checkbox, soalId) {
                const label = checkbox.closest('.answer-option');

                // Toggle selected class
                if (checkbox.checked) {
                    label.classList.add('selected');
                    label.style.borderColor = 'var(--primary-purple)';
                    label.style.background = 'linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%)';
                } else {
                    label.classList.remove('selected');
                    label.style.borderColor = '#e2e8f0';
                    label.style.background = '#f8fafc';
                }

                // Get all checked answers
                const checkboxes = document.querySelectorAll(`input[name="jawaban_${soalId}[]"]:checked`);
                const jawabanIds = Array.from(checkboxes).map(cb => parseInt(cb.value));

                // Save multiple answers
                saveMultipleAnswers(soalId, jawabanIds);
                setAnsweredState(Number(soalId), jawabanIds.length > 0);
            }

            // Save answer to database
            function saveAnswer(soalId, jawabanId) {
                fetch(`/tryout/${tryoutSiswaId}/answer`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        soal_id: soalId,
                        jawaban_id: jawabanId,
                        sisa_waktu: sisaWaktu,
                        session_token: sessionToken
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Jawaban tersimpan');
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Save multiple answers to database
            function saveMultipleAnswers(soalId, jawabanIds) {
                fetch(`/tryout/${tryoutSiswaId}/answer`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        soal_id: soalId,
                        jawaban_ids: jawabanIds, // Array of answer IDs
                        sisa_waktu: sisaWaktu,
                        session_token: sessionToken
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Multiple answers tersimpan');
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Save essay answer
            function saveEssay(soalId, silent = false) {
                const essayText = document.getElementById('essayAnswer').value;

                fetch(`/tryout/${tryoutSiswaId}/answer`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        soal_id: soalId,
                        jawaban_essay: essayText,
                        sisa_waktu: sisaWaktu,
                        session_token: sessionToken
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (!silent) {
                            alert('Jawaban berhasil disimpan!');
                        }
                        setAnsweredState(Number(soalId), essayText.trim().length > 0);
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Security System
            function startExamSecurity() {
                if (!isSecureExam) {
                    return;
                }
                const elem = document.documentElement;
                if (elem.requestFullscreen) {
                    elem.requestFullscreen().catch(() => { });
                }

                const blocker = document.getElementById('security-blocker');
                if (blocker) blocker.style.display = 'none';
                sessionStorage.setItem('exam_active_' + tryoutSiswaId, 'true');

                if (!isExamActive) {
                    isExamActive = true;
                    startTimer();

                    // Prevent Back Button
                    history.pushState(null, null, location.href);
                    window.onpopstate = function () {
                        history.go(1);
                    };
                }
            }

            function recordViolation(message) {
                if (!isSecureExam || !isExamActive) return;

                violationCount++;

                // Show toast
                const toast = document.getElementById('violation-toast');
                document.getElementById('violation-message').textContent =
                    `${message} (Peringatan ${violationCount}/${maxViolations})`;
                toast.style.display = 'block';

                setTimeout(() => {
                    toast.style.display = 'none';
                }, 4000);

                if (violationCount >= maxViolations) {
                    isExamActive = false;
                    sessionStorage.removeItem('exam_active_' + tryoutSiswaId);
                    setTimeout(() => {
                        forceFinish(`Anda telah melakukan ${maxViolations} pelanggaran. Ujian dihentikan otomatis.`);
                    }, 1000);
                }
            }

            function applyQuestionFilter(filter) {
                document.querySelectorAll('.question-num').forEach((item) => {
                    if (filter === 'all') {
                        item.style.display = '';
                        return;
                    }
                    if (filter === 'unanswered') {
                        item.style.display = item.classList.contains('answered') ? 'none' : '';
                        return;
                    }
                    if (filter === 'marked') {
                        item.style.display = item.classList.contains('marked') ? '' : 'none';
                    }
                });
            }

            function initFilterChips() {
                const chips = document.querySelectorAll('#filterChips .chip');
                if (!chips.length) return;
                chips.forEach((chip) => {
                    chip.addEventListener('click', () => {
                        chips.forEach(btn => btn.classList.remove('active'));
                        chip.classList.add('active');
                        applyQuestionFilter(chip.dataset.filter);
                    });
                });
            }

            function initSwipeNavigation() {
                if (tryoutType !== 'quiz') return;
                const card = document.querySelector('.question-card');
                if (!card) return;
                let startX = 0;
                let startY = 0;
                card.addEventListener('touchstart', (event) => {
                    const touch = event.changedTouches[0];
                    startX = touch.clientX;
                    startY = touch.clientY;
                }, { passive: true });
                card.addEventListener('touchend', (event) => {
                    const touch = event.changedTouches[0];
                    const deltaX = touch.clientX - startX;
                    const deltaY = touch.clientY - startY;
                    if (Math.abs(deltaX) <= Math.abs(deltaY) || Math.abs(deltaX) < 60) {
                        return;
                    }
                    if (deltaX < 0 && nextUrl) {
                        isInternalNav = true;
                        window.location.href = nextUrl;
                        return;
                    }
                    if (deltaX > 0 && prevUrl) {
                        isInternalNav = true;
                        window.location.href = prevUrl;
                    }
                }, { passive: true });
            }

            if (isSecureExam) {
                document.addEventListener('visibilitychange', function () {
                    if (isInternalNav) return;
                    if (document.hidden && isExamActive) {
                        recordViolation('Dilarang berpindah tab/aplikasi!');
                    }
                });
                window.addEventListener('blur', function () {
                    if (isInternalNav) return;
                    if (isExamActive) {
                        recordViolation('Dilarang berpindah tab/aplikasi!');
                    }
                });
                document.addEventListener('contextmenu', event => event.preventDefault());
                document.addEventListener('keydown', function (e) {
                    const key = String(e.key || '').toUpperCase();
                    if (key === 'F12' || (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(key)) || (e.metaKey && e.altKey && ['I', 'J', 'C'].includes(key))) {
                        e.preventDefault();
                        recordViolation('Developer tools tidak diizinkan!');
                    }
                    if (e.ctrlKey && ['C', 'V', 'X'].includes(key)) {
                        e.preventDefault();
                        recordViolation('Copy-Paste dimatikan!');
                    }
                });
            }

            // Check if exam was already active
            document.addEventListener('DOMContentLoaded', function () {
                updateProgressUI();

                // Scroll the mobile slider to center active bubble
                const activeBubble = document.querySelector('.mobile-q-bubble.active');
                if (activeBubble) {
                    activeBubble.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                }

                // Start timer for ALL types
                if (tryoutType === 'ujian') {
                    if (sessionStorage.getItem('exam_active_' + tryoutSiswaId) === 'true') {
                        startExamSecurity();
                    } else {
                        const blocker = document.getElementById('security-blocker');
                        if (blocker) blocker.style.display = 'flex';
                    }
                } else {
                    // For quiz and latihan, start timer immediately
                    startTimer();
                }
                if (tryoutType === 'latihan') {
                    initFilterChips();
                    if (document.getElementById('essayAnswer')) {
                        setInterval(() => saveEssay(currentSoalId, true), 30000);
                    }
                }
                initSwipeNavigation();

                const finishForm = document.getElementById('finishForm');
                if (finishForm) {
                    finishForm.addEventListener('submit', function () {
                        clearInterval(timerInterval);
                        clearInterval(heartbeatInterval);
                    });
                }
            });

            // Save time before unload - CRITICAL FOR TIMER PERSISTENCE
            window.addEventListener('pagehide', function (e) {
                // Save to database using sendBeacon (works even when page is unloading)
                const data = new Blob([JSON.stringify({ sisa_waktu: sisaWaktu, session_token: sessionToken })], {
                    type: 'application/json'
                });
                navigator.sendBeacon(`/tryout/${tryoutSiswaId}/answer`, data);
            });

            // REMOVED: beforeunload alert - causes issues with internal navigation
            // Timer is auto-saved every second and on pagehide, so no data loss

            // =============== MARK QUESTION FUNCTIONALITY ===============
            let markedQuestions = new Set();
            // Initialize mark button state
            document.addEventListener('DOMContentLoaded', function () {
                if (markedQuestions.has(currentSoalId)) {
                    const btn = document.getElementById('markBtn');
                    const text = document.getElementById('markText');
                    if (btn) {
                        btn.classList.add('marked');
                        text.textContent = 'Ditandai Ragu';
                    }
                }
            });

            // Toggle mark question
            function toggleMark(soalId) {
                soalId = Number(soalId);
                const btn = document.getElementById('markBtn');
                const text = document.getElementById('markText');
                const navItem = document.getElementById('nav-' + soalId);
                const scrollNavItem = document.getElementById('scroll-nav-' + soalId);
                const mobileNavItem = document.getElementById('mobile-nav-' + soalId);

                if (markedQuestions.has(soalId)) {
                    markedQuestions.delete(soalId);
                    if (btn) btn.classList.remove('marked');
                    if (text) text.textContent = 'Tandai Ragu';
                    if (navItem) navItem.classList.remove('marked');
                    if (scrollNavItem) scrollNavItem.classList.remove('marked');
                    if (mobileNavItem) mobileNavItem.classList.remove('marked');
                } else {
                    markedQuestions.add(soalId);
                    if (btn) btn.classList.add('marked');
                    if (text) text.textContent = 'Ditandai Ragu';
                    if (navItem) navItem.classList.add('marked');
                    if (scrollNavItem) scrollNavItem.classList.add('marked');
                    if (mobileNavItem) mobileNavItem.classList.add('marked');
                }

                // Save to localStorage for persistence
                localStorage.setItem('marked_' + tryoutSiswaId, JSON.stringify(Array.from(markedQuestions)));
                console.log('Marked questions:', Array.from(markedQuestions));
                if (tryoutType === 'latihan') {
                    applyQuestionFilter(getActiveFilter());
                }
            }

            // Load marked questions from localStorage
            (function () {
                const stored = localStorage.getItem('marked_' + tryoutSiswaId);
                if (stored) {
                    markedQuestions = new Set(JSON.parse(stored));
                    // Apply marked class to nav items
                    markedQuestions.forEach(soalId => {
                        const navItem = document.getElementById('nav-' + soalId);
                        const scrollNavItem = document.getElementById('scroll-nav-' + soalId);
                        const mobileNavItem = document.getElementById('mobile-nav-' + soalId);

                        if (navItem) navItem.classList.add('marked');
                        if (scrollNavItem) scrollNavItem.classList.add('marked');
                        if (mobileNavItem) mobileNavItem.classList.add('marked');
                    });
                }
            })();


            // =============== EXAM SECURITY MODE ===============
            window.startExamSecurity = function () {
                const blocker = document.getElementById('security-blocker');
                if (blocker) {
                    blocker.style.display = 'none';
                }

                // Mark exam as active
                isExamActive = true;
                sessionStorage.setItem('exam_active_' + tryoutSiswaId, 'true');

                // Start timer for exam
                startTimer();

                console.log('✅ Exam security mode activated, timer started');
            };
        </script>
@endpush