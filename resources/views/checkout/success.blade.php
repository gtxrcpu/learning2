@extends('layouts.main')
@section('title', 'Pembayaran Berhasil')

@section('content')
    <div class="cs-page">
        <div class="cs-box">
            <div class="cs-icon-wrap cs-success">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="cs-title">Pembayaran Berhasil! 🎉</h1>
            <p class="cs-sub">Order <strong>{{ $order->order_code }}</strong> terkonfirmasi.<br>
                Kamu sudah dapat mengakses course yang dibeli.</p>

            <div class="cs-items">
                @foreach($order->items as $item)
                    <div class="cs-item">
                        <div class="cs-item-icon"><i class="fas {{ $item->type_icon }}"></i></div>
                        <div class="cs-item-info">
                            <div class="cs-item-name">{{ $item->name }}</div>
                            <div class="cs-item-type">{{ $item->type_label }}</div>
                        </div>
                        <span class="cs-item-price">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
            </div>

            <div class="cs-meta">
                <div class="cs-meta-row"><span>Total Dibayar</span><strong>{{ $order->formatted_total }}</strong></div>
                <div class="cs-meta-row"><span>Waktu
                        Bayar</span><strong>{{ $order->paid_at?->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }}</strong>
                </div>
                <div class="cs-meta-row"><span>Metode</span><strong>{{ $order->payment_method ?? '—' }}</strong></div>
            </div>

            <div class="cs-actions">
                <a href="{{ route('my-learning') }}" class="cs-btn-primary">
                    <i class="fas fa-play-circle"></i> Mulai Belajar
                </a>
                <a href="{{ route('orders.show', $order->order_code) }}" class="cs-btn-secondary">
                    <i class="fas fa-receipt"></i> Lihat Invoice
                </a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .cs-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            padding: 40px 20px;
        }

        .cs-box {
            background: white;
            border-radius: 20px;
            padding: 48px 40px;
            max-width: 560px;
            width: 100%;
            text-align: center;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
        }

        .cs-icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
            animation: pop 0.4s ease;
        }

        .cs-success {
            background: #dcfce7;
            color: #16a34a;
        }

        @keyframes pop {
            0% {
                transform: scale(0);
            }

            80% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .cs-title {
            font-size: 24px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .cs-sub {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .cs-items {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            text-align: left;
        }

        .cs-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            border-bottom: 1px solid #f3f4f6;
        }

        .cs-item:last-child {
            border-bottom: none;
        }

        .cs-item-icon {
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

        .cs-item-info {
            flex: 1;
            min-width: 0;
        }

        .cs-item-name {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }

        .cs-item-type {
            font-size: 11px;
            color: #9ca3af;
        }

        .cs-item-price {
            font-size: 13px;
            font-weight: 700;
            color: #5b21b6;
            flex-shrink: 0;
        }

        .cs-meta {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: left;
        }

        .cs-meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #374151;
            padding: 4px 0;
        }

        .cs-meta-row:not(:last-child) {
            border-bottom: 1px solid #dcfce7;
        }

        .cs-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .cs-btn-primary {
            padding: 12px 24px;
            background: #5b21b6;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .cs-btn-primary:hover {
            background: #4c1d95;
            color: white;
        }

        .cs-btn-secondary {
            padding: 12px 24px;
            background: white;
            border: 1.5px solid #d1d5db;
            color: #374151;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cs-btn-secondary:hover {
            background: #f9fafb;
        }
    </style>
@endpush