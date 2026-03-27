@extends('layouts.admin')

@section('title', 'Manajemen Tryout')

@section('content')
    <div class="content-area">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="toolbar-left">
                <button class="btn-filter">
                    <i class="fas fa-filter"></i>
                    <span>Add Filter</span>
                </button>
                <span class="content-count">{{ $tugas->count() }} tryouts</span>
            </div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search tryouts..." onkeyup="searchTryouts()">
            </div>
        </div>

        @if ($tugas->isEmpty())
            <!-- Enhanced Empty State -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-clipboard-question"></i>
                </div>
                <h3 class="empty-state-title">No tryouts yet</h3>
                <p class="empty-state-text">Create your first tryout to get started with student assessments.</p>
                <a href="{{ route('admin.tugas.create') }}" class="btn-empty-action">
                    <i class="fas fa-plus me-2"></i>Create Your First Tryout
                </a>
            </div>
        @else
            <!-- Content Grid -->
            <div class="content-grid" id="tryoutGrid">
                @foreach ($tugas as $item)
                    <div class="content-card" data-title="{{ strtolower($item->judul) }}"
                        data-url="{{ route('admin.tugas.edit', $item->id) }}"
                        onclick="window.location.href=this.dataset.url">
                        <!-- Image/Cover handling -->
                        <div class="card-cover">
                            @if($item->cover_url)
                                <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="card-cover-image" loading="lazy" decoding="async"
                                    onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none')">
                            @endif
                            <!-- Fallback if no image or error -->
                            <div class="card-cover-fallback {{ $item->cover_url ? 'd-none' : '' }}">
                                <i class="fas fa-book-open"></i>
                            </div>
                        </div>

                        <div class="card-content">
                            <div class="card-header-inner">
                                <div class="card-info">
                                    <h3 class="card-title">{{ $item->judul }}</h3>
                                    <div class="card-meta">
                                        <span><i class="fas fa-list-check"></i> {{ $item->sesi->sum('jumlah_soal') }} Soal</span>
                                        <span class="meta-dot">•</span>
                                        <span><i class="fas fa-clock"></i> {{ $item->durasi ?? '-' }} Min</span>
                                    </div>
                                </div>
                                <div class="dropdown" onclick="event.stopPropagation()">
                                    <div class="card-menu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </div>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('admin.tugas.edit', $item->id) }}">
                                                <i class="fas fa-edit me-2"></i>Edit</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.tugas.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus tryout ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card-footer-inner">
                                <span class="card-time"><i class="far fa-clock me-1"></i>Updated
                                    {{ $item->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($tugas->hasPages())
                <div class="mt-4">
                    {{ $tugas->links() }}
                </div>
            @endif
        @endif

        <!-- Floating Action Button -->
        <a href="{{ route('admin.tugas.create') }}" class="fab" title="Create New Tryout">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    @push('styles')
        <style>
            /* Content Area */
            .content-area {
                padding: 32px;
                position: relative;
            }

            /* Toolbar */
            .toolbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 24px;
            }

            .toolbar-left {
                display: flex;
                align-items: center;
                gap: 16px;
            }

            .content-count {
                font-size: 14px;
                color: #6b7280;
                font-weight: 500;
            }

            .btn-filter {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 8px 16px;
                background: white;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                font-size: 14px;
                color: #374151;
                cursor: pointer;
                transition: all 0.2s;
                font-weight: 500;
            }

            .btn-filter:hover {
                background: #f9fafb;
                border-color: #9ca3af;
            }

            .search-box {
                position: relative;
            }

            .search-box input {
                padding: 8px 16px 8px 40px;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                width: 300px;
                font-size: 14px;
                transition: all 0.2s;
            }

            .search-box input:focus {
                outline: none;
                border-color: #5b21b6;
                box-shadow: 0 0 0 3px rgba(91, 33, 182, 0.1);
            }

            .search-box i {
                position: absolute;
                left: 14px;
                top: 50%;
                transform: translateY(-50%);
                color: #9ca3af;
            }

            /* Enhanced Empty State */
            .empty-state {
                text-align: center;
                padding: 80px 20px;
                max-width: 400px;
                margin: 40px auto;
            }

            .empty-state-icon {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 24px;
                color: #5b21b6;
                font-size: 48px;
            }

            .empty-state-title {
                font-size: 24px;
                font-weight: 700;
                color: #111827;
                margin-bottom: 12px;
            }

            .empty-state-text {
                font-size: 15px;
                color: #6b7280;
                line-height: 1.6;
                margin-bottom: 24px;
            }

            .btn-empty-action {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 12px 24px;
                background: #5b21b6;
                color: white;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                font-size: 15px;
                transition: all 0.2s;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            .btn-empty-action:hover {
                background: #4c1d95;
                color: white;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(91, 33, 182, 0.3);
            }

            /* Content Grid */
            .content-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 20px;
            }

            .content-card {
                background: white;
                border-radius: 12px;
                border: 1px solid #e5e7eb;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                cursor: pointer;
                position: relative;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }

            .content-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
                border-color: #c4b5fd;
            }

            .card-cover {
                height: 140px;
                background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow: hidden;
            }

            .card-cover-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.3s;
            }

            .content-card:hover .card-cover-image {
                transform: scale(1.05);
            }

            .card-cover-fallback {
                color: #9ca3af;
                font-size: 32px;
            }

            .card-content {
                padding: 16px;
                flex: 1;
                display: flex;
                flex-direction: column;
            }

            .card-header-inner {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                margin-bottom: 12px;
            }

            .card-info {
                flex: 1;
                min-width: 0;
            }

            .card-title {
                font-size: 16px;
                font-weight: 600;
                color: #111827;
                margin-bottom: 8px;
                line-height: 1.4;
                overflow: hidden;
                text-overflow: ellipsis;
                display: -webkit-box;
                line-clamp: 2;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }

            .card-meta {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: #6b7280;
                flex-wrap: wrap;
            }

            .card-meta i {
                margin-right: 4px;
                font-size: 12px;
            }

            .meta-dot {
                color: #d1d5db;
            }

            .card-footer-inner {
                margin-top: auto;
                padding-top: 12px;
                border-top: 1px solid #f3f4f6;
            }

            .card-time {
                font-size: 12px;
                color: #9ca3af;
                display: flex;
                align-items: center;
            }

            .card-menu {
                width: 32px;
                height: 32px;
                border-radius: 6px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6b7280;
                transition: all 0.2s;
                flex-shrink: 0;
            }

            .card-menu:hover {
                background: #f3f4f6;
                color: #111827;
            }

            /* Floating Action Button */
            .fab {
                position: fixed;
                bottom: 32px;
                right: 32px;
                width: 56px;
                height: 56px;
                background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%);
                color: white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                box-shadow: 0 4px 16px rgba(91, 33, 182, 0.4);
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 100;
            }

            .fab:hover {
                transform: scale(1.1) rotate(90deg);
                box-shadow: 0 8px 24px rgba(91, 33, 182, 0.5);
                color: white;
            }

            .fab:active {
                transform: scale(0.95);
            }

            /* Alert Styling */
            .alert {
                border-radius: 12px;
                border: none;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            /* Responsive Design */
            @media (max-width: 1280px) {
                .content-grid {
                    grid-template-columns: repeat(3, 1fr);
                }
            }

            @media (max-width: 1024px) {
                .content-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (max-width: 768px) {
                .content-area {
                    padding: 20px;
                }

                .content-grid {
                    grid-template-columns: 1fr;
                }

                .toolbar {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }

                .toolbar-left {
                    width: 100%;
                }

                .search-box {
                    width: 100%;
                }

                .search-box input {
                    width: 100%;
                }

                .fab {
                    bottom: 20px;
                    right: 20px;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Search functionality
            function searchTryouts() {
                const input = document.getElementById('searchInput');
                const filter = input.value.toLowerCase();
                const grid = document.getElementById('tryoutGrid');
                const cards = grid.getElementsByClassName('content-card');

                for (let i = 0; i < cards.length; i++) {
                    const title = cards[i].getAttribute('data-title');
                    if (title.indexOf(filter) > -1) {
                        cards[i].style.display = "flex";
                    } else {
                        cards[i].style.display = "none";
                    }
                }
            }
        </script>
    @endpush
@endsection
