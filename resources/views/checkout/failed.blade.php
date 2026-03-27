@extends('layouts.main')
@section('title', 'Pembayaran Gagal')

@section('content')
    <div class="cf-page">
        <div class="cf-box">
            <div class="cf-icon-wrap cf-failed">
                <i class="fas fa-times"></i>
            </div>
            <h1 class="cf-title">Pembayaran Gagal</h1>
            <p class="cf-sub">Order <strong>{{ $order->order_code }}</strong> tidak berhasil diproses.<br>
                Coba lagi atau gunakan metode pembayaran lain.</p>

            <div class="cf-actions">
                <a href="{{ route('checkout.index') }}" class="cf-btn-retry">
                    <i class="fas fa-redo"></i> Coba Lagi
                </a>
                <a href="{{ route('orders.show', $order->order_code) }}" class="cf-btn-secondary">Lihat Detail</a>
                <a href="{{ route('home') }}" class="cf-btn-ghost">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .cf-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            padding: 40px 20px;
        }

        .cf-box {
            background: white;
            border-radius: 20px;
            padding: 48px 40px;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
        }

        .cf-icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
            animation: shake 0.4s;
        }

        .cf-failed {
            background: #fef2f2;
            color: #dc2626;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-8px);
            }

            75% {
                transform: translateX(8px);
            }
        }

        .cf-title {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .cf-sub {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .cf-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }

        .cf-btn-retry {
            padding: 12px 28px;
            background: #dc2626;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cf-btn-retry:hover {
            background: #b91c1c;
            color: white;
        }

        .cf-btn-secondary {
            font-size: 13px;
            color: #5b21b6;
            text-decoration: none;
            font-weight: 600;
        }

        .cf-btn-ghost {
            font-size: 13px;
            color: #9ca3af;
            text-decoration: none;
        }
    </style>
@endpush