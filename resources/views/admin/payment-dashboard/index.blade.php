@extends('layouts.admin')
@section('title', 'Payment Dashboard Analytics')

@section('header_actions')
    <form method="GET" class="period-form d-inline-block mr-2" id="periodForm">
        <div class="input-group-modern select-group bg-white" style="display:inline-flex; vertical-align:middle; border-radius: 8px; border: 1px solid #e2e8f0; overflow:hidden;">
            <select name="period" style="border:none; padding:8px 12px; font-size:13px; font-weight:600; outline:none; cursor:pointer;" onchange="document.getElementById('periodForm').submit()">
                <option value="7" {{ $period == 7 ? 'selected' : '' }}>7 Hari</option>
                <option value="30" {{ $period == 30 ? 'selected' : '' }}>30 Hari</option>
                <option value="90" {{ $period == 90 ? 'selected' : '' }}>3 Bulan</option>
            </select>
        </div>
    </form>
    <a href="{{ route('admin.orders.index') }}" class="btn-action-modern btn-outline bg-white me-2">
        <i class="fas fa-list pr-1"></i> Semua Order
    </a>
    <a href="{{ route('admin.orders.export') }}" class="btn-action-modern btn-primary">
        <i class="fas fa-download pr-1"></i> Export
    </a>
@endsection

@section('content')
<div class="admin-dashboard-container">
    {{-- Highlight Metrics --}}
    <div class="metrics-grid mb-3">
        {{-- Primary Stat --}}
        <div class="metric-card bg-gradient-purple highlight-hover text-white-force">
            <div class="mc-icon"><i class="fas fa-wallet text-white"></i></div>
            <div class="mc-content text-white-force">
                <p class="mc-label text-white-force">Revenue Bulan Ini</p>
                <h3 class="mc-value text-white-force">Rp {{ number_format($stats['revenue_month'], 0, ',', '.') }}</h3>
            </div>
            <div class="mc-bg-icon text-white"><i class="fas fa-chart-line"></i></div>
        </div>

        {{-- Success Stat --}}
        <div class="metric-card bg-gradient-green highlight-hover text-white-force">
            <div class="mc-icon"><i class="fas fa-check-circle text-white"></i></div>
            <div class="mc-content text-white-force">
                <p class="mc-label text-white-force">Total Order Lunas</p>
                <h3 class="mc-value text-white-force">{{ number_format($stats['orders_paid']) }} <span class="mc-small text-white-opacity">Trx</span></h3>
            </div>
            <div class="mc-bg-icon text-white"><i class="fas fa-receipt"></i></div>
        </div>

        {{-- Warning Stat --}}
        <div class="metric-card style-clean border-warning-light highlight-hover">
            <div class="mc-icon text-warning bg-warning-light"><i class="fas fa-clock"></i></div>
            <div class="mc-content text-dark-force">
                <p class="mc-label">Menunggu Pembayaran</p>
                <h3 class="mc-value text-dark-force">{{ number_format($stats['orders_pending']) }} <span class="mc-small text-muted-force">Trx</span></h3>
            </div>
        </div>

        {{-- Info Stat --}}
        <div class="metric-card style-clean border-info-light highlight-hover">
            <div class="mc-icon text-info bg-info-light"><i class="fas fa-users"></i></div>
            <div class="mc-content text-dark-force">
                <p class="mc-label">Enrollment Baru</p>
                <h3 class="mc-value text-dark-force">{{ number_format($stats['new_enrollments']) }} <span class="mc-small text-muted-force">User</span></h3>
            </div>
        </div>

        {{-- Secondary Daily Stat --}}
        <div class="metric-card style-clean highlight-hover">
            <div class="mc-icon text-secondary bg-light"><i class="fas fa-coins"></i></div>
            <div class="mc-content text-dark-force">
                <p class="mc-label">Revenue Hari Ini</p>
                <h3 class="mc-value text-dark-force">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</h3>
            </div>
        </div>

         {{-- Danger Stat --}}
         <div class="metric-card style-clean border-danger-light highlight-hover">
            <div class="mc-icon text-danger bg-danger-light"><i class="fas fa-undo"></i></div>
            <div class="mc-content text-dark-force">
                <p class="mc-label text-danger">Total Refunded</p>
                <h3 class="mc-value text-dark-force">Rp {{ number_format($stats['total_refunded'], 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    {{-- Main Dashboard Grid --}}
    <div class="dashboard-grid">
        
        {{-- Left Column (Bigger) --}}
        <div class="grid-left">
            {{-- Revenue Chart --}}
            <div class="pd-card shadow-smooth mb-3">
                <div class="pd-card-header pb-2">
                    <h2><i class="fas fa-chart-area text-primary me-2"></i> Tren Revenue ({{ $period }} Hari)</h2>
                </div>
                <div class="pd-card-body pt-2">
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="pd-card shadow-smooth">
                <div class="pd-card-header pb-0">
                    <h2><i class="fas fa-history text-info me-2"></i> Transaksi Terbaru</h2>
                </div>
                <div class="pd-card-body p-0">
                    <div class="table-responsive">
                        <table class="pd-table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>ID Order</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr class="table-row-hover">
                                    <td>
                                        <div class="order-id-badge"><i class="fas fa-hashtag"></i> {{ $order->order_code }}</div>
                                    </td>
                                    <td>
                                        <div class="customer-compact">
                                            <strong>{{ $order->user->name }}</strong>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-primary">{{ $order->formatted_total }}</td>
                                    <td>
                                        <span class="method-chip">{{ strtoupper($order->payment_method ?? '—') }}</span>
                                    </td>
                                    <td>
                                        <span class="status-badge st-{{ $order->status_color }}">
                                            <span class="st-dot"></span> {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.orders.show', $order->order_code) }}" class="btn-icon-soft" title="Lihat Detail">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state-small">Belum ada transaksi terbaru.</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column (Smaller) --}}
        <div class="grid-right">
            {{-- Payment Method Breakdown --}}
            <div class="pd-card shadow-smooth mb-3 bg-gradient-brand text-white-force">
                <div class="pd-card-header border-bottom-light pb-2">
                    <h2 class="text-white-force"><i class="fas fa-layer-group me-2"></i> Metode Pembayaran</h2>
                </div>
                <div class="pd-card-body">
                    <div class="methods-list">
                        @forelse($methodBreakdown as $m)
                        <div class="method-item">
                            <div class="mi-header">
                                <span class="mi-name text-white-force">{{ strtoupper(str_replace('_', ' ', $m->payment_method)) }}</span>
                                <span class="mi-count text-white-opacity">{{ $m->count }}x Trx</span>
                            </div>
                            <div class="mi-progress-track">
                                <div class="mi-progress-bar" style="width: {{ $methodBreakdown->max('count') > 0 ? round($m->count / $methodBreakdown->max('count') * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state-small text-white-opacity">Belum ada data metode pembayaran.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Top Courses --}}
            <div class="pd-card shadow-smooth">
                <div class="pd-card-header pb-2">
                    <h2><i class="fas fa-trophy text-warning me-2"></i> Top Course by Revenue</h2>
                </div>
                <div class="pd-card-body p-0">
                    <ul class="top-list">
                        @forelse($topCourses as $i => $c)
                        <li class="top-list-item">
                            <div class="tl-rank rank-{{ $i + 1 }}">{{ $i + 1 }}</div>
                            <div class="tl-content">
                                <h4 title="{{ $c->name }}">{{ Str::limit($c->name, 35) }}</h4>
                                <div class="tl-meta">{{ $c->sales }} Terjual</div>
                            </div>
                            <div class="tl-revenue">Rp {{ number_format($c->revenue, 0, ',', '.') }}</div>
                        </li>
                        @empty
                        <li class="empty-state-small">Belum ada data penjualan course.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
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
        --c-success-light: #d1fae5;
        --c-warning: #f59e0b;
        --c-warning-light: #fef3c7;
        --c-danger: #ef4444;
        --c-danger-light: #fee2e2;
        --c-info: #3b82f6;
        --c-info-light: #dbeafe;
        
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--c-bg);
        color: var(--c-text-primary);
    }

    .admin-dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Common Utils */
    .shadow-smooth { box-shadow: var(--shadow-sm); }
    .bg-light { background: #f8fafc !important; }
    .bg-gradient-purple { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important; color: white !important;}
    .bg-gradient-green { background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: white !important;}
    .bg-gradient-brand { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important; color: white !important;}
    
    .bg-warning-light { background: var(--c-warning-light) !important; color: #b45309 !important;}
    .bg-info-light { background: var(--c-info-light) !important; color: #1d4ed8 !important;}
    .bg-danger-light { background: var(--c-danger-light) !important; color: #b91c1c !important;}
    
    .border-warning-light { border-color: var(--c-warning-light) !important; }
    .border-info-light { border-color: var(--c-info-light) !important; }
    .border-danger-light { border-color: var(--c-danger-light) !important; }
    .border-bottom-light { border-bottom: 1px solid rgba(255,255,255,0.1) !important; }

    .text-warning { color: var(--c-warning) !important; }
    .text-info { color: var(--c-info) !important; }
    .text-primary { color: var(--c-primary) !important; }
    .text-danger { color: var(--c-danger) !important; }
    .text-dark { color: var(--c-text-primary) !important; }
    .text-muted { color: var(--c-text-muted) !important; }

    /* Forcing colors against bootstrap */
    .text-white-force, .text-white-force * { color: #ffffff !important; }
    .text-white-opacity { color: rgba(255, 255, 255, 0.75) !important; }
    .text-dark-force, .text-dark-force * { color: var(--c-text-primary) !important; }
    .text-muted-force { color: var(--c-text-muted) !important; }

    /* Header Panel */
    .pd-header {
        background: var(--c-surface);
        border-radius: 16px;
        padding: 24px 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .pd-page-title { margin: 0 0 6px 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; }
    .pd-page-subtitle { margin: 0; font-size: 14px; color: var(--c-text-secondary); font-weight: 500; }
    
    .pd-header-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    
    .input-group-modern { display: flex; align-items: stretch; border: 1px solid var(--c-border); border-radius: 8px; overflow: hidden; background: var(--c-bg); transition: 0.2s;}
    .input-group-modern:focus-within { border-color: var(--c-primary); box-shadow: 0 0 0 3px var(--c-primary-light); }
    .igm-prefix { padding: 10px 14px; background: transparent; color: var(--c-text-muted); display: flex; align-items: center; }
    .form-control-modern { border: none; background: transparent; padding: 10px 14px 10px 0; font-size: 14px; font-weight: 600; color: var(--c-text-primary); outline: none; cursor: pointer; font-family: 'Inter', sans-serif;}

    .btn-action-modern {
        display: inline-flex; align-items: center; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; transition: 0.2s; cursor: pointer;
    }
    .btn-outline { background: var(--c-surface); border: 1px solid var(--c-border); color: var(--c-text-primary); }
    .btn-outline:hover { background: var(--c-bg); border-color: var(--c-primary); color: var(--c-primary); transform: translateY(-2px); }
    .btn-primary { background: var(--c-primary); border: 1px solid var(--c-primary); color: white; }
    .btn-primary:hover { background: var(--c-primary-dark); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); color: white;}

    /* Metrics Grid */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .metric-card {
        position: relative;
        border-radius: 16px;
        padding: 24px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        min-height: 140px;
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .style-clean { background: var(--c-surface); border: 1px solid var(--c-border); }
    .highlight-hover:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }

    .mc-icon {
        position: absolute; top: 20px; right: 20px; width: 44px; height: 44px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; font-size: 18px; z-index: 2;
        background: rgba(255,255,255,0.2); backdrop-filter: blur(4px); color: white;
    }
    .mc-content { position: relative; z-index: 2; }
    .mc-label { font-size: 13px; font-weight: 600; margin: 0 0 6px 0; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px; }
    .mc-value { font-size: 26px; font-weight: 800; margin: 0; line-height: 1; letter-spacing: -0.5px; }
    .mc-small { font-size: 13px; font-weight: 500; opacity: 0.8; }
    .mc-bg-icon { position: absolute; left: -20px; bottom: -30px; font-size: 120px; opacity: 0.1; transform: rotate(15deg); z-index: 1; pointer-events: none;}

    /* Main Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .dashboard-grid { grid-template-columns: 1fr; }
    }

    /* Cards */
    .pd-card { background: var(--c-surface); border-radius: 16px; border: 1px solid var(--c-border); overflow: hidden; }
    .pd-card-header { padding: 20px 24px; border-bottom: 1px solid var(--c-border); }
    .pd-card-header h2 { font-size: 16px; font-weight: 700; margin: 0; color: var(--c-text-primary); display: flex; align-items: center; }
    .pd-card-body { padding: 24px; }
    .p-0 { padding: 0 !important; }

    /* Chart */
    .chart-container { position: relative; height: 320px; width: 100%; }

    /* Modern Table */
    .table-responsive { width: 100%; overflow-x: auto; }
    .pd-table-modern { width: 100%; border-collapse: collapse; text-align: left; }
    .pd-table-modern th { background: #f8fafc; color: var(--c-text-secondary); font-size: 12px; font-weight: 700; text-transform: uppercase; padding: 16px 20px; border-bottom: 1px solid var(--c-border); white-space: nowrap; }
    .pd-table-modern td { padding: 16px 20px; border-bottom: 1px solid var(--c-border); vertical-align: middle; transition: 0.2s; }
    .table-row-hover:hover td { background-color: #f8fafc; }
    .pd-table-modern tr:last-child td { border-bottom: none; }

    /* Table Components */
    .order-id-badge { font-family: monospace; font-weight: 700; font-size: 13px; color: var(--c-primary); background: var(--c-primary-light); padding: 4px 8px; border-radius: 6px; display: inline-block; }
    .customer-compact { font-size: 14px; color: var(--c-text-primary); }
    .font-weight-bold { font-weight: 700; }
    .method-chip { font-size: 11px; font-weight: 600; padding: 4px 8px; background: var(--c-bg); border: 1px solid var(--c-border); border-radius: 6px; color: var(--c-text-secondary); display: inline-block; }
    
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .st-dot { width: 6px; height: 6px; border-radius: 50%; }
    .st-success { background: var(--c-success-light); color: #065f46; } .st-success .st-dot { background: var(--c-success); }
    .st-warning { background: var(--c-warning-light); color: #92400e; } .st-warning .st-dot { background: var(--c-warning); }
    .st-danger { background: var(--c-danger-light); color: #991b1b; } .st-danger .st-dot { background: var(--c-danger); }
    .st-secondary { background: #f1f5f9; color: #475569; } .st-secondary .st-dot { background: #94a3b8; }

    .btn-icon-soft { width: 32px; height: 32px; border-radius: 8px; background: var(--c-bg); border: 1px solid var(--c-border); color: var(--c-text-secondary); display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s; }
    .btn-icon-soft:hover { background: var(--c-primary-light); color: var(--c-primary); border-color: var(--c-primary-light); transform: translateX(2px); }

    /* Method Breakdown */
    .methods-list { display: flex; flex-direction: column; gap: 16px; }
    .method-item { display: flex; flex-direction: column; gap: 8px; }
    .mi-header { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; }
    .mi-name { color: #f1f5f9; letter-spacing: 0.5px; }
    .mi-count { color: #94a3b8; }
    .mi-progress-track { width: 100%; height: 6px; background: rgba(255,255,255,0.1); border-radius: 4px; overflow: hidden; }
    .mi-progress-bar { height: 100%; background: linear-gradient(90deg, #38bdf8, #818cf8); border-radius: 4px; transition: width 1s cubic-bezier(0.4, 0, 0.2, 1); }

    /* Top List */
    .top-list { list-style: none; padding: 0; margin: 0; }
    .top-list-item { display: flex; align-items: center; gap: 16px; padding: 16px 20px; border-bottom: 1px solid #f1f5f9; transition: 0.2s;}
    .top-list-item:last-child { border: none; }
    .top-list-item:hover { background: #f8fafc; padding-left: 24px;}
    
    .tl-rank { width: 30px; height: 30px; border-radius: 8px; background: var(--c-bg); color: var(--c-text-primary); font-weight: 800; font-size: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid var(--c-border);}
    .rank-1 { background: #fef08a; color: #854d0e; border-color: #fde047; box-shadow: 0 0 10px rgba(250, 204, 21, 0.3);}
    .rank-2 { background: #e2e8f0; color: #475569; border-color: #cbd5e1; }
    .rank-3 { background: #ffedd5; color: #9a3412; border-color: #fed7aa; }

    .tl-content { flex: 1; overflow: hidden; }
    .tl-content h4 { margin: 0 0 4px 0; font-size: 14px; font-weight: 600; color: var(--c-text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tl-meta { font-size: 12px; color: var(--c-text-muted); font-weight: 500;}
    .tl-revenue { font-weight: 800; font-size: 14px; color: var(--c-primary); flex-shrink: 0; }

    /* Empty States */
    .empty-state-small { padding: 30px; text-align: center; color: var(--c-text-muted); font-size: 13px; font-style: italic; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Gradient for chart area
        const gradientSettings = ctx.createLinearGradient(0, 0, 0, 300);
        gradientSettings.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
        gradientSettings.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Income Real (Rp)',
                    data: {!! json_encode($chartRevenue) !!},
                    borderColor: '#6366f1',
                    backgroundColor: gradientSettings,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: {!! count($chartLabels) <= 1 ? 6 : 0 !!},
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2,
                    hoverBackgroundColor: '#6366f1'
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 14, weight: 'bold', family: 'Inter' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + Number(context.raw).toLocaleString('id-ID');
                            }
                        }
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if(value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'M';
                                if(value >= 1000) return 'Rp ' + (value/1000).toFixed(0) + 'K';
                                return 'Rp ' + value;
                            },
                            font: { size: 12, family: 'Inter' },
                            color: '#94a3b8',
                            padding: 10
                        },
                        grid: { color: '#f1f5f9', drawBorder: false },
                        border: { display: false }
                    },
                    x: { 
                        grid: { display: false, drawBorder: false }, 
                        ticks: { 
                            font: { size: 12, family: 'Inter' },
                            color: '#94a3b8',
                            maxTicksLimit: 10,
                            padding: 10
                        },
                        border: { display: false }
                    },
                },
            },
        });
    });
</script>
@endpush