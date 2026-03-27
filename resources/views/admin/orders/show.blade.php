@extends('layouts.admin')
@section('title', 'Detail Order – ' . $order->order_code)

@section('content')
<div class="admin-orders-container">
    {{-- Topbar --}}
    <div class="ao-topbar page-header shadow-smooth">
        <div class="d-flex align-items-center gap-4">
            <a href="{{ route('admin.orders.index') }}" class="btn-icon-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="ao-detail-title">
                    <span class="text-primary mr-2"><i class="fas fa-hashtag"></i></span>{{ $order->order_code }}
                </h1>
                <p class="ao-detail-meta"><i class="far fa-clock mr-1"></i> Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
        <div class="badge-status-large st-{{ $order->status_color }}">
            <span class="st-dot"></span> {{ $order->status_label }}
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success mt-4">
            <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
            <div class="alert-text">{{ session('success') }}</div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'"><i class="fas fa-times"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-modern-danger mt-4">
            <div class="alert-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div class="alert-text">{{ session('error') }}</div>
            <button class="alert-close" onclick="this.parentElement.style.display='none'"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <div class="ao-detail-grid mt-4">
        {{-- Main Content --}}
        <div class="ao-grid-main">
            {{-- Order Items --}}
            <div class="ao-card shadow-smooth">
                <div class="ao-card-header">
                    <i class="fas fa-shopping-cart text-primary"></i> <h2>Item Pesanan</h2>
                </div>
                <div class="ao-card-body p-0">
                    <div class="items-list">
                        @foreach($order->items as $item)
                        <div class="item-row">
                            <div class="item-icon bg-gradient-purple">
                                <i class="fas {{ $item->type_icon }}"></i>
                            </div>
                            <div class="item-details">
                                <h4>{{ $item->name }}</h4>
                                <span class="item-type-badge">{{ $item->type_label }}</span>
                            </div>
                            <div class="item-price-col">
                                @if($item->discount_amount > 0)
                                    <span class="price-strikethrough">{{ $item->formatted_price }}</span>
                                @endif
                                <span class="price-final">{{ $item->formatted_subtotal }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="order-summary-box">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                        <div class="summary-row text-success">
                            <span>Diskon</span>
                            <span>−{{ $order->formatted_discount }}</span>
                        </div>
                        @endif
                        <div class="summary-total-row">
                            <span>Total Tagihan</span>
                            <span class="total-amount">{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Validation/Approval Action Panel --}}
            @if(in_array($order->status, ['pending', 'verifying']))
            <div class="ao-card border-success bg-success-light shadow-smooth mb-4">
                <div class="ao-card-header text-success border-success-light">
                    <i class="fas fa-check-circle"></i> <h2>Validasi Pembayaran</h2>
                </div>
                <div class="ao-card-body">
                    <p class="text-sm text-success-dark mb-4">Menyetujui akan mengubah status menjadi <strong>Lunas</strong> dan otomatis memberikan akses course ini kepada <strong>{{ $order->user->name }}</strong>.</p>
                    <form action="{{ route('admin.orders.approve', $order->order_code) }}" method="POST" class="approval-form" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pembayaran ini?')">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="form-label text-success-dark font-weight-bold">Catatan Admin (Opsional)</label>
                            <input type="text" name="admin_note" class="form-control input-success" placeholder="Cth: Pembayaran diverifikasi berdasarkan mutasi bank DANA">
                        </div>
                        <button type="submit" class="btn-modern-success w-100 mt-2">
                            <i class="fas fa-check-double mr-2"></i> Setujui & Berikan Akses Kursus
                        </button>
                    </form>
                </div>
            </div>
            @endif

            {{-- Audit Transaksi --}}
            <div class="ao-card shadow-smooth">
                <div class="ao-card-header">
                    <i class="fas fa-history text-info"></i> <h2>Log Transaksi Sistem</h2>
                </div>
                <div class="ao-card-body p-0">
                    <div class="timeline-container">
                        @forelse($order->transactions as $tx)
                        <div class="timeline-item">
                            <div class="timeline-dot bg-{{ str_replace('st-', '', $tx->status_color) }}"></div>
                            <div class="timeline-content">
                                <div class="tl-header">
                                    <span class="tl-status">{{ $tx->status_label }}</span>
                                    <span class="tl-time">{{ $tx->created_at->format('d M Y, H:i:s') }}</span>
                                </div>
                                <div class="tl-body">
                                    <div class="tl-id">ID: <code>{{ $tx->transaction_id ?? 'N/A' }}</code></div>
                                    <div class="tl-type">Metode: <strong>{{ strtoupper($tx->payment_type ?? 'Sistem') }}</strong></div>
                                    @if($tx->fraud_status)
                                        <div class="tl-fraud text-danger"><i class="fas fa-shield-alt"></i> Fraud Check: {{ strtoupper($tx->fraud_status) }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state-small">Belum ada log transaksi dari payment gateway.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            {{-- Refund History --}}
            @if($order->refunds->count() > 0)
            <div class="ao-card shadow-smooth">
                <div class="ao-card-header border-bottom">
                    <i class="fas fa-undo-alt text-warning"></i> <h2>Riwayat Pengembalian Dana (Refund)</h2>
                </div>
                <div class="ao-card-body p-0">
                    @foreach($order->refunds as $r)
                    <div class="refund-item">
                        <div class="ri-left">
                            <div class="ri-amount">{{ $r->formatted_amount }}</div>
                            <div class="ri-reason"><i class="fas fa-comment-dots text-muted"></i> {{ $r->reason }}</div>
                            <div class="ri-meta">Diproses oleh: <strong>{{ $r->admin->name ?? 'Sistem' }}</strong> • {{ $r->processed_at?->format('d M Y H:i') ?? 'Menunggu...' }}</div>
                        </div>
                        <div class="ri-right">
                            <span class="status-badge st-{{ $r->status_color }}"><span class="st-dot"></span>{{ $r->status_label }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar (Right) --}}
        <div class="ao-grid-sidebar">
            <div class="ao-card shadow-smooth sidebar-sticky">
                <div class="ao-card-header">
                    <i class="fas fa-user-circle text-purple"></i> <h2>Informasi Pembeli</h2>
                </div>
                <div class="ao-card-body">
                    <div class="customer-info-box">
                        <div class="ci-avatar">{{ strtoupper(substr($order->user->name, 0, 1)) }}</div>
                        <div>
                            <div class="ci-name">{{ $order->user->name }}</div>
                            <div class="ci-email">{{ $order->user->email }}</div>
                        </div>
                    </div>
                </div>

                <div class="ao-card-header mt-2 border-top-light pt-4">
                    <i class="fas fa-file-invoice-dollar text-primary"></i> <h2>Detail Pembayaran</h2>
                </div>
                <div class="ao-card-body">
                    <ul class="data-list">
                        <li>
                            <span class="dl-label">Metode Pembayaran</span>
                            <span class="dl-value badge-light-modern">{{ strtoupper($order->payment_method ?? 'Belum Dipilih') }}</span>
                        </li>
                        <li>
                            <span class="dl-label">Bank Tujuan</span>
                            <span class="dl-value">{{ strtoupper($order->payment_bank ?? '—') }}</span>
                        </li>
                        <li>
                            <span class="dl-label">Waktu Pembayaran</span>
                            <span class="dl-value">{{ $order->paid_at ? $order->paid_at->format('d M Y H:i:s') : '—' }}</span>
                        </li>
                        <li>
                            <span class="dl-label">Batas Kadaluarsa</span>
                            <span class="dl-value text-danger">{{ $order->expired_at ? $order->expired_at->format('d M Y H:i') : '—' }}</span>
                        </li>
                    </ul>

                    @if($order->payment_receipt)
                    <div class="receipt-box mt-4">
                        <h4 class="receipt-title"><i class="fas fa-image"></i> Bukti Transfer Manual</h4>
                        <a href="{{ Storage::url($order->payment_receipt) }}" target="_blank" class="receipt-img-link">
                            <div class="receipt-img-wrapper">
                                <img src="{{ Storage::url($order->payment_receipt) }}" alt="Bukti Transfer">
                                <div class="receipt-overlay"><i class="fas fa-external-link-alt"></i> Lihat Penuh</div>
                            </div>
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Admin Notes from Controller --}}
                @if($order->notes)
                <div class="ao-card-header mt-2 border-top-light pt-4">
                    <i class="fas fa-sticky-note text-warning"></i> <h2>Catatan Internal</h2>
                </div>
                <div class="ao-card-body pb-2">
                    <div class="internal-notes bg-warning-light border-warning-light p-3 rounded">
                        <p class="mb-0 text-sm text-dark">{{ $order->notes }}</p>
                    </div>
                </div>
                @endif
            </div>

            {{-- Refund Action Panel --}}
            @if($order->is_paid)
            <div class="ao-card border-danger mt-4 shadow-smooth">
                <div class="ao-card-header text-danger border-danger-light">
                    <i class="fas fa-undo"></i> <h2>Proses Refund Dana</h2>
                </div>
                <div class="ao-card-body bg-danger-lightest">
                    <form action="{{ route('admin.orders.refund', $order->order_code) }}" method="POST" id="refundForm">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="form-label text-danger font-weight-bold text-sm">Tipe Refund</label>
                            <div class="custom-radio-group">
                                <label class="custom-radio">
                                    <input type="radio" name="is_full_refund" value="1" checked onchange="updateRefundAmount(1)">
                                    <span class="radio-mark"></span> Refund Penuh (Otomatis Cabut Akses)
                                </label>
                                <label class="custom-radio">
                                    <input type="radio" name="is_full_refund" value="0" onchange="updateRefundAmount(0)">
                                    <span class="radio-mark"></span> Refund Sebagian
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label text-danger font-weight-bold text-sm">Banyaknya Dana Dikembalikan (Rp)</label>
                            <div class="input-group-modern">
                                <span class="igm-prefix">Rp</span>
                                <input type="number" name="amount" id="refundAmount" class="form-control" value="{{ $order->final_amount }}" min="1" max="{{ $order->final_amount }}" step="1" required readonly>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label text-danger font-weight-bold text-sm">Alasan Pengembalian Dana</label>
                            <textarea name="reason" rows="2" class="form-control border-danger-light bg-white" placeholder="Sebutkan alasan (wajib)" required></textarea>
                        </div>
                        
                        <button type="button" class="btn-modern-danger w-100" onclick="confirmRefund()">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Eksekusi Refund
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Refund Modal Confirmation --}}
<div class="modal-modern" id="refundModal" style="display:none;">
    <div class="modal-modern-dialog">
        <div class="modal-modern-content">
            <div class="modal-icon bg-danger-light text-danger"><i class="fas fa-exclamation"></i></div>
            <h3 class="modal-title">Konfirmasi Tindakan Kritis</h3>
            <p class="modal-desc">Memproses refund akan langsung mengirimkan instruksi ke payment gateway (Midtrans). Tindakan ini <strong>tidak dapat dibatalkan</strong>. Lanjutkan eksekusi?</p>
            <div class="modal-actions">
                <button type="button" class="btn-modern-secondary" onclick="document.getElementById('refundModal').style.display='none'">Batal</button>
                <button type="button" class="btn-modern-danger" onclick="document.getElementById('refundForm').submit()">Ya, Lakukan Refund</button>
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
        --c-primary-light: #e0e7ff;
        --c-success: #10b981;
        --c-success-light: #d1fae5;
        --c-warning: #f59e0b;
        --c-warning-light: #fef3c7;
        --c-danger: #ef4444;
        --c-danger-light: #fee2e2;
        --c-info: #3b82f6;
        
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        --shadow-glow: 0 0 15px rgba(99, 102, 241, 0.15);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--c-bg);
        color: var(--c-text-primary);
    }

    .admin-orders-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Topbar */
    .page-header {
        background: var(--c-surface);
        border-radius: 16px;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .btn-icon-back {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--c-bg);
        color: var(--c-text-secondary);
        border: 1px solid var(--c-border);
        text-decoration: none;
        transition: 0.2s;
        font-size: 16px;
    }

    .btn-icon-back:hover {
        background: var(--c-primary-light);
        color: var(--c-primary);
        border-color: var(--c-primary-light);
    }

    .ao-detail-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 4px 0;
        font-family: 'SFMono-Regular', Consolas, monospace;
        letter-spacing: -0.5px;
    }

    .ao-detail-meta {
        margin: 0;
        font-size: 13px;
        color: var(--c-text-secondary);
        font-weight: 500;
    }

    /* Badges */
    .badge-status-large {
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .st-dot { width: 8px; height: 8px; border-radius: 50%; }
    .status-badge .st-dot { width: 6px; height: 6px; }

    .st-success { background: var(--c-success-light); color: #065f46; } .st-success .st-dot { background: var(--c-success); }
    .st-warning { background: var(--c-warning-light); color: #92400e; } .st-warning .st-dot { background: var(--c-warning); }
    .st-danger { background: var(--c-danger-light); color: #991b1b; } .st-danger .st-dot { background: var(--c-danger); }
    .st-info { background: #dbeafe; color: #1e40af; } .st-info .st-dot { background: var(--c-info); }
    .st-secondary { background: #f1f5f9; color: #475569; } .st-secondary .st-dot { background: #94a3b8; }

    /* Alerts */
    .alert { padding: 16px 20px; border-radius: 12px; display: flex; align-items: center; margin-bottom: 24px; box-shadow: var(--shadow-sm); }
    .alert-modern-success { background: var(--c-success-light); border-left: 4px solid var(--c-success); }
    .alert-modern-danger { background: var(--c-danger-light); border-left: 4px solid var(--c-danger); }
    .alert-icon { font-size: 20px; margin-right: 12px; }
    .alert-modern-success .alert-icon { color: var(--c-success); }
    .alert-modern-danger .alert-icon { color: var(--c-danger); }
    .alert-text { font-size: 14px; font-weight: 500; flex: 1; }
    .alert-modern-success .alert-text { color: #065f46; }
    .alert-modern-danger .alert-text { color: #991b1b; }
    .alert-close { background: none; border: none; cursor: pointer; opacity: 0.6; transition: 0.2s; }
    .alert-close:hover { opacity: 1; }

    /* Grid Layout */
    .ao-detail-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .ao-detail-grid { grid-template-columns: 1fr; }
    }

    /* Cards */
    .ao-card {
        background: var(--c-surface);
        border-radius: 16px;
        border: 1px solid var(--c-border);
        margin-bottom: 24px;
        overflow: hidden;
    }
    .shadow-smooth { box-shadow: var(--shadow-sm); }

    .ao-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--c-border);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ao-card-header h2 { font-size: 16px; font-weight: 700; margin: 0; color: var(--c-text-primary); }
    .ao-card-header i { font-size: 18px; }

    .ao-card-body { padding: 24px; }
    .p-0 { padding: 0 !important; }

    /* Item List */
    .items-list { display: flex; flex-direction: column; }
    .item-row {
        display: flex; gap: 16px; align-items: center; padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9; transition: 0.2s;
    }
    .item-row:hover { background: #f8fafc; }
    .item-icon {
        width: 48px; height: 48px; border-radius: 12px; display: flex;
        align-items: center; justify-content: center; font-size: 20px; color: white;
    }
    .bg-gradient-purple { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
    .item-details { flex: 1; }
    .item-details h4 { margin: 0 0 6px 0; font-size: 15px; font-weight: 600; color: var(--c-text-primary); }
    .item-type-badge { font-size: 11px; background: var(--c-bg); border: 1px solid var(--c-border); padding: 3px 8px; border-radius: 6px; color: var(--c-text-secondary); font-weight: 600; }
    .item-price-col { text-align: right; }
    .price-final { display: block; font-size: 16px; font-weight: 700; color: var(--c-text-primary); }
    .price-strikethrough { display: block; font-size: 12px; text-decoration: line-through; color: var(--c-text-muted); margin-bottom: 2px; }

    /* Summary Box */
    .order-summary-box { background: #f8fafc; padding: 20px 24px; }
    .summary-row { display: flex; justify-content: space-between; font-size: 14px; color: var(--c-text-secondary); margin-bottom: 12px; font-weight: 500; }
    .summary-total-row { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 16px; border-top: 1px dashed #cbd5e1; }
    .summary-total-row span:first-child { font-size: 16px; font-weight: 700; color: var(--c-text-primary); }
    .total-amount { font-size: 24px; font-weight: 800; color: var(--c-primary); letter-spacing: -0.5px; }
    .text-success { color: var(--c-success) !important; }

    /* Timeline */
    .timeline-container { padding: 24px; display: flex; flex-direction: column; gap: 20px; }
    .timeline-item { display: flex; gap: 16px; position: relative; }
    .timeline-item:not(:last-child)::before {
        content: ''; position: absolute; left: 7px; top: 24px; bottom: -20px; width: 2px; background: #e2e8f0;
    }
    .timeline-dot { width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 0 2px var(--c-border); z-index: 2; margin-top: 4px; }
    .bg-success { background: var(--c-success); box-shadow: 0 0 0 2px var(--c-success-light) !important; }
    .bg-warning { background: var(--c-warning); box-shadow: 0 0 0 2px var(--c-warning-light) !important; }
    .bg-danger { background: var(--c-danger); box-shadow: 0 0 0 2px var(--c-danger-light) !important; }
    .bg-info { background: var(--c-info); box-shadow: 0 0 0 2px #dbeafe !important; }
    .bg-secondary { background: #94a3b8; }
    
    .timeline-content { flex: 1; background: var(--c-bg); border: 1px solid var(--c-border); padding: 16px; border-radius: 12px; }
    .tl-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
    .tl-status { font-weight: 700; font-size: 13px; color: var(--c-text-primary); text-transform: uppercase; }
    .tl-time { font-size: 12px; color: var(--c-text-muted); }
    .tl-body { font-size: 13px; color: var(--c-text-secondary); line-height: 1.5; }
    .tl-id code { font-family: monospace; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; color: var(--c-primary-dark); }
    .tl-fraud { margin-top: 8px; font-weight: 600; font-size: 12px; background: var(--c-danger-light); padding: 6px 10px; border-radius: 6px; display: inline-block; }

    /* Refund List */
    .refund-item { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #f1f5f9; }
    .ri-amount { font-size: 18px; font-weight: 800; color: var(--c-text-primary); margin-bottom: 4px; }
    .ri-reason { font-size: 13px; color: var(--c-text-secondary); margin-bottom: 8px; font-weight: 500; }
    .ri-meta { font-size: 11px; color: var(--c-text-muted); }

    /* Sidebar info */
    .customer-info-box { display: flex; align-items: center; gap: 16px; }
    .ci-avatar { width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, #f1f5f9, #cbd5e1); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: #334155; }
    .ci-name { font-size: 16px; font-weight: 700; color: var(--c-text-primary); margin-bottom: 4px; }
    .ci-email { font-size: 13px; color: var(--c-text-secondary); }

    .data-list { list-style: none; padding: 0; margin: 0; }
    .data-list li { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed var(--c-border); align-items: center; }
    .data-list li:last-child { border: none; padding-bottom: 0; }
    .dl-label { font-size: 13px; color: var(--c-text-secondary); font-weight: 500; }
    .dl-value { font-size: 14px; font-weight: 700; color: var(--c-text-primary); text-align: right; }
    .badge-light-modern { font-size: 11px; background: var(--c-bg); border: 1px solid var(--c-border); padding: 4px 8px; border-radius: 6px; }

    /* Receipt */
    .receipt-box { background: var(--c-bg); border-radius: 12px; padding: 16px; border: 1px solid var(--c-border); }
    .receipt-title { font-size: 13px; font-weight: 600; margin: 0 0 12px 0; color: var(--c-text-primary); }
    .receipt-img-wrapper { position: relative; border-radius: 8px; overflow: hidden; height: 160px; border: 1px solid var(--c-border); }
    .receipt-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: 0.3s; }
    .receipt-overlay { position: absolute; inset: 0; background: rgba(15, 23, 42, 0.6); color: white; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; opacity: 0; transition: 0.3s; gap: 8px; }
    .receipt-img-wrapper:hover { cursor: pointer; }
    .receipt-img-wrapper:hover img { transform: scale(1.05); }
    .receipt-img-wrapper:hover .receipt-overlay { opacity: 1; backdrop-filter: blur(2px); }

    /* Forms */
    .form-label { display: block; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 12px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--c-border); outline: none; transition: 0.2s; font-family: 'Inter', sans-serif;}
    .form-control:focus { border-color: var(--c-primary); box-shadow: 0 0 0 3px var(--c-primary-light); }
    
    .input-success:focus { border-color: var(--c-success) !important; box-shadow: 0 0 0 3px var(--c-success-light) !important; }
    .input-group-modern { display: flex; align-items: center; }
    .igm-prefix { padding: 12px 16px; background: #f8fafc; border: 1px solid var(--c-border); border-right: none; border-radius: 8px 0 0 8px; font-weight: 600; color: var(--c-text-secondary); }
    .input-group-modern .form-control { border-radius: 0 8px 8px 0; }

    .custom-radio-group { display: flex; flex-direction: column; gap: 12px; }
    .custom-radio { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; color: var(--c-text-primary); font-weight: 500;}
    .custom-radio input { display: none; }
    .radio-mark { width: 20px; height: 20px; border-radius: 50%; border: 2px solid var(--c-border); background: white; transition: 0.2s; position: relative; }
    .custom-radio input:checked + .radio-mark { border-color: var(--c-danger); background: var(--c-danger-light); }
    .custom-radio input:checked + .radio-mark::after { content:''; position: absolute; width:10px; height:10px; background:var(--c-danger); border-radius:50%; top:50%; left:50%; transform:translate(-50%, -50%); }

    /* Buttons */
    .btn-modern-success { background: var(--c-success); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center;}
    .btn-modern-success:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    
    .btn-modern-danger { background: var(--c-danger); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center;}
    .btn-modern-danger:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }

    .btn-modern-secondary { background: var(--c-bg); color: var(--c-text-primary); border: 1px solid var(--c-border); padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.2s;}
    .btn-modern-secondary:hover { background: #e2e8f0; }

    /* Helpers */
    .mb-3 { margin-bottom: 16px; }
    .mb-4 { margin-bottom: 24px; }
    .mt-2 { margin-top: 8px; }
    .mt-4 { margin-top: 24px; }
    .w-100 { width: 100%; }
    .border-success { border-color: var(--c-success) !important; }
    .border-success-light { border-color: var(--c-success-light) !important; }
    .bg-success-light { background: #f0fdf4 !important; }
    .text-success-dark { color: #065f46 !important; }
    .border-danger { border-color: var(--c-danger) !important; }
    .border-danger-light { border-color: var(--c-danger-light) !important; }
    .bg-danger-lightest { background: #fff5f5 !important; }
    .empty-state-small { padding: 30px; text-align: center; color: var(--c-text-muted); font-size: 13px; font-style: italic; }
    .border-top-light { border-top: 1px solid var(--c-border); }
    
    /* Modal */
    .modal-modern { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; display: flex; align-items: center; justify-content: center; }
    .modal-modern-dialog { animation: modalPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
    @keyframes modalPop { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .modal-modern-content { background: var(--c-surface); border-radius: 20px; padding: 32px; max-width: 420px; width: 90vw; text-align: center; box-shadow: var(--shadow-lg); }
    .modal-icon { width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 20px auto; }
    .modal-title { font-size: 20px; font-weight: 800; color: var(--c-text-primary); margin: 0 0 12px 0; }
    .modal-desc { font-size: 14px; color: var(--c-text-secondary); margin: 0 0 24px 0; line-height: 1.5; }
    .modal-actions { display: flex; gap: 12px; justify-content: center; }
</style>
@endpush

@push('scripts')
<script>
    function updateRefundAmount(isFull) {
        const input = document.getElementById('refundAmount');
        if (isFull) {
            input.value = {{ $order->final_amount }};
            input.readOnly = true;
        } else {
            input.readOnly = false;
        }
    }
    
    function confirmRefund() {
        document.getElementById('refundModal').style.display = 'flex';
    }
    
    document.getElementById('refundModal')?.addEventListener('click', e => {
        if (e.target === e.currentTarget) e.currentTarget.style.display = 'none';
    });
</script>
@endpush