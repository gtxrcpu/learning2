@extends('layouts.admin')

@section('title', 'Manajemen Course')

@section('content')
    <div class="ca-wrap">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="ca-alert ca-alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="ca-alert ca-alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Page Header --}}
        <div class="ca-page-header">
            <div>
                <h1 class="ca-page-title">Manajemen Course</h1>
                <p class="ca-page-sub">Kelola semua course yang tersedia untuk siswa</p>
            </div>
            <a href="{{ route('admin.courses.create') }}" class="ca-btn-primary">
                <i class="fas fa-plus"></i> Tambah Course
            </a>
        </div>

        {{-- Filters Toolbar --}}
        <form method="GET" action="{{ route('admin.courses.index') }}" id="filterForm">
            <div class="ca-toolbar">
                <div class="ca-toolbar-left">
                    {{-- Status Filter --}}
                    <div class="ca-filter-group">
                        <button type="button"
                            class="ca-filter-btn {{ request('status') === null && request('price_type') === null && !request('search') ? 'active' : '' }}"
                            onclick="clearFilters()">Semua</button>
                        <button type="button" class="ca-filter-btn {{ request('status') === '1' ? 'active' : '' }}"
                            onclick="setFilter('status','1')">Aktif</button>
                        <button type="button" class="ca-filter-btn {{ request('status') === '0' ? 'active' : '' }}"
                            onclick="setFilter('status','0')">Non-Aktif</button>
                        <span class="ca-divider">|</span>
                        <button type="button" class="ca-filter-btn {{ request('price_type') === 'free' ? 'active' : '' }}"
                            onclick="setFilter('price_type','free')">Gratis</button>
                        <button type="button" class="ca-filter-btn {{ request('price_type') === 'paid' ? 'active' : '' }}"
                            onclick="setFilter('price_type','paid')">Berbayar</button>
                    </div>
                    <span class="ca-count">{{ $courses->total() }} course</span>
                </div>
                <div class="ca-toolbar-right">
                    {{-- Sort --}}
                    <select name="sort" class="ca-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga ↑</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga ↓</option>
                    </select>
                    {{-- Search --}}
                    <div class="ca-search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari course..."
                            id="searchInput" autocomplete="off">
                    </div>
                    <input type="hidden" name="status" id="statusFilter" value="{{ request('status') ?? '' }}">
                    <input type="hidden" name="price_type" id="priceFilter" value="{{ request('price_type') ?? '' }}">
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="ca-table-wrap">
            <table class="ca-table">
                <thead>
                    <tr>
                        <th style="width: 56px;">Cover</th>
                        <th>Judul Course</th>
                        <th style="width: 140px;">Harga</th>
                        <th style="width: 110px;">Enrollments</th>
                        <th style="width: 120px;">Status</th>
                        <th style="width: 120px;">Dibuat</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr id="row-{{ $course->id }}">
                            {{-- Cover --}}
                            <td>
                                <div class="ca-thumb-wrap">
                                    @if($course->cover_image)
                                        <img src="{{ $course->cover_url }}" alt="{{ $course->judul }}" class="ca-thumb"
                                            loading="lazy"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                        <div class="ca-thumb-fallback" style="display:none;">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                    @else
                                        <div class="ca-thumb-fallback">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            {{-- Title --}}
                            <td>
                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="ca-title-link">
                                    {{ $course->judul }}
                                </a>
                                @if($course->deskripsi)
                                    <div class="ca-subtitle">{{ Str::limit(strip_tags($course->deskripsi), 60) }}</div>
                                @endif
                            </td>

                            {{-- Price --}}
                            <td>
                                @if($course->is_free)
                                    <span class="ca-badge ca-badge-green"><i class="fas fa-unlock me-1"></i>Gratis</span>
                                @else
                                    <span class="ca-badge ca-badge-blue">{{ $course->formatted_price }}</span>
                                @endif
                            </td>

                            {{-- Enrollments --}}
                            <td>
                                <span class="ca-enrollment">
                                    <i class="fas fa-users"></i>
                                    {{ number_format($course->enrollment_count ?? 0) }}
                                </span>
                            </td>

                            {{-- Status Toggle --}}
                            <td>
                                <label class="ca-toggle" title="Klik untuk ubah status">
                                    <input type="checkbox" class="ca-toggle-input" {{ $course->status ? 'checked' : '' }}
                                        onchange="toggleStatus({{ $course->id }}, this)">
                                    <span class="ca-toggle-slider"></span>
                                </label>
                                <div class="ca-status-label {{ $course->status ? 'text-success' : 'text-muted' }}"
                                    id="status-label-{{ $course->id }}">
                                    {{ $course->status ? 'Aktif' : 'Non-Aktif' }}
                                </div>
                            </td>

                            {{-- Date --}}
                            <td>
                                <span class="ca-date">{{ $course->created_at->format('d M Y') }}</span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="ca-actions">
                                    <a href="{{ route('admin.courses.edit', $course->id) }}"
                                        class="ca-action-btn ca-action-edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <button type="button" class="ca-action-btn ca-action-delete" title="Hapus"
                                        onclick="confirmDelete({{ $course->id }}, '{{ addslashes($course->judul) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="ca-empty">
                                    <div class="ca-empty-icon"><i class="fas fa-graduation-cap"></i></div>
                                    <h3>Belum ada course</h3>
                                    <p>Buat course pertama Anda untuk mulai menarik siswa.</p>
                                    <a href="{{ route('admin.courses.create') }}" class="ca-btn-primary">
                                        <i class="fas fa-plus"></i> Buat Course Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($courses->hasPages())
            <div class="ca-pagination">
                {{ $courses->links() }}
            </div>
        @endif

        {{-- Delete Confirm Modal --}}
        <div class="ca-modal-backdrop" id="deleteModal" style="display:none;">
            <div class="ca-modal">
                <div class="ca-modal-icon"><i class="fas fa-trash-alt"></i></div>
                <h4 class="ca-modal-title">Hapus Course?</h4>
                <p class="ca-modal-text">Course "<strong id="deleteName"></strong>" akan dihapus permanen beserta semua
                    datanya. Tindakan ini tidak bisa dibatalkan.</p>
                <div class="ca-modal-actions">
                    <button class="ca-btn-gray" onclick="closeDeleteModal()">Batal</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ca-btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .ca-wrap {
            padding: 32px;
            max-width: 100%;
        }

        /* Alert */
        .ca-alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
        }

        .ca-alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .ca-alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Page Header */
        .ca-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .ca-page-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .ca-page-sub {
            font-size: 14px;
            color: #6b7280;
            margin: 4px 0 0;
        }

        .ca-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #5b21b6;
            color: white;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .ca-btn-primary:hover {
            background: #4c1d95;
            color: white;
        }

        /* Toolbar */
        .ca-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .ca-toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .ca-toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ca-filter-group {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #f3f4f6;
            padding: 4px;
            border-radius: 8px;
        }

        .ca-filter-btn {
            padding: 6px 14px;
            border: none;
            background: transparent;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.15s;
        }

        .ca-filter-btn.active {
            background: white;
            color: #5b21b6;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }

        .ca-filter-btn:hover:not(.active) {
            color: #111827;
        }

        .ca-divider {
            color: #d1d5db;
        }

        .ca-count {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        .ca-select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            color: #374151;
            background: white;
            cursor: pointer;
        }

        .ca-search-box {
            position: relative;
        }

        .ca-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 13px;
        }

        .ca-search-box input {
            padding: 8px 16px 8px 36px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            width: 260px;
            font-size: 13px;
            transition: all 0.2s;
        }

        .ca-search-box input:focus {
            outline: none;
            border-color: #5b21b6;
            box-shadow: 0 0 0 3px rgba(91, 33, 182, 0.1);
        }

        /* Table */
        .ca-table-wrap {
            background: white;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        .ca-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ca-table thead th {
            background: #f9fafb;
            padding: 13px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e5e7eb;
        }

        .ca-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.15s;
        }

        .ca-table tbody tr:last-child {
            border-bottom: none;
        }

        .ca-table tbody tr:hover {
            background: #fafafa;
        }

        .ca-table td {
            padding: 14px 16px;
            font-size: 14px;
            color: #374151;
            vertical-align: middle;
        }

        /* Thumbnail */
        .ca-thumb-wrap {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            overflow: hidden;
        }

        .ca-thumb {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
        }

        .ca-thumb-fallback {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7c3aed;
            font-size: 18px;
        }

        /* Title */
        .ca-title-link {
            font-weight: 600;
            color: #111827;
            text-decoration: none;
            transition: color 0.15s;
        }

        .ca-title-link:hover {
            color: #5b21b6;
        }

        .ca-subtitle {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 3px;
        }

        /* Badges */
        .ca-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .ca-badge-green {
            background: #dcfce7;
            color: #166534;
        }

        .ca-badge-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* Enrollment */
        .ca-enrollment {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #6b7280;
        }

        /* Toggle */
        .ca-toggle {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
            cursor: pointer;
        }

        .ca-toggle-input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .ca-toggle-slider {
            position: absolute;
            inset: 0;
            background: #d1d5db;
            border-radius: 22px;
            transition: 0.3s;
        }

        .ca-toggle-slider::before {
            content: '';
            position: absolute;
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .ca-toggle-input:checked+.ca-toggle-slider {
            background: #22c55e;
        }

        .ca-toggle-input:checked+.ca-toggle-slider::before {
            transform: translateX(18px);
        }

        .ca-status-label {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 4px;
        }

        .text-success {
            color: #16a34a !important;
        }

        /* Date */
        .ca-date {
            font-size: 13px;
            color: #9ca3af;
        }

        /* Actions */
        .ca-actions {
            display: flex;
            gap: 6px;
        }

        .ca-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }

        .ca-action-edit {
            color: #5b21b6;
        }

        .ca-action-edit:hover {
            background: #f5f3ff;
            border-color: #c4b5fd;
            color: #5b21b6;
        }

        .ca-action-delete {
            color: #dc2626;
        }

        .ca-action-delete:hover {
            background: #fef2f2;
            border-color: #fecaca;
        }

        /* Empty State */
        .ca-empty {
            text-align: center;
            padding: 80px 24px;
        }

        .ca-empty-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: #7c3aed;
            margin: 0 auto 20px;
        }

        .ca-empty h3 {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .ca-empty p {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        /* Pagination */
        .ca-pagination {
            margin-top: 24px;
        }

        /* Modal */
        .ca-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ca-modal {
            background: white;
            border-radius: 20px;
            padding: 36px 32px;
            max-width: 420px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .ca-modal-icon {
            width: 64px;
            height: 64px;
            background: #fef2f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #dc2626;
            margin: 0 auto 20px;
        }

        .ca-modal-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #111827;
        }

        .ca-modal-text {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .ca-modal-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .ca-btn-gray {
            padding: 10px 24px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .ca-btn-danger {
            padding: 10px 24px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .ca-btn-danger:hover {
            background: #b91c1c;
        }

        @media (max-width: 768px) {
            .ca-wrap {
                padding: 16px;
            }

            .ca-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .ca-search-box input {
                width: 100%;
            }

            .ca-table-wrap {
                overflow-x: auto;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Search with enter / on type
        document.getElementById('searchInput')?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') this.closest('form').submit();
        });

        // Filter helpers
        function setFilter(key, value) {
            document.getElementById('statusFilter').value = key === 'status' ? value : '';
            document.getElementById('priceFilter').value = key === 'price_type' ? value : '';
            document.getElementById('filterForm').submit();
        }
        function clearFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('priceFilter').value = '';
            document.getElementById('filterForm').submit();
        }

        // Toggle status AJAX
        function toggleStatus(id, checkbox) {
            const label = document.getElementById('status-label-' + id);
            fetch(`/admin/courses/${id}/toggle-status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        label.textContent = data.status ? 'Aktif' : 'Non-Aktif';
                        label.className = 'ca-status-label ' + (data.status ? 'text-success' : 'text-muted');
                    } else {
                        checkbox.checked = !checkbox.checked; // revert
                    }
                })
                .catch(() => { checkbox.checked = !checkbox.checked; });
        }

        // Delete confirm
        function confirmDelete(id, name) {
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteForm').action = `/admin/courses/${id}`;
            document.getElementById('deleteModal').style.display = 'flex';
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        document.getElementById('deleteModal')?.addEventListener('click', function (e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
@endpush