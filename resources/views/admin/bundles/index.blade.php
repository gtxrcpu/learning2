@extends('layouts.admin')

@section('title', 'Manajemen Bundle / Paket')

@section('content')
    <div class="ca-wrap">

        @if(session('success'))
            <div class="ca-alert ca-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="ca-page-header">
            <div>
                <h1 class="ca-page-title">Bundling / Paket Course</h1>
                <p class="ca-page-sub">Buat paket kumpulan course dengan harga spesial lebih hemat</p>
            </div>
            <a href="{{ route('admin.bundles.create') }}" class="ca-btn-primary">
                <i class="fas fa-plus"></i> Buat Bundle
            </a>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.bundles.index') }}" id="filterForm">
            <div class="ca-toolbar">
                <div class="ca-toolbar-left">
                    <div class="ca-filter-group">
                        <button type="button" class="ca-filter-btn {{ !request('status') ? 'active' : '' }}"
                            onclick="document.getElementById('statusFilter').value=''; document.getElementById('filterForm').submit()">Semua</button>
                        <button type="button" class="ca-filter-btn {{ request('status') === '1' ? 'active' : '' }}"
                            onclick="document.getElementById('statusFilter').value='1'; document.getElementById('filterForm').submit()">Aktif</button>
                        <button type="button" class="ca-filter-btn {{ request('status') === '0' ? 'active' : '' }}"
                            onclick="document.getElementById('statusFilter').value='0'; document.getElementById('filterForm').submit()">Non-Aktif</button>
                    </div>
                    <span class="ca-count">{{ $bundles->total() }} bundle</span>
                </div>
                <div class="ca-toolbar-right">
                    <div class="ca-search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari bundle..."
                            onkeydown="if(event.key==='Enter')this.closest('form').submit()">
                    </div>
                    <input type="hidden" name="status" id="statusFilter" value="{{ request('status') ?? '' }}">
                </div>
            </div>
        </form>

        <div class="ca-table-wrap">
            <table class="ca-table">
                <thead>
                    <tr>
                        <th style="width:60px;">Cover</th>
                        <th>Nama Bundle</th>
                        <th style="width:90px;">Course</th>
                        <th style="width:130px;">Harga Normal</th>
                        <th style="width:130px;">Harga Bundle</th>
                        <th style="width:80px;">Diskon</th>
                        <th style="width:110px;">Status</th>
                        <th style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bundles as $bundle)
                        <tr id="row-{{ $bundle->id }}">
                            <td>
                                <div class="ca-thumb-wrap">
                                    @if($bundle->cover_image)
                                        <img src="{{ $bundle->cover_url }}" alt="{{ $bundle->nama }}" class="ca-thumb"
                                            loading="lazy"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                        <div class="ca-thumb-fallback" style="display:none;"><i class="fas fa-layer-group"></i>
                                        </div>
                                    @else
                                        <div class="ca-thumb-fallback"><i class="fas fa-layer-group"></i></div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.bundles.edit', $bundle->id) }}"
                                    class="ca-title-link">{{ $bundle->nama }}</a>
                                @if($bundle->deskripsi)
                                    <div class="ca-subtitle">{{ Str::limit(strip_tags($bundle->deskripsi), 60) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="ca-badge ca-badge-purple">
                                    <i class="fas fa-layer-group me-1"></i>{{ $bundle->courses->count() }}
                                </span>
                            </td>
                            <td>
                                <span class="ca-price-normal">{{ $bundle->formatted_harga_normal }}</span>
                            </td>
                            <td>
                                <span class="ca-price-bundle">{{ $bundle->formatted_harga_bundle }}</span>
                            </td>
                            <td>
                                @if($bundle->discount_percent > 0)
                                    <span class="ca-badge ca-badge-red">-{{ $bundle->discount_percent }}%</span>
                                @else
                                    <span class="text-muted" style="font-size:13px;">—</span>
                                @endif
                            </td>
                            <td>
                                <label class="ca-toggle">
                                    <input type="checkbox" class="ca-toggle-input" {{ $bundle->status ? 'checked' : '' }}
                                        onchange="toggleStatus({{ $bundle->id }}, this)">
                                    <span class="ca-toggle-slider"></span>
                                </label>
                                <div class="ca-status-label {{ $bundle->status ? 'text-success' : '' }}"
                                    id="status-label-{{ $bundle->id }}">
                                    {{ $bundle->status ? 'Aktif' : 'Non-Aktif' }}
                                </div>
                            </td>
                            <td>
                                <div class="ca-actions">
                                    <a href="{{ route('admin.bundles.edit', $bundle->id) }}"
                                        class="ca-action-btn ca-action-edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <button type="button" class="ca-action-btn ca-action-delete" title="Hapus"
                                        onclick="confirmDelete({{ $bundle->id }}, '{{ addslashes($bundle->nama) }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="ca-empty">
                                    <div class="ca-empty-icon"><i class="fas fa-layer-group"></i></div>
                                    <h3>Belum ada bundle</h3>
                                    <p>Buat paket course pertama untuk menarik lebih banyak siswa dengan harga hemat.</p>
                                    <a href="{{ route('admin.bundles.create') }}" class="ca-btn-primary"><i
                                            class="fas fa-plus"></i> Buat Bundle</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bundles->hasPages())
            <div class="ca-pagination">{{ $bundles->links() }}</div>
        @endif

        {{-- Delete Modal --}}
        <div class="ca-modal-backdrop" id="deleteModal" style="display:none;">
            <div class="ca-modal">
                <div class="ca-modal-icon"><i class="fas fa-trash-alt"></i></div>
                <h4 class="ca-modal-title">Hapus Bundle?</h4>
                <p class="ca-modal-text">Bundle "<strong id="deleteName"></strong>" akan dihapus permanen. Course di
                    dalamnya tidak akan ikut terhapus.</p>
                <div class="ca-modal-actions">
                    <button class="ca-btn-gray" onclick="closeDeleteModal()">Batal</button>
                    <form id="deleteForm" method="POST">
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
        .ca-wrap {
            padding: 32px;
        }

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

        .ca-count {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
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
        }

        .ca-search-box input:focus {
            outline: none;
            border-color: #5b21b6;
            box-shadow: 0 0 0 3px rgba(91, 33, 182, 0.1);
        }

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

        .ca-title-link {
            font-weight: 600;
            color: #111827;
            text-decoration: none;
        }

        .ca-title-link:hover {
            color: #5b21b6;
        }

        .ca-subtitle {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 3px;
        }

        .ca-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .ca-badge-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .ca-badge-red {
            background: #fef2f2;
            color: #dc2626;
        }

        .ca-price-normal {
            font-size: 12px;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .ca-price-bundle {
            font-size: 13px;
            font-weight: 700;
            color: #16a34a;
        }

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

        .ca-pagination {
            margin-top: 24px;
        }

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
        }

        .ca-btn-danger:hover {
            background: #b91c1c;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function toggleStatus(id, checkbox) {
            const label = document.getElementById('status-label-' + id);
            fetch(`/admin/bundles/${id}/toggle-status`, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        label.textContent = data.status ? 'Aktif' : 'Non-Aktif';
                        label.className = 'ca-status-label ' + (data.status ? 'text-success' : '');
                    } else { checkbox.checked = !checkbox.checked; }
                })
                .catch(() => { checkbox.checked = !checkbox.checked; });
        }
        function confirmDelete(id, name) {
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteForm').action = `/admin/bundles/${id}`;
            document.getElementById('deleteModal').style.display = 'flex';
        }
        function closeDeleteModal() { document.getElementById('deleteModal').style.display = 'none'; }
        document.getElementById('deleteModal')?.addEventListener('click', function (e) { if (e.target === this) closeDeleteModal(); });
    </script>
@endpush