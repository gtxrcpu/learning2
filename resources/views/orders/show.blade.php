@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
    <div class="od-page">
        <div class="od-container">
            <div class="od-topbar">
                <a href="{{ route('orders.index') }}" class="od-back"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <div class="od-code">{{ $order->order_code }}</div>
                    <div class="od-date">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <span class="od-status od-status-{{ $order->status_color }}">{{ $order->status_label }}</span>
            </div>

            @if(session('success'))
                <div class="od-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            <div class="od-grid">
                <div class="od-main">
                    {{-- Items --}}
                    <div class="od-card">
                        <h3 class="od-card-title"><i class="fas fa-box"></i> Item Pesanan</h3>
                        @foreach($order->items as $item)
                            <div class="od-item">
                                <div class="od-item-icon"><i class="fas {{ $item->type_icon }}"></i></div>
                                <div class="od-item-info">
                                    <div class="od-item-name">{{ $item->name }}</div>
                                    <div class="od-item-type">{{ $item->type_label }}</div>
                                </div>
                                <div class="od-item-price">
                                    @if($item->discount_amount > 0)
                                        <s class="od-orig">{{ $item->formatted_price }}</s>
                                    @endif
                                    <strong>{{ $item->formatted_subtotal }}</strong>
                                </div>
                            </div>
                        @endforeach
                        <div class="od-totals">
                            <div class="od-total-row"><span>Subtotal</span><span>Rp
                                    {{ number_format($order->total_amount, 0, ',', '.') }}</span></div>
                            @if($order->discount_amount > 0)
                                <div class="od-total-row od-discount">
                                    <span>Diskon</span><span>−{{ $order->formatted_discount }}</span></div>
                            @endif
                            <div class="od-total-final"><span>Total
                                    Bayar</span><strong>{{ $order->formatted_total }}</strong></div>
                        </div>
                    </div>

                    {{-- Transaction History --}}
                    @if($order->transactions->count())
                        <div class="od-card">
                            <h3 class="od-card-title"><i class="fas fa-history"></i> Riwayat Transaksi</h3>
                            <div class="od-timeline">
                                @foreach($order->transactions as $tx)
                                    <div class="od-tl-item">
                                        <div class="od-tl-dot od-dot-{{ $tx->status_color }}"></div>
                                        <div class="od-tl-content">
                                            <div class="od-tl-label">{{ $tx->status_label }}</div>
                                            <div class="od-tl-meta">
                                                {{ $tx->payment_type ?? '—' }} •
                                                {{ $tx->created_at->format('d M Y, H:i:s') }}
                                                @if($tx->transaction_id) • ID: {{ $tx->transaction_id }}@endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Refunds --}}
                    @if($order->refunds->count())
                        <div class="od-card">
                            <h3 class="od-card-title"><i class="fas fa-undo"></i> Refund</h3>
                            @foreach($order->refunds as $refund)
                                <div class="od-refund-row">
                                    <div>
                                        <div class="od-refund-amount">{{ $refund->formatted_amount }}</div>
                                        <div class="od-refund-reason">{{ $refund->reason }}</div>
                                        <div class="od-refund-date">{{ $refund->created_at->format('d M Y, H:i') }}</div>
                                    </div>
                                    <span class="od-status od-status-{{ $refund->status_color }}">{{ $refund->status_label }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="od-sidebar">
                    <div class="od-card">
                        <h3 class="od-card-title"><i class="fas fa-info-circle"></i> Info Pembayaran</h3>
                        <div class="od-info-rows">
                            <div class="od-info-row"><span>Metode</span><strong>{{ $order->payment_method ?? '—' }}</strong>
                            </div>
                            <div class="od-info-row">
                                <span>Channel</span><strong>{{ $order->payment_channel ?? '—' }}</strong></div>
                            <div class="od-info-row">
                                <span>Dibayar</span><strong>{{ $order->paid_at?->format('d M Y, H:i') ?? '—' }}</strong>
                            </div>
                            <div class="od-info-row">
                                <span>Kadaluarsa</span><strong>{{ $order->expired_at?->format('d M Y, H:i') ?? '—' }}</strong>
                            </div>
                        </div>
                    </div>

                    @if($order->is_paid)
                        <div class="od-card od-enrolled-card">
                            <h3 class="od-card-title"><i class="fas fa-check-circle" style="color:#16a34a;"></i> Akses Diberikan
                            </h3>
                            <p style="font-size:13px;color:#166534;margin:0;">Course sudah dapat diakses di halaman belajarku.
                            </p>
                            <a href="{{ route('my-learning') }}" class="od-btn-primary" style="margin-top:12px;">
                                <i class="fas fa-play"></i> Mulai Belajar
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .od-page {
            padding: 40px 24px;
            background: #f8fafc;
            min-height: 80vh;
        }

        .od-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .od-topbar {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .od-back {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #374151;
            flex-shrink: 0;
        }

        .od-code {
            font-size: 17px;
            font-weight: 800;
            color: #111827;
        }

        .od-date {
            font-size: 12px;
            color: #9ca3af;
        }

        .od-status {
            margin-left: auto;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .od-status-success {
            background: #dcfce7;
            color: #166534;
        }

        .od-status-warning {
            background: #fef9c3;
            color: #854d0e;
        }

        .od-status-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        .od-status-secondary {
            background: #f3f4f6;
            color: #6b7280;
        }

        .od-status-info {
            background: #e0f2fe;
            color: #0369a1;
        }

        .od-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 16px;
            color: #166534;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .od-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            align-items: start;
        }

        @media(max-width:900px) {
            .od-grid {
                grid-template-columns: 1fr;
            }
        }

        .od-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
        }

        .od-card-title {
            font-size: 14px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .od-card-title i {
            color: #5b21b6;
        }

        .od-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .od-item:last-child {
            border: none;
        }

        .od-item-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #ede9fe;
            color: #5b21b6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .od-item-info {
            flex: 1;
            min-width: 0;
        }

        .od-item-name {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }

        .od-item-type {
            font-size: 11px;
            color: #9ca3af;
        }

        .od-item-price {
            text-align: right;
            flex-shrink: 0;
        }

        .od-orig {
            font-size: 11px;
            color: #9ca3af;
            display: block;
        }

        .od-totals {
            border-top: 1px solid #e5e7eb;
            margin-top: 12px;
            padding-top: 12px;
        }

        .od-total-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #6b7280;
            padding: 3px 0;
        }

        .od-discount {
            color: #16a34a;
        }

        .od-discount span:last-child {
            text-decoration: none;
        }

        .od-total-final {
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
            margin-top: 6px;
        }

        .od-total-final strong {
            color: #5b21b6;
            font-size: 17px;
        }

        .od-timeline {
            position: relative;
        }

        .od-tl-item {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            position: relative;
        }

        .od-tl-item:not(:last-child)::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 28px;
            bottom: -12px;
            width: 2px;
            background: #e5e7eb;
        }

        .od-tl-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 3px;
        }

        .od-dot-success {
            background: #16a34a;
        }

        .od-dot-warning {
            background: #ca8a04;
        }

        .od-dot-danger {
            background: #dc2626;
        }

        .od-dot-secondary {
            background: #9ca3af;
        }

        .od-dot-info {
            background: #0284c7;
        }

        .od-tl-label {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }

        .od-tl-meta {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 2px;
        }

        .od-refund-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .od-refund-row:last-child {
            border: none;
        }

        .od-refund-amount {
            font-size: 14px;
            font-weight: 700;
            color: #0369a1;
        }

        .od-refund-reason {
            font-size: 12px;
            color: #6b7280;
        }

        .od-refund-date {
            font-size: 11px;
            color: #9ca3af;
        }

        .od-info-rows {}

        .od-info-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #374151;
            padding: 6px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .od-info-row:last-child {
            border: none;
        }

        .od-enrolled-card {
            border-color: #bbf7d0;
            background: #f0fdf4;
        }

        .od-enrolled-card .od-card-title {
            color: #166534;
        }

        .od-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #5b21b6;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
        }
    </style>
@endpush