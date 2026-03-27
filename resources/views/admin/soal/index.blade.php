@extends('layouts.admin')
@section('title', 'Question Bank Management')

@section('header_actions')
    <a href="{{ route('admin.soal.bulk-create') ?? '#' }}" class="btn-action-modern btn-outline bg-white me-2">
        <i class="fas fa-file-import pr-1"></i> Import Bulk
    </a>
    <a href="{{ route('admin.soal.create') }}" class="btn-action-modern btn-primary">
        <i class="fas fa-plus pr-1"></i> Buat Soal Baru
    </a>
@endsection

@section('content')
<div class="admin-dashboard-container">
    
    @if(session('success'))
        <div class="alert-modern success-alert mb-4">
            <i class="fas fa-check-circle alert-icon"></i>
            <div class="alert-content">
                <p>{{ session('success') }}</p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <!-- Filter & Search Section -->
    <div class="pd-card shadow-smooth mb-4 p-4 filters-wrapper">
        <form action="{{ route('admin.soal.index') }}" method="GET" id="filterForm" class="filter-grid">
            
            <div class="filter-col">
                <label class="filter-label">Tugas / Tryout</label>
                <div class="input-modern-group">
                    <span class="group-icon"><i class="fas fa-clipboard-list"></i></span>
                    <select name="tugas_id" class="form-control-modern" onchange="loadSesi(this.value)">
                        <option value="">Semua Tryout / Test</option>
                        @foreach($tugasList as $t)
                            <option value="{{ $t->id }}" {{ request('tugas_id') == $t->id ? 'selected' : '' }}>
                                {{ Str::limit($t->judul, 40) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-col">
                <label class="filter-label">Sesi Ujian</label>
                <div class="input-modern-group">
                    <span class="group-icon"><i class="fas fa-layer-group"></i></span>
                    <select name="sesi_id" class="form-control-modern" id="sesiSelect" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua Sesi</option>
                        @if(isset($sesiList))
                            @foreach($sesiList as $s)
                                <option value="{{ $s->id }}" {{ request('sesi_id') == $s->id ? 'selected' : '' }}>
                                    {{ Str::limit($s->nama, 30) }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div class="filter-col">
                <label class="filter-label">Tipe Soal</label>
                <div class="input-modern-group">
                    <span class="group-icon"><i class="fas fa-sliders-h"></i></span>
                    <select name="tipe" class="form-control-modern" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua Tipe</option>
                        <option value="pilihan_ganda" {{ request('tipe') == 'pilihan_ganda' ? 'selected' : '' }}>Pilihan Ganda (PG)</option>
                        <option value="essay" {{ request('tipe') == 'essay' ? 'selected' : '' }}>Soal Uraian (Essay)</option>
                    </select>
                </div>
            </div>
            
            <div class="filter-col filter-actions d-none d-md-flex align-items-end">
                 <button type="submit" class="btn-action-modern btn-primary text-center" style="width: 100%;">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
            
        </form>
    </div>

    <!-- Table Section -->
    <div class="pd-card shadow-smooth">
        <div class="pd-card-header pb-0 border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h2><i class="fas fa-database text-primary me-2"></i> Database Bank Soal</h2>
            <span class="text-muted-force font-weight-bold" style="font-size:13px">{{ $soal->total() }} Item Total</span>
        </div>
        <div class="pd-card-body p-0 mt-2">
            <div class="table-responsive">
                <table class="pd-table-modern mb-0">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th width="350">Preview Konten Soal</th>
                            <th>Kategori Tipe</th>
                            <th class="text-center">Bobot / Poin</th>
                            <th>Tryout & Sesi Relasi</th>
                            <th width="100" class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($soal as $index => $item)
                            <tr class="table-row-hover align-middle">
                                <td class="text-center text-muted-force fw-bold">{{ $soal->firstItem() + $index }}</td>
                                
                                <td>
                                    <div class="soal-preview-wrapper" title="{{ strip_tags($item->konten) }}">
                                        {!! Str::limit(strip_tags($item->konten), 90) !!}
                                    </div>
                                    <div class="mt-1 d-flex gap-1 align-items-center">
                                        @if(!empty($item->pembahasan))
                                            <span class="badge rounded-pill bg-success fw-normal" style="font-size: 10px; padding: 3px 8px;"><i class="fas fa-check-circle me-1"></i> Ada Pembahasan</span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary fw-normal" style="font-size: 10px; padding: 3px 8px;"><i class="fas fa-times me-1"></i> Belum ada Pembahasan</span>
                                        @endif
                                        @if(strlen(strip_tags($item->konten)) == 0)
                                            <span class="badge rounded-pill bg-danger fw-normal" style="font-size: 10px; padding: 3px 8px;"><i class="fas fa-exclamation-triangle me-1"></i> Konten Kosong / Gambar Saja</span>
                                        @endif
                                    </div>
                                </td>
                                
                                <td>
                                    @if($item->tipe == 'pilihan_ganda')
                                        <div class="type-badge badge-pg">
                                            <i class="fas fa-check-square me-1"></i> Multi-choice
                                        </div>
                                    @else
                                        <div class="type-badge badge-essay">
                                            <i class="fas fa-pen me-1"></i> Essay
                                        </div>
                                    @endif
                                </td>
                                
                                <td class="text-center">
                                    <div class="poin-bubble">{{ $item->poin }}</div>
                                </td>
                                
                                <td>
                                    <div class="relation-grid">
                                        <div class="rel-item text-primary" title="{{ $item->sesi->tugas->judul ?? 'Orphan' }}">
                                            <i class="fas fa-book-open"></i> {{ Str::limit($item->sesi->tugas->judul ?? 'Tanpa Tryout', 20) }}
                                        </div>
                                        <div class="rel-item text-secondary">
                                            <i class="fas fa-layer-group"></i> {{ Str::limit($item->sesi->nama ?? 'Tanpa Sesi', 20) }}
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="text-right">
                                    <div class="action-flex">
                                        <a href="{{ route('admin.soal.edit', $item->id) }}" class="btn-icon-soft text-primary" title="Edit Item">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <form action="{{ route('admin.soal.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Peringatan: Menghapus soal bank akan menghilangkan soal ini dari Ujian dan Riwayat User. Lanjutkan menghapus permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-soft text-danger danger-hover" title="Hapus Permanen">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state-large">
                                        <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                                        <h3 class="empty-title">Database Kosong</h3>
                                        <p class="empty-desc">Tidak ada soal yang ditemukan berdasar kriteria filter Anda.</p>
                                        <a href="{{ route('admin.soal.create') }}" class="btn-action-modern btn-primary mt-3">
                                            Buat Soal Pertama Anda
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($soal->hasPages())
                <div class="pagination-wrapper">
                    {{ $soal->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --c-bg: #f8fafc;
        --c-surface: #ffffff;
        --c-text-primary: #0f172a;
        --c-text-secondary: #475569;
        --c-text-muted: #94a3b8;
        --c-border: #e2e8f0;
        
        --c-primary: #6366f1;
        --c-primary-dark: #4f46e5;
        --c-primary-light: #e0e7ff;
        
        --c-success: #10b981;
        --c-warning: #f59e0b;
        --c-danger: #ef4444;
        
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
    }

    /* Base Layout Utilities */
    .admin-dashboard-container { max-width: 1400px; margin: 0 auto; padding: 24px 32px; animation: fadeIn 0.4s ease; font-family: 'Inter', sans-serif;}
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .shadow-smooth { box-shadow: var(--shadow-sm); }
    .pd-card { background: var(--c-surface); border-radius: 16px; border: 1px solid var(--c-border); overflow: hidden; }
    .pd-card-header h2 { font-size: 16px; font-weight: 700; margin: 0; color: var(--c-text-primary); }
    .text-primary { color: var(--c-primary) !important; }
    .text-danger { color: var(--c-danger) !important; }
    .text-muted-force { color: var(--c-text-muted) !important; }

    /* Custom Alerts */
    .alert-modern { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-radius: 12px; font-size: 14px; font-weight: 500; }
    .success-alert { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
    .alert-icon { font-size: 18px; }
    .alert-content p { margin: 0; }
    .alert-close { margin-left: auto; background: none; border: none; color: inherit; opacity: 0.6; cursor: pointer; transition: 0.2s;}
    .alert-close:hover { opacity: 1; transform: scale(1.1); }

    /* Button Tokens */
    .btn-action-modern { display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; transition: 0.2s; cursor: pointer; border:none; outline:none; }
    .btn-outline { background: var(--c-surface); border: 1px solid var(--c-border); color: var(--c-text-primary); }
    .btn-outline:hover { background: var(--c-bg); border-color: var(--c-primary); color: var(--c-primary); transform: translateY(-2px); }
    .btn-primary { background: var(--c-primary); border: 1px solid var(--c-primary); color: white; }
    .btn-primary:hover { background: var(--c-primary-dark); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); color: white;}

    /* Filter Grid Area */
    .filter-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    @media (max-width: 900px) { .filter-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 500px) { .filter-grid { grid-template-columns: 1fr; } .filter-actions { display: block !important; margin-top:10px; } }
    
    .filter-label { font-size: 12px; font-weight: 700; color: var(--c-text-secondary); margin-bottom: 6px; display: block; text-transform: uppercase; letter-spacing: 0.5px;}
    .input-modern-group { display: flex; align-items: stretch; border: 1px solid var(--c-border); border-radius: 8px; overflow: hidden; background: var(--c-bg); transition: 0.2s; height: 40px;}
    .input-modern-group:focus-within { border-color: var(--c-primary); box-shadow: 0 0 0 3px var(--c-primary-light); }
    .group-icon { padding: 0 14px; background: transparent; color: var(--c-text-muted); display: flex; align-items: center; justify-content: center;}
    .form-control-modern { border: none; background: transparent; padding: 0 14px 0 0; width: 100%; font-size: 13px; font-weight: 500; color: var(--c-text-primary); outline: none; cursor: pointer;}

    /* Table System */
    .table-responsive { width: 100%; overflow-x: auto; }
    .pd-table-modern { width: 100%; border-collapse: collapse; text-align: left; }
    .pd-table-modern th { background: #f8fafc; color: var(--c-text-secondary); font-size: 12px; font-weight: 700; text-transform: uppercase; padding: 16px 20px; border-bottom: 1px solid var(--c-border); border-top: 1px solid var(--c-border); white-space: nowrap; }
    .pd-table-modern td { padding: 16px 20px; border-bottom: 1px solid var(--c-border); vertical-align: middle; transition: 0.2s; font-size: 13px; color: var(--c-text-primary); }
    .table-row-hover:hover td { background-color: #f8fafc; }
    .pd-table-modern tr:last-child td { border-bottom: none; }

    /* Content Cell Typography */
    .soal-preview-wrapper { font-weight: 500; line-height: 1.5; color: var(--c-text-primary); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word;}
    
    .type-badge { display: inline-flex; align-items: center; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing:0.5px; }
    .badge-pg { background: #e0e7ff; color: #4338ca; }
    .badge-essay { background: #fef3c7; color: #b45309; }

    .poin-bubble { display: inline-flex; justify-content: center; align-items: center; width: 32px; height: 32px; border-radius: 50%; background: #f8fafc; border: 1px solid #e2e8f0; font-weight: 800; font-size: 12px; color: var(--c-text-primary); }

    .relation-grid { display: flex; flex-direction: column; gap: 4px; }
    .rel-item { font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 6px; }
    .rel-item i { width: 14px; text-align: center; }

    .action-flex { display: flex; justify-content: flex-end; gap: 8px; }
    .btn-icon-soft { width: 34px; height: 34px; border-radius: 8px; background: var(--c-bg); border: 1px solid var(--c-border); color: var(--c-text-secondary); display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s; cursor: pointer;}
    .btn-icon-soft:hover { background: var(--c-primary-light); color: var(--c-primary); border-color: var(--c-primary-light); transform: translateY(-2px); }
    .danger-hover:hover { background: #fee2e2; color: #dc2626 !important; border-color: #fecaca; }

    /* Empty State */
    .empty-state-large { text-align: center; padding: 60px 20px; }
    .empty-icon { font-size: 64px; color: #cbd5e1; margin-bottom: 20px; }
    .empty-title { font-size: 20px; font-weight: 700; color: var(--c-text-primary); margin: 0 0 8px 0; }
    .empty-desc { font-size: 14px; color: var(--c-text-muted); margin: 0; }

    /* Pagination */
    .pagination-wrapper { padding: 16px 24px; border-top: 1px solid var(--c-border); background: var(--c-bg);}
    .pagination-wrapper svg { width: 1.25rem; height: 1.25rem; } /* Fix giant SVG tailwind icons */
    .pagination-wrapper nav { margin-bottom: 0; }
</style>
@endpush

@push('scripts')
<script>
    function loadSesi(tugasId) {
        const sesiSelect = document.getElementById('sesiSelect');
        document.getElementById('filterForm').submit();
    }
</script>
@endpush