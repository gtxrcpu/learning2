@extends('layouts.main')

@section('title', 'Leaderboard - Nexed Academy')

@push('styles')
    <style>
        .leaderboard-hero {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            border-radius: 24px;
            padding: 40px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px -10px rgba(49, 46, 129, 0.4);
        }

        .leaderboard-hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
            transform: translate(30%, -30%);
            border-radius: 50%;
        }

        .leaderboard-hero-title {
            font-size: 32px;
            font-weight: 800;
            color: white;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .leaderboard-hero-subtitle {
            color: #c7d2fe;
            font-size: 16px;
            max-width: 500px;
            line-height: 1.6;
        }

        .leaderboard-controls {
            margin-top: -30px;
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .leaderboard-search {
            position: relative;
            min-width: 280px;
            flex: 1;
        }

        .leaderboard-search input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .leaderboard-search input:focus {
            background: white;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .leaderboard-search i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .filter-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            width: 100%;
        }

        .filter-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            width: 100%;
            margin-top: 16px;
        }

        .filter-btn {
            background: white;
            border: 1px solid #e2e8f0;
            color: #64748b;
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .filter-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #475569;
        }

        .filter-btn.active {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #4f46e5;
        }

        .filter-divider {
            width: 1px;
            height: 24px;
            background: #e2e8f0;
            margin: 0 4px;
        }

        /* PODIUM STYLES */
        .leaderboard-podium {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 24px;
            margin: 60px 0 80px;
            min-height: 400px;
            perspective: 1000px;
        }

        .podium-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            width: 300px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            cursor: pointer;
        }

        .podium-card:hover {
            transform: translateY(-8px) scale(1.01);
            z-index: 20;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        /* Animations */
        @keyframes shimmerBg {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes progressStripes {
            0% {
                background-position: 1rem 0, 0% 50%;
            }

            100% {
                background-position: 0 0, 100% 50%;
            }
        }

        /* Rank 1 */
        .podium-card.rank-1 {
            order: 2;
            height: 420px;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.04), rgba(251, 191, 36, 0.18), rgba(251, 191, 36, 0.04));
            background-size: 200% 200%;
            animation: shimmerBg 6s ease infinite;
            border: 1px solid rgba(251, 191, 36, 0.25);
            z-index: 5;
        }

        /* Rank 2 */
        .podium-card.rank-2 {
            order: 1;
            height: 360px;
            background: linear-gradient(135deg, rgba(148, 163, 184, 0.04), rgba(148, 163, 184, 0.15), rgba(148, 163, 184, 0.04));
            background-size: 200% 200%;
            animation: shimmerBg 5s ease-in-out infinite reverse;
            border: 1px solid rgba(148, 163, 184, 0.2);
        }

        /* Rank 3 */
        .podium-card.rank-3 {
            order: 3;
            height: 320px;
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.04), rgba(249, 115, 22, 0.15), rgba(249, 115, 22, 0.04));
            background-size: 200% 200%;
            animation: shimmerBg 7s ease-in-out infinite;
            border: 1px solid rgba(249, 115, 22, 0.2);
        }


        .podium-avatar-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .podium-avatar {
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .podium-card:hover .podium-avatar {
            transform: scale(1.05);
        }

        .rank-1 .podium-avatar {
            width: 120px;
            height: 120px;
            border-color: #FCD34D;
        }

        .rank-2 .podium-avatar {
            width: 100px;
            height: 100px;
            border-color: #CBD5E1;
        }

        .rank-3 .podium-avatar {
            width: 90px;
            height: 90px;
            border-color: #FDBA74;
        }

        .podium-crown {
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%) rotate(0deg);
            font-size: 32px;
            color: #F59E0B;
            filter: drop-shadow(0 4px 6px rgba(245, 158, 11, 0.4));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateX(-50%) translateY(0);
            }

            50% {
                transform: translateX(-50%) translateY(-6px);
            }
        }

        .podium-badge {
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .rank-1 .podium-badge {
            background: #FCD34D;
            color: #78350F;
        }

        .rank-2 .podium-badge {
            background: #CBD5E1;
            color: #334155;
        }

        .rank-3 .podium-badge {
            background: #FDBA74;
            color: #7C2D12;
        }

        .podium-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100%;
        }

        .podium-name {
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 4px;
            line-height: 1.3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .rank-1 .podium-name {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .rank-2 .podium-name {
            font-size: 20px;
        }

        .rank-3 .podium-name {
            font-size: 18px;
        }

        .podium-score {
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
        }

        .rank-1 .podium-score {
            font-size: 42px;
        }

        .rank-2 .podium-score {
            font-size: 32px;
        }

        .rank-3 .podium-score {
            font-size: 28px;
        }

        .podium-stats {
            display: flex;
            justify-content: center;
            gap: 12px;
            font-size: 13px;
            color: #64748b;
            margin-top: 8px;
        }

        .stat-pill {
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Leaderboard List - Refined */
        .leaderboard-list {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .leaderboard-row {
            background: white;
            border-radius: 20px;
            padding: 16px 24px;
            display: grid;
            grid-template-columns: 60px 2fr 1.5fr 1.5fr 60px;
            align-items: center;
            gap: 20px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            position: relative;
        }

        .leaderboard-row::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 0;
            background: #6366f1;
            border-radius: 0 4px 4px 0;
            transition: height 0.3s ease;
        }

        .leaderboard-row:hover {
            transform: translateX(6px);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.08);
            border-color: #e2e8f0;
        }

        .leaderboard-row:hover::before {
            height: 60%;
        }

        .rank-chip {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: #f8fafc;
            color: #64748b;
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
        }

        .row-avatar {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            object-fit: cover;
            border: 2px solid #f1f5f9;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .row-name {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .row-meta {
            font-size: 13px;
            color: #94a3b8;
            display: flex;
            gap: 10px;
            margin-top: 4px;
        }

        .row-score-wrap {
            text-align: right;
        }

        .row-score {
            font-size: 20px;
            font-weight: 800;
            color: #6366f1;
        }

        .row-progress {
            height: 8px;
            background: #f1f5f9;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 6px;
        }

        .row-progress-bar {
            display: block;
            height: 100%;
            background-image:
                linear-gradient(45deg, rgba(255, 255, 255, 0.15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, 0.15) 50%, rgba(255, 255, 255, 0.15) 75%, transparent 75%, transparent),
                linear-gradient(90deg, #6366f1, #3b82f6, #06b6d4, #6366f1);
            background-size: 1rem 1rem, 200% 100%;
            border-radius: 999px;
            position: relative;
            animation: progressStripes 1.5s linear infinite;
            transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 10px rgba(99, 102, 241, 0.4);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .leaderboard-podium {
                gap: 16px;
            }

            .podium-card {
                width: 30%;
            }
        }

        @media (max-width: 768px) {
            .leaderboard-hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 24px;
                min-height: auto;
            }

            .leaderboard-hero::before {
                width: 200px;
                height: 200px;
            }

            .leaderboard-hero-title {
                font-size: 24px;
            }

            .leaderboard-controls {
                margin-top: 20px;
                /* Reset overlap */
                flex-direction: column;
                align-items: stretch;
                padding: 16px;
                gap: 12px;
            }

            .filter-header-top {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .leaderboard-search {
                width: 100%;
                min-width: unset;
                margin-bottom: 0;
            }

            .filter-chips {
                gap: 6px;
                overflow-x: auto;
                padding-bottom: 6px;
                /* Allow horizontal slide on small mobile */
                flex-wrap: nowrap;
                -ms-overflow-style: none;
                /* IE and Edge */
                scrollbar-width: none;
                /* Firefox */
            }

            .filter-chips::-webkit-scrollbar {
                display: none;
            }

            .filter-btn {
                white-space: nowrap;
                padding: 6px 14px;
                font-size: 12px;
            }

            /* NEW MOBILE PODIUM LAYOUT */
            .leaderboard-podium {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                min-height: auto;
                margin: 24px 0;
                perspective: none;
            }

            .podium-card {
                width: 100%;
                max-width: none;
                height: auto !important;
                padding: 16px;
                margin: 0;
            }

            /* Rank 1: Full width, Horizontal layout */
            .podium-card.rank-1 {
                grid-column: 1 / -1;
                order: 1 !important;
                flex-direction: row;
                align-items: center;
                gap: 16px;
                text-align: left;
            }

            .rank-1 .podium-avatar-wrapper {
                margin-bottom: 0;
                flex-shrink: 0;
            }

            .rank-1 .podium-avatar {
                width: 72px;
                height: 72px;
                border-width: 3px;
            }

            .rank-1 .podium-crown {
                font-size: 24px;
                top: -24px;
            }

            .rank-1 .podium-badge {
                bottom: -8px;
                padding: 4px 10px;
                font-size: 10px;
            }

            .rank-1 .podium-content {
                align-items: flex-start;
            }

            .rank-1 .podium-name {
                font-size: 18px;
                margin-bottom: 4px;
            }

            .rank-1 .podium-score {
                font-size: 24px;
                margin-bottom: 8px;
            }

            .rank-1 .podium-stats {
                justify-content: flex-start;
            }

            /* Rank 2 & 3: Side by side, Vertical layout (Compact) */
            .podium-card.rank-2 {
                order: 2 !important;
            }

            .podium-card.rank-3 {
                order: 3 !important;
            }

            .rank-2 .podium-avatar,
            .rank-3 .podium-avatar {
                width: 56px;
                height: 56px;
                border-width: 3px;
            }

            .rank-2 .podium-badge,
            .rank-3 .podium-badge {
                position: relative;
                bottom: auto;
                left: auto;
                transform: none;
                margin-top: -12px;
                margin-bottom: 8px;
                font-size: 10px;
                padding: 2px 8px;
                display: inline-flex;
            }

            .rank-2 .podium-name,
            .rank-3 .podium-name {
                font-size: 14px;
                min-height: 36px;
                /* Align heights */
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .rank-2 .podium-score,
            .rank-3 .podium-score {
                font-size: 18px;
                margin-bottom: 8px;
            }

            .rank-2 .stat-pill,
            .rank-3 .stat-pill {
                font-size: 10px;
                padding: 4px 8px;
            }

            /* List Row Mobile */
            .leaderboard-row {
                grid-template-columns: 40px 1fr 40px;
                grid-template-areas:
                    "rank profile action"
                    "score score score"
                    "progress progress progress";
                gap: 10px;
                padding: 12px;
            }

            .rank-chip {
                grid-area: rank;
                width: 36px;
                height: 36px;
                font-size: 14px;
            }

            .row-profile {
                grid-area: profile;
            }

            .row-avatar {
                width: 40px;
                height: 40px;
            }

            .row-name {
                font-size: 14px;
            }

            .row-meta {
                font-size: 11px;
            }

            .row-action {
                grid-area: action;
                width: 36px;
                height: 36px;
            }

            .row-score-section {
                grid-area: score;
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: #f8fafc;
                padding: 8px 12px;
                border-radius: 10px;
                margin-top: 4px;
            }

            .row-score {
                font-size: 16px;
            }

            .row-progress-section {
                grid-area: progress;
            }
        }

        /* Pagination (Modern UI) */
        .leaderboard-pagination-modern {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 32px;
            padding: 6px;
            background: #f1f5f9;
            border-radius: 100px;
            width: max-content;
            margin-left: auto;
            margin-right: auto;
            gap: 8px;
        }

        .page-nav-btn {
            background: white;
            color: #1e293b;
            border: none;
            padding: 0.625rem 1.25rem;
            border-radius: 100px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .page-nav-btn.dark {
            background: #0f172a;
            color: white;
        }

        .page-nav-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .page-nav-btn.dark:hover:not(:disabled) {
            background: #1e293b;
        }

        .page-nav-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: transparent;
            box-shadow: none;
        }

        .page-numbers {
            display: flex;
            align-items: center;
            gap: 2px;
            padding: 0 8px;
        }

        .page-num-btn {
            background: transparent;
            border: none;
            color: #475569;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 50%;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .page-num-btn:hover:not(.active):not(.dots) {
            background: #e2e8f0;
            color: #1e293b;
        }

        .page-num-btn.active {
            background: white;
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .page-num-btn.dots {
            cursor: default;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .leaderboard-pagination-modern {
                width: 100%;
                border-radius: 24px;
                padding: 0.75rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .page-nav-btn {
                flex: 1;
                text-align: center;
                font-size: 0.8125rem;
            }

            .page-numbers {
                order: -1;
                width: 100%;
                justify-content: center;
                margin-bottom: 0.75rem;
            }

            .page-num-btn {
                width: 2rem;
                height: 2rem;
                font-size: 0.8125rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="main-content">
            <div class="leaderboard-hero">
                <div>
                    <div class="leaderboard-hero-title">Leaderboard Siswa</div>
                    <p class="leaderboard-hero-subtitle">Pantau peringkat berdasarkan skor dan pencapaian terbaru.</p>
                </div>
                <div class="leaderboard-hero-icon">
                    <i class="fas fa-trophy"></i>
                </div>
            </div>

            <div class="leaderboard-controls">
                <div class="filter-header-top">
                    <div class="leaderboard-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="leaderboardSearch" placeholder="Cari nama siswa...">
                    </div>
                    <div class="text-muted small text-nowrap">Total siswa: <span
                            id="leaderboardCount">{{ $entries->count() }}</span></div>
                </div>
                <div class="filter-chips">
                    <button class="filter-btn general-filter active" data-filter="all">Semua</button>
                    <button class="filter-btn general-filter" data-filter="top">Top 3</button>
                    <button class="filter-btn general-filter" data-filter="elite">Skor ≥ 900</button>
                    <button class="filter-btn general-filter" data-filter="badge">Punya Badge</button>
                    <button class="filter-btn general-filter" data-filter="rising">Tren Naik</button>

                    <div class="filter-divider"></div>

                    <button class="filter-btn sort-filter active" data-sort="score-desc">Tertinggi</button>
                    <button class="filter-btn sort-filter" data-sort="score-asc">Terendah</button>
                </div>
            </div>

            <div class="leaderboard-podium">
                @php $leaderScore = $topThree[0]['score'] ?? 0; @endphp
                @foreach ($topThree as $entry)
                    <div class="podium-card rank-{{ $entry['rank'] }}">
                        <div class="podium-avatar-wrapper">
                            @if ($entry['rank'] === 1)
                                <i class="fas fa-crown podium-crown"></i>
                            @endif
                            <img src="{{ $entry['avatar'] }}" alt="{{ $entry['name'] }}" class="podium-avatar">
                            <div class="podium-badge">
                                <i
                                    class="fas {{ $entry['rank'] === 1 ? 'fa-trophy' : ($entry['rank'] === 2 ? 'fa-medal' : 'fa-award') }}"></i>
                                {{ $entry['rank'] === 1 ? 'Champion' : ($entry['rank'] === 2 ? 'Runner Up' : '3rd Place') }}
                            </div>
                        </div>

                        <div class="podium-content">
                            <div class="podium-name">{{ $entry['name'] }}</div>
                            <div class="podium-score">{{ $entry['score'] }}</div>
                            <div class="podium-stats">
                                <span class="stat-pill">
                                    <i class="fas fa-star text-warning"></i> {{ $entry['achievement'] }}
                                </span>
                                @if ($entry['rank'] !== 1)
                                    <span class="stat-pill">
                                        <i class="fas fa-arrow-down text-danger"></i> {{ $leaderScore - $entry['score'] }} pts
                                    </span>
                                @else
                                    <span class="stat-pill">
                                        <i class="fas fa-fire text-danger"></i> Leader
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>



            <div class="leaderboard-list" id="leaderboardList">
                @php
                    $badgeMap = [
                        'gold' => ['label' => 'Champion', 'icon' => 'fa-crown', 'class' => 'badge-gold'],
                        'silver' => ['label' => 'Runner Up', 'icon' => 'fa-medal', 'class' => 'badge-silver'],
                        'bronze' => ['label' => 'Top 3', 'icon' => 'fa-award', 'class' => 'badge-bronze'],
                        'streak' => ['label' => 'Streak', 'icon' => 'fa-fire', 'class' => ''],
                        'rising' => ['label' => 'Rising', 'icon' => 'fa-arrow-trend-up', 'class' => ''],
                        'verified' => ['label' => 'Verified', 'icon' => 'fa-circle-check', 'class' => ''],
                    ];
                @endphp
                @foreach ($entries as $entry)
                    @php $badgeKey = $entry['badge'] ?? 'none'; @endphp
                    <div class="leaderboard-row" data-name="{{ strtolower((string) ($entry['name'] ?? '')) }}"
                        data-score="{{ $entry['score'] }}" data-rank="{{ $entry['rank'] }}" data-badge="{{ $badgeKey }}"
                        data-trend="{{ $entry['trend'] ?? 'down' }}">
                        <div class="rank-chip">#{{ $entry['rank'] }}</div>
                        <div class="row-profile">
                            <img src="{{ $entry['avatar'] }}" alt="{{ $entry['name'] ?? 'Tidak diketahui' }}"
                                class="row-avatar">
                            <div>
                                <div class="row-name">{{ $entry['name'] ?? 'Tidak diketahui' }}</div>
                                <div class="row-achievement">{{ $entry['achievement'] ?? 'Belum ada pencapaian' }}</div>
                                <div class="row-meta">
                                    <span>NIS {{ $entry['nomor_induk'] ?? '-' }}</span>
                                    <span>{{ $entry['kelas'] ?? '-' }}</span>
                                    <span>{{ $entry['jurusan'] ?? '-' }}</span>
                                    <span>Prev #{{ $entry['peringkat_sebelumnya'] ?? '-' }}</span>
                                </div>
                                <div class="row-badges">
                                    @if ($badgeKey !== 'none' && isset($badgeMap[$badgeKey]))
                                        <span class="row-badge {{ $badgeMap[$badgeKey]['class'] }}">
                                            <i class="fas {{ $badgeMap[$badgeKey]['icon'] }}"></i>
                                            {{ $badgeMap[$badgeKey]['label'] }}
                                        </span>
                                    @endif
                                    <span class="row-badge">
                                        <i class="fas {{ $entry['trend'] === 'up' ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                                        {{ $entry['trend'] === 'up' ? 'Naik' : 'Turun' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row-score-section">
                            <div class="row-score">{{ $entry['score'] }}</div>
                            <div class="text-muted small">Total skor</div>
                        </div>
                        <div class="row-progress-section">
                            <div class="row-progress">
                                <span class="row-progress-bar" data-progress="{{ $entry['progress'] ?? 0 }}"></span>
                            </div>
                            <div class="text-muted small mt-2">{{ $entry['progress'] }}% progress</div>
                        </div>
                        <a href="{{ route('leaderboard', ['student' => $entry['id']]) }}" class="row-action">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @endforeach
            </div>

            <div id="leaderboardEmpty" class="leaderboard-empty d-none">
                Tidak ada siswa yang sesuai dengan filter.
            </div>

            <div class="leaderboard-pagination-modern d-none" id="leaderboardPagination">
                <button class="page-nav-btn" id="prevPageBtn" disabled>Previous</button>
                <div class="page-numbers" id="pageNumbersContainer">
                    <!-- Dinamis by JS -->
                </div>
                <button class="page-nav-btn dark" id="nextPageBtn" disabled>Next</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const leaderboardList = document.getElementById('leaderboardList');
        const leaderboardRows = Array.from(document.querySelectorAll('.leaderboard-row'));
        const searchInput = document.getElementById('leaderboardSearch');
        const countLabel = document.getElementById('leaderboardCount');
        const emptyState = document.getElementById('leaderboardEmpty');
        const progressBars = Array.from(document.querySelectorAll('[data-progress]'));

        const generalFilterBtns = document.querySelectorAll('.general-filter');
        const sortFilterBtns = document.querySelectorAll('.sort-filter');

        const prevPageBtn = document.getElementById('prevPageBtn');
        const nextPageBtn = document.getElementById('nextPageBtn');
        const pageNumbersContainer = document.getElementById('pageNumbersContainer');
        const leaderboardPagination = document.getElementById('leaderboardPagination');

        let activeFilter = 'all';
        let activeSort = 'score-desc';
        let currentPage = 1;
        const itemsPerPage = 5;
        let totalFilteredPages = 1;

        function setProgressWidths() {
            progressBars.forEach(bar => {
                const value = parseInt(bar.dataset.progress || '0', 10);
                bar.style.width = `${isNaN(value) ? 0 : value}%`;
            });
        }

        function renderPageNumbers() {
            pageNumbersContainer.innerHTML = '';

            let pages = [];
            const maxVisible = 5;

            if (totalFilteredPages <= maxVisible + 2) {
                for (let i = 1; i <= totalFilteredPages; i++) {
                    pages.push(i);
                }
            } else {
                pages.push(1);

                if (currentPage > 3) {
                    pages.push('...');
                }

                let start = Math.max(2, currentPage - 1);
                let end = Math.min(totalFilteredPages - 1, currentPage + 1);

                if (currentPage === 1) end = 3;
                if (currentPage === totalFilteredPages) start = totalFilteredPages - 2;

                for (let i = start; i <= end; i++) {
                    pages.push(i);
                }

                if (currentPage < totalFilteredPages - 2) {
                    pages.push('...');
                }

                pages.push(totalFilteredPages);
            }

            pages.forEach(page => {
                const btn = document.createElement('button');

                if (page === '...') {
                    btn.className = 'page-num-btn dots';
                    btn.textContent = '...';
                    btn.disabled = true;
                } else {
                    btn.className = `page-num-btn ${page === currentPage ? 'active' : ''}`;
                    btn.textContent = page;
                    btn.addEventListener('click', () => {
                        currentPage = page;
                        applyLeaderboardFilters();
                        window.scrollTo({ top: leaderboardList.offsetTop - 100, behavior: 'smooth' });
                    });
                }

                pageNumbersContainer.appendChild(btn);
            });
        }

        function applyLeaderboardFilters(resetPage = false) {
            if (resetPage) currentPage = 1;
            const searchValue = (searchInput?.value || '').toLowerCase();

            let filtered = leaderboardRows.filter(row => {
                const name = row.dataset.name || '';
                const score = parseInt(row.dataset.score || '0', 10);
                const rank = parseInt(row.dataset.rank || '0', 10);
                const badge = row.dataset.badge || 'none';
                const trend = row.dataset.trend || 'down';

                if (searchValue && !name.includes(searchValue)) {
                    return false;
                }

                if (activeFilter === 'top' && rank > 3) {
                    return false;
                }

                if (activeFilter === 'elite' && score < 900) {
                    return false;
                }

                if (activeFilter === 'badge' && badge === 'none') {
                    return false;
                }

                if (activeFilter === 'rising' && trend !== 'up') {
                    return false;
                }

                return true;
            });

            filtered.sort((a, b) => {
                const scoreA = parseInt(a.dataset.score || '0', 10);
                const scoreB = parseInt(b.dataset.score || '0', 10);

                if (activeSort === 'score-asc') {
                    return scoreA - scoreB;
                }
                return scoreB - scoreA;
            });

            totalFilteredPages = Math.ceil(filtered.length / itemsPerPage) || 1;
            if (currentPage > totalFilteredPages) currentPage = totalFilteredPages;

            const startIndex = (currentPage - 1) * itemsPerPage;
            const paginatedItems = filtered.slice(startIndex, startIndex + itemsPerPage);

            leaderboardRows.forEach(row => {
                row.style.display = 'none';
            });

            paginatedItems.forEach(row => {
                row.style.display = 'grid';
                leaderboardList.appendChild(row);
            });

            if (countLabel) {
                countLabel.textContent = filtered.length;
            }

            if (emptyState) {
                emptyState.classList.toggle('d-none', filtered.length !== 0);
            }

            if (leaderboardPagination) {
                leaderboardPagination.classList.toggle('d-none', filtered.length === 0 || totalFilteredPages <= 1);

                if (filtered.length > 0) {
                    renderPageNumbers();
                    prevPageBtn.disabled = currentPage === 1;
                    nextPageBtn.disabled = currentPage === totalFilteredPages || filtered.length === 0;
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => applyLeaderboardFilters(true));
        }

        generalFilterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                generalFilterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeFilter = btn.dataset.filter;
                applyLeaderboardFilters(true);
            });
        });

        sortFilterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                sortFilterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeSort = btn.dataset.sort;
                applyLeaderboardFilters(true);
            });
        });

        if (prevPageBtn) {
            prevPageBtn.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    applyLeaderboardFilters();
                    window.scrollTo({ top: leaderboardList.offsetTop - 100, behavior: 'smooth' });
                }
            });
        }

        if (nextPageBtn) {
            nextPageBtn.addEventListener('click', () => {
                if (currentPage < totalFilteredPages) {
                    currentPage++;
                    applyLeaderboardFilters();
                    window.scrollTo({ top: leaderboardList.offsetTop - 100, behavior: 'smooth' });
                }
            });
        }

        setProgressWidths();
        applyLeaderboardFilters();
    </script>
@endpush