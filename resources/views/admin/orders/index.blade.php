@extends('layouts.admin')
@section('title', 'Manajemen Order')

@section('content')
<div class="admin-orders-container">
    {{-- Header Section --}}
    <div class="ao-header">
        <div class="ao-header-left">
            <h1 class="ao-page-title">Manajemen Order</h1>
            <p class="ao-page-subtitle">Pusat kontrol dan pemantauan transaksi e-learning Anda.</p>
        </div>
        <div class="ao-header-actions">
            <a href="{{ route('admin.orders.export', request()->only(['date_from', 'date_to', 'status'])) }}" class="btn-export">
                <i class="fas fa-file-export"></i> Export Data
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success">
            <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
            <div class="alert-text">{{ session('success') }}</div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'"><i class="fas fa-times"></i></button>
        </div>
    @endif

    {{-- Data Visualization & Metrics Grid --}}
    <div class="ao-metrics-grid">
        <div class="metric-card bg-gradient-purple">
            <div class="metric-icon"><i class="fas fa-wallet"></i></div>
            <div class="metric-info">
                <p class="metric-label">Total Revenue</p>
                <h3 class="metric-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
            </div>
            <div class="metric-bg-pattern"><i class="fas fa-chart-line"></i></div>
        </div>
        
        <div class="metric-card bg-gradient-green">
            <div class="metric-icon"><i class="fas fa-coins"></i></div>
            <div class="metric-info">
                <p class="metric-label">Revenue Hari Ini</p>
                <h3 class="metric-value">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</h3>
            </div>
            <div class="metric-bg-pattern"><i class="fas fa-arrow-trend-up"></i></div>
        </div>

        <div class="metric-card style-clean">
            <div class="metric-icon color-warning"><i class="fas fa-hourglass-half"></i></div>
            <div class="metric-info">
                <p class="metric-label text-dark">Pending Orders</p>
                <h3 class="metric-value text-dark">{{ number_format($stats['pending_count']) }} <span class="text-sm">Menunggu</span></h3>
            </div>
        </div>

        <div class="metric-card style-clean">
            <div class="metric-icon color-blue"><i class="fas fa-shopping-cart"></i></div>
            <div class="metric-info">
                <p class="metric-label text-dark">Total Transaksi</p>
                <h3 class="metric-value text-dark">{{ number_format($stats['total_orders']) }} <span class="text-sm">Order</span></h3>
            </div>
        </div>
    </div>

    {{-- Advanced Filtering System --}}
    <div class="ao-filter-section">
        <form method="GET" class="filter-form">
            <div class="filter-group focus-ring search-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" class="filter-input" placeholder="Cari kode order, nama pembeli..." value="{{ request('search') }}">
            </div>
            
            <div class="filter-group">
                <select name="status" class="filter-select custom-select">
                    <option value="">Semua Status</option>
                    @foreach(['pending' => 'Pending/QRIS', 'verifying' => 'Menunggu Verifikasi', 'paid' => 'Selesai/Lunas', 'failed' => 'Gagal', 'expired' => 'Kadaluarsa', 'refunded' => 'Refund'] as $v => $l)
                        <option value="{{ $v }}" {{ request('status') == $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group date-picker">
                <input type="date" name="date_from" class="filter-input" value="{{ request('date_from') }}" placeholder="Dari">
            </div>
            <div class="filter-span">s/d</div>
            <div class="filter-group date-picker">
                <input type="date" name="date_to" class="filter-input" value="{{ request('date_to') }}" placeholder="Sampai">
            </div>

            <button type="submit" class="btn-primary-modern">
                Filter <i class="fas fa-sliders-h ml-1"></i>
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn-icon-reset" title="Reset Filters">
                <i class="fas fa-redo-alt"></i>
            </a>
        </form>
    </div>

    {{-- Order Table Data --}}
    <div class="table-card-wrapper shadow-smooth">
        <div class="table-responsive">
            <table class="ao-table-modern">
                <thead>
                    <tr>
                        <th width="15%">Order Code</th>
                        <th width="20%">Customer Info</th>
                        <th width="20%">Item Pembelian</th>
                        <th width="12%">Total</th>
                        <th width="10%">Metode</th>
                        <th width="10%">Status</th>
                        <th width="10%">Tanggal</th>
                        <th width="3%" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="table-row {{ in_array($order->status, ['pending','verifying']) ? 'row-highlight-action' : '' }}">
                            <td>
                                <div class="order-id-badge">
                                    <i class="fas fa-hashtag"></i> {{ $order->order_code }}
                                </div>
                            </td>
                            <td>
                                <div class="customer-profile">
                                    <div class="cp-avatar">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
                                    <div class="cp-details">
                                        <div class="cp-name">{{ $order->user->name }}</div>
                                        <div class="cp-email">{{ $order->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="item-cell tooltip-trigger" title="{{ $order->items->pluck('name')->implode(', ') }}">
                                    <span class="item-count">{{ $order->items->count() }}x</span> 
                                    <span class="item-names">{{ Str::limit($order->items->pluck('name')->implode(', '), 30) }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="amount-cell">{{ $order->formatted_total }}</div>
                            </td>
                            <td>
                                <span class="method-chip">{{ strtoupper($order->payment_method ?? '—') }}</span>
                            </td>
                            <td>
                                <span class="status-badge st-{{ $order->status_color }}">
                                    <span class="st-dot"></span> {{ $order->status_label }}
                                </span>
                            </td>
                            <td>
                                <div class="date-cell">
                                    <div class="dc-date">{{ $order->created_at->format('d M Y') }}</div>
                                    <div class="dc-time">{{ $order->created_at->format('H:i') }} WIB</div>
                                </div>
                            </td>
                            <td class="action-cell">
                                <div class="action-buttons-group">
                                    @if(in_array($order->status, ['pending', 'verifying']))
                                        <form action="{{ route('admin.orders.approve', $order->order_code) }}" method="POST" class="inline-block" style="display:inline-block">
                                            @csrf
                                            <button type="button" class="btn-action action-approve" title="Setujui Pembayaran" data-order="{{ $order->order_code }}" data-name="{{ $order->user->name }}" onclick="submitApprove(this)">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.orders.show', $order->order_code) }}" class="btn-action action-view" title="Detail Order">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state-modern">
                                    <div class="es-icon"><i class="fas fa-inbox"></i></div>
                                    <h4>Tidak Ada Data</h4>
                                    <p>Belum ada order yang sesuai dengan filter pencarian ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="pagination-footer">
            {{ $orders->links() }}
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
        --c-text-secondary: #64748b;
        --c-text-muted: #94a3b8;
        --c-border: #e2e8f0;
        
        --c-primary: #6366f1;
        --c-primary-dark: #4f46e5;
        --c-primary-light: #e0e7ff;
        
        --c-success: #10b981;
        --c-success-bg: #d1fae5;
        --c-warning: #f59e0b;
        --c-warning-bg: #fef3c7;
        --c-danger: #ef4444;
        --c-danger-bg: #fee2e2;
        --c-info: #3b82f6;
        --c-info-bg: #dbeafe;
        
        --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        
        --radius-sm: 6px;
        --radius-md: 12px;
        --radius-lg: 16px;
        
        --transition-fast: 150ms ease;
        --transition-normal: 300ms ease;
    }

    .admin-orders-container {
        font-family: 'Inter', sans-serif;
        color: var(--c-text-primary);
        max-width: 1400px;
        margin: 0 auto;
        padding: 32px 24px;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Header */
    .ao-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 32px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .ao-page-title {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 6px 0;
        background: linear-gradient(90deg, #1e293b, #475569);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .ao-page-subtitle {
        font-size: 14px;
        color: var(--c-text-secondary);
        margin: 0;
    }

    .btn-export {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        color: var(--c-text-primary);
        padding: 10px 20px;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: var(--transition-fast);
        box-shadow: var(--shadow-sm);
    }

    .btn-export:hover {
        background: var(--c-bg);
        border-color: var(--c-primary);
        color: var(--c-primary);
        transform: translateY(-2px);
    }

    /* Alert */
    .alert-modern-success {
        display: flex;
        align-items: center;
        background: var(--c-success-bg);
        border-left: 4px solid var(--c-success);
        padding: 16px 20px;
        border-radius: var(--radius-md);
        margin-bottom: 32px;
        box-shadow: var(--shadow-sm);
    }

    .alert-icon {
        color: var(--c-success);
        font-size: 20px;
        margin-right: 12px;
    }

    .alert-text {
        color: #065f46;
        font-size: 14px;
        font-weight: 500;
        flex: 1;
    }

    .alert-close {
        background: transparent;
        border: none;
        color: #065f46;
        cursor: pointer;
        opacity: 0.7;
    }

    /* Metrics Grid */
    .ao-metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .metric-card {
        position: relative;
        border-radius: var(--radius-lg);
        padding: 24px;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        gap: 20px;
        transition: var(--transition-normal);
        color: white;
    }

    .metric-card:hover { transform: translateY(-5px); }
    .bg-gradient-purple { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); }
    .bg-gradient-green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .style-clean { background: var(--c-surface); border: 1px solid var(--c-border); box-shadow: var(--shadow-sm); }

    .metric-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        background: rgba(255, 255, 255, 0.2);
        z-index: 2;
    }
    .style-clean .metric-icon { background: var(--c-bg); }
    .color-warning { color: var(--c-warning); }
    .color-blue { color: var(--c-primary); }

    .metric-info { z-index: 2; flex:1; }
    .metric-label { font-size: 13px; font-weight: 500; margin: 0 0 6px 0; opacity: 0.9; text-transform: uppercase; }
    .metric-value { font-size: 26px; font-weight: 800; margin: 0; line-height: 1; letter-spacing: -0.5px; }
    .metric-value .text-sm { font-size: 13px; font-weight: 500; opacity: 0.7; }
    
    .metric-bg-pattern {
        position: absolute; right: -10px; bottom: -20px; font-size: 110px; opacity: 0.1;
        transform: rotate(-15deg); z-index: 1; pointer-events: none;
    }

    /* Filters */
    .ao-filter-section {
        background: var(--c-surface);
        padding: 20px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--c-border);
        margin-bottom: 24px;
    }
    .filter-form { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; }
    .filter-group { position: relative; flex: 1; min-width: 150px; }
    .search-group { flex: 2; min-width: 250px; }
    .search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--c-text-muted); }
    .filter-input, .filter-select {
        width: 100%; border: 1px solid var(--c-border); border-radius: var(--radius-md);
        padding: 10px 14px; font-size: 13px; outline: none; transition: 0.2s;
    }
    .search-group .filter-input { padding-left: 36px; }
    .filter-input:focus, .filter-select:focus { border-color: var(--c-primary); box-shadow: 0 0 0 3px var(--c-primary-light); }
    .filter-span { color: var(--c-text-muted); font-size: 13px; }
    
    .btn-primary-modern {
        background: var(--c-primary); color: white; border: none; padding: 10px 20px;
        border-radius: var(--radius-md); font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.2s;
    }
    .btn-primary-modern:hover { background: var(--c-primary-dark); transform: translateY(-1px); }
    .btn-icon-reset {
        display: flex; align-items: center; justify-content: center; width: 40px; height: 40px;
        border-radius: var(--radius-md); color: var(--c-text-secondary); border: 1px solid var(--c-border); transition: 0.2s;
    }
    .btn-icon-reset:hover { background: var(--c-danger-bg); color: var(--c-danger); }

    /* Table */
    .table-card-wrapper {
        background: var(--c-surface); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);
        border: 1px solid var(--c-border); overflow: hidden;
    }
    .table-responsive { width: 100%; overflow-x: auto; }
    .ao-table-modern { width: 100%; border-collapse: collapse; text-align: left; }
    .ao-table-modern th {
        background: #f1f5f9; color: var(--c-text-secondary); font-size: 12px; font-weight: 600;
        text-transform: uppercase; padding: 16px; border-bottom: 1px solid var(--c-border); white-space: nowrap;
    }
    .ao-table-modern td { padding: 16px; border-bottom: 1px solid var(--c-border); vertical-align: middle; }
    .table-row:hover td { background-color: #f8fafc; }

    /* Highlights */
    .row-highlight-action td { background-color: #fefce8; position: relative; }
    .row-highlight-action td:first-child::before {
        content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--c-warning);
    }
    .row-highlight-action:hover td { background-color: #fef9c3; }

    /* Components */
    .order-id-badge {
        font-family: monospace; font-weight: 700; font-size: 13px; color: var(--c-primary);
        background: var(--c-primary-light); padding: 4px 8px; border-radius: 6px; display: inline-block;
    }
    .customer-profile { display: flex; align-items: center; gap: 12px; }
    .cp-avatar {
        width: 32px; height: 32px; border-radius: 8px; background: #e2e8f0;
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;
    }
    .cp-name { font-weight: 600; font-size: 13px; line-height: 1.2; }
    .cp-email { font-size: 11px; color: var(--c-text-secondary); }
    .item-cell { display: flex; align-items: center; gap: 8px; }
    .item-count { background: var(--c-bg); border: 1px solid var(--c-border); padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: 700; }
    .item-names { font-size: 13px; font-weight: 500; }
    .amount-cell { font-weight: 700; font-size: 14px; }
    .method-chip { font-size: 11px; font-weight: 600; padding: 4px 8px; border: 1px solid var(--c-border); border-radius: 6px; display: inline-block; }
    
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .st-dot { width: 6px; height: 6px; border-radius: 50%; }
    .st-success { background: var(--c-success-bg); color: #065f46; } .st-success .st-dot { background: var(--c-success); }
    .st-warning { background: var(--c-warning-bg); color: #92400e; } .st-warning .st-dot { background: var(--c-warning); }
    .st-danger { background: var(--c-danger-bg); color: #991b1b; } .st-danger .st-dot { background: var(--c-danger); }
    .st-info { background: var(--c-info-bg); color: #1e40af; } .st-info .st-dot { background: var(--c-info); }
    .st-secondary { background: #f1f5f9; color: #475569; } .st-secondary .st-dot { background: #94a3b8; }

    .date-cell { line-height: 1.4; }
    .dc-date { font-size: 13px; font-weight: 600; }
    .dc-time { font-size: 11px; color: var(--c-text-secondary); }

    .action-buttons-group { display: flex; gap: 6px; justify-content: flex-end; }
    .btn-action {
        width: 32px; height: 32px; border-radius: 8px; border: none; display: inline-flex;
        align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; font-size: 13px; text-decoration: none;
    }
    .action-view { background: var(--c-bg); color: var(--c-text-secondary); border: 1px solid var(--c-border); }
    .action-view:hover { background: var(--c-primary-light); color: var(--c-primary); }
    .action-approve { background: var(--c-success-bg); color: var(--c-success); }
    .action-approve:hover { background: var(--c-success); color: white; transform: scale(1.05); }

    .empty-state-modern { padding: 60px 20px; text-align: center; }
    .es-icon { font-size: 48px; color: var(--c-border); margin-bottom: 16px; }
    .empty-state-modern h4 { margin: 0 0 8px 0; font-weight: 700; }
    .empty-state-modern p { margin: 0; color: var(--c-text-secondary); font-size: 14px; }
    .pagination-footer { padding: 16px 20px; border-top: 1px solid var(--c-border); }

    .inline-block { display: inline-block; }
</style>
@endpush

@push('scripts')
<script>
    function submitApprove(btn) {
        const order = btn.dataset.order;
        const name  = btn.dataset.name;
        if (!confirm(`Tindakan Diperlukan:\n\nYakin menyetujui order ${order}?\Akses akan diberikan segera ke ${name}.`)) return;
        btn.closest('form').submit();
    }
</script>
@endpush