@extends('layouts.app')
@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="or-page">
        <div class="or-container">
            <div class="or-header">
                <h1 class="or-title">Riwayat Pesanan</h1>
                <div class="or-filter">
                    <form method="GET" class="or-filter-form">
                        <select name="status" class="or-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            @foreach(['pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal', 'expired' => 'Kadaluarsa', 'refunded' => 'Direfund'] as $v => $l)
                                <option value="{{ $v }}" {{ request('status') == $v ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="or-alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            @forelse($orders as $order)
                <a href="{{ route('orders.show', $order->order_code) }}" class="or-card">
                    <div class="or-card-left">
                        <div class="or-order-code">{{ $order->order_code }}</div>
                        <div class="or-order-date">{{ $order->created_at->format('d M Y, H:i') }}</div>
                        <div class="or-items-preview">
                            {{ $order->items->pluck('name')->implode(', ') }}
                        </div>
                    </div>
                    <div class="or-card-right">
                        <div class="or-amount">{{ $order->formatted_total }}</div>
                        <span class="or-status or-status-{{ $order->status_color }}">{{ $order->status_label }}</span>
                        <i class="fas fa-chevron-right or-arrow"></i>
                    </div>
                </a>
            @empty
                <div class="or-empty">
                    <i class="fas fa-receipt"></i>
                    <p>Belum ada pesanan.</p>
                    <a href="{{ route('catalog') }}" class="or-btn-primary">Jelajahi Course</a>
                </div>
            @endforelse

            <div class="or-pagination">{{ $orders->links() }}</div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .or-page {
            padding: 40px 24px;
            background: #f8fafc;
            min-height: 80vh;
        }

        .or-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .or-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .or-title {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin: 0;
        }

        .or-filter-form {
            display: flex;
            gap: 8px;
        }

        .or-select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            background: white;
            color: #374151;
            cursor: pointer;
        }

        .or-alert-success {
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

        .or-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 12px;
            text-decoration: none;
            color: inherit;
            transition: all 0.15s;
        }

        .or-card:hover {
            border-color: #5b21b6;
            box-shadow: 0 4px 16px rgba(91, 33, 182, 0.07);
            transform: translateY(-1px);
        }

        .or-card-left {
            flex: 1;
            min-width: 0;
        }

        .or-order-code {
            font-size: 14px;
            font-weight: 700;
            color: #111827;
        }

        .or-order-date {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 2px;
        }

        .or-items-preview {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 400px;
        }

        .or-card-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .or-amount {
            font-size: 16px;
            font-weight: 800;
            color: #5b21b6;
        }

        .or-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .or-status-success {
            background: #dcfce7;
            color: #166534;
        }

        .or-status-warning {
            background: #fef9c3;
            color: #854d0e;
        }

        .or-status-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        .or-status-secondary {
            background: #f3f4f6;
            color: #6b7280;
        }

        .or-status-info {
            background: #e0f2fe;
            color: #0369a1;
        }

        .or-arrow {
            color: #d1d5db;
        }

        .or-empty {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .or-empty i {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }

        .or-empty p {
            font-size: 15px;
            margin-bottom: 20px;
        }

        .or-btn-primary {
            padding: 10px 24px;
            background: #5b21b6;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        .or-pagination {
            margin-top: 20px;
        }
    </style>
@endpush