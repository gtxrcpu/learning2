@extends('layouts.main')
@section('title', 'Checkout Pembayaran - Nexed Academy')

@push('styles')
    <style>
        body {
            background-color: #f8fafc;
        }

        .cart-hero {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }

        .hero-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .shape-blob {
            position: absolute;
            z-index: 1;
            opacity: 0.5;
            animation: organicFloat 15s infinite cubic-bezier(0.4, 0, 0.2, 1);
        }

        .shape-blob.primary {
            top: -50px;
            right: 8%;
            width: 250px;
            height: 250px;
            background: #e0e7ff;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        }

        .shape-blob.secondary {
            bottom: -50px;
            left: 8%;
            width: 300px;
            height: 300px;
            background: #f1f5f9;
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation-delay: -5s;
            animation-duration: 20s;
            animation-direction: reverse;
        }

        @keyframes organicFloat {
            0%, 100% {
                transform: translate(0, 0) scale(1) rotate(0deg);
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            }
            33% {
                transform: translate(3%, 3%) scale(1.05) rotate(5deg);
                border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%;
            }
            66% {
                transform: translate(-3%, 5%) scale(0.95) rotate(-5deg);
                border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%;
            }
        }

        .breadcrumb-custom {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 12px;
            position: relative;
            z-index: 2;
        }

        .breadcrumb-custom a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb-custom a:hover {
            color: #3b82f6;
        }

        /* Reusing cart items UI */
        .cart-item {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            gap: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .cart-item.dimmed {
            opacity: 0.6;
            background: #f8fafc;
        }

        .cart-item-img-wrapper {
            position: relative;
            width: 120px;
            height: 80px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }

        .cart-item-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background: #e2e8f0;
        }

        .cart-item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .cart-item-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .cart-item-meta {
            font-size: 13px;
            color: #64748b;
        }

        .cart-item-price-wrapper {
            text-align: right;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 120px;
        }

        .cart-item-price {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .cart-item-original {
            font-size: 13px;
            color: #94a3b8;
            text-decoration: line-through;
        }

        /* Payment Methods */
        .summary-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
            margin-bottom: 24px;
        }

        .summary-card.sticky {
            position: sticky;
            top: 100px;
        }

        .payment-method-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 48px 20px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            height: 100%;
        }

        .payment-method-card:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            transform: translateY(-2px);
        }

        .payment-method-card.active {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }

        .payment-method-card.active::after {
            content: '\f058';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 20px;
            right: 20px;
            color: #2563eb;
            font-size: 20px;
        }

        .pm-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .pm-info h4 {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px 0;
        }

        .pm-info p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
            line-height: 1.4;
        }

        /* Summary Sidebar */
        .summary-list {
            margin-bottom: 20px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #475569;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 2px dashed #e2e8f0;
            margin-bottom: 24px;
        }

        .checkout-btn {
            background: #2563eb;
            color: white;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            transition: all 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }

        .checkout-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px -3px rgba(37, 99, 235, 0.3);
        }

        .checkout-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .co-pay-status {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
        }

        .co-pay-status.loading {
            background: #eff6ff;
            color: #2563eb;
        }

        .co-pay-status.error {
            background: #fef2f2;
            color: #dc2626;
        }

        .benefits-list {
            list-style: none;
            padding: 0;
            margin: 20px 0 0 0;
        }

        .benefits-list li {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .benefits-list i {
            color: #10b981;
        }

        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                gap: 16px;
            }
            .cart-item-img-wrapper {
                width: 100%;
                height: 140px;
            }
            .cart-item-price-wrapper {
                text-align: left;
                align-items: flex-end;
                flex-direction: row-reverse;
                justify-content: space-between;
                border-top: 1px dashed #e2e8f0;
                padding-top: 16px;
            }
        }

        /* ══════════════════════════════════════════
           QRIS PAYMENT MODAL
        ══════════════════════════════════════════ */
        #qris-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            animation: overlayFadeIn 0.25s ease;
        }

        #qris-modal-overlay.show {
            display: flex;
        }

        @keyframes overlayFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .qris-modal {
            background: #fff;
            border-radius: 32px;
            width: 100%;
            max-width: 480px;
            margin: 16px;
            box-shadow: 0 32px 80px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalSlideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
        }

        @keyframes modalSlideUp {
            from { transform: translateY(40px) scale(0.96); opacity: 0; }
            to   { transform: translateY(0) scale(1); opacity: 1; }
        }

        .qris-modal-header {
            background: linear-gradient(135deg, #1e40af 0%, #6d28d9 100%);
            padding: 28px 32px 20px;
            color: white;
            position: relative;
        }

        .qris-modal-header::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 20px;
            background: #fff;
            border-radius: 20px 20px 0 0;
        }

        .qris-header-title {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .qris-header-sub {
            font-size: 13px;
            opacity: 0.8;
            font-weight: 500;
        }

        .qris-logos {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .qris-logo-badge {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .qris-modal-body {
            padding: 8px 32px 32px;
        }

        /* Amount row */
        .qris-amount-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            border-radius: 16px;
            padding: 14px 20px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .qris-amount-label {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
        }

        .qris-amount-value {
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        /* QR code area */
        .qris-qr-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            min-height: 220px;
        }

        .qris-qr-canvas-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            padding: 16px;
            border: 3px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }

        .qris-qr-canvas-wrapper canvas {
            display: block;
            border-radius: 8px;
        }

        .qris-qr-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 44px;
            height: 44px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #6d28d9;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        /* Skeleton / loading state */
        .qris-skeleton {
            width: 220px;
            height: 220px;
            border-radius: 20px;
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Timer */
        .qris-timer-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .qris-timer-ring {
            width: 52px;
            height: 52px;
            position: relative;
            flex-shrink: 0;
        }

        .qris-timer-ring svg {
            transform: rotate(-90deg);
        }

        .qris-timer-ring .ring-track {
            fill: none;
            stroke: #e2e8f0;
            stroke-width: 4;
        }

        .qris-timer-ring .ring-fill {
            fill: none;
            stroke: #6d28d9;
            stroke-width: 4;
            stroke-linecap: round;
            transition: stroke-dashoffset 1s linear, stroke 0.5s;
        }

        .qris-timer-ring .ring-fill.danger {
            stroke: #ef4444;
        }

        .qris-timer-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
        }

        .qris-timer-label {
            font-size: 14px;
            color: #475569;
            font-weight: 500;
            line-height: 1.4;
        }

        .qris-timer-label strong {
            color: #0f172a;
            font-weight: 800;
        }

        /* Status message area */
        .qris-status-box {
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .qris-status-box.pending {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .qris-status-box.success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .qris-status-box.failed {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .qris-status-box.timeout {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .qris-status-icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        /* Action buttons */
        .qris-actions {
            display: flex;
            gap: 10px;
        }

        .qris-cancel-btn {
            flex: 1;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: transparent;
            color: #64748b;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .qris-cancel-btn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            color: #475569;
        }

        .qris-refresh-btn {
            flex: 2;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #6d28d9);
            color: white;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .qris-refresh-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        .qris-refresh-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Pulse animation for the polling indicator */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .polling-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            animation: pulse 1.5s ease-in-out infinite;
            display: inline-block;
        }

        /* Success animation */
        @keyframes successBounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.15); }
        }

        .qris-success-icon {
            animation: successBounce 0.6s ease 2;
        }

        /* QRIS scanner guide text */
        .qris-guide {
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            margin-top: 8px;
            line-height: 1.5;
        }

        .qris-guide strong {
            color: #64748b;
        }

        /* Close button */
        .qris-close-btn {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 2;
        }

        .qris-close-btn:hover {
            background: rgba(255, 255, 255, 0.35);
            transform: scale(1.1);
        }
    </style>
@endpush

@section('content')
    <div class="container px-4 py-4" style="max-width: 1100px; margin: 0 auto;">

        <!-- Hero Section -->
        <div class="cart-hero">
            <div class="hero-shapes">
                <div class="shape-blob primary"></div>
                <div class="shape-blob secondary"></div>
            </div>
            <div class="cart-hero-content" style="position: relative; z-index: 2;">
                <div class="breadcrumb-custom">
                    <a href="{{ route('cart.index') }}"><i class="fas fa-arrow-left me-1"></i> Kembali ke Keranjang</a>
                </div>
                <h2 class="fw-bold mb-1 text-dark" style="font-size: 28px; letter-spacing: -0.5px;">Checkout Pesanan</h2>
                <p class="mb-0" style="color: #64748b; font-size: 15px;">Selesaikan pembayaran Anda untuk mulai belajar.</p>
            </div>
        </div>

        @if($alreadyEnrolled)
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4" style="background-color: #fffbeb; color: #b45309;">
                <i class="fas fa-exclamation-triangle me-2"></i> Anda sudah terdaftar di beberapa modul. Kami mengabaikan tagihannya di total pembayaran.
            </div>
        @endif

        <div class="row gx-lg-5">
            <!-- Left Column -->
            <div class="col-lg-8 mb-4 mb-lg-0">
                <!-- Order Items -->
                <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                    <h6 class="fw-bold text-dark m-0"><i class="fas fa-box me-2 text-primary"></i>Rincian Kelas</h6>
                </div>

                <div class="mb-4">
                    @foreach($displayItems as $row)
                        @php $course = $row['model']; @endphp
                        <div class="cart-item {{ in_array($course->id, $alreadyEnrolled) ? 'dimmed' : '' }}">
                            <div class="cart-item-img-wrapper">
                                @if($course->cover_image)
                                    <img src="{{ $course->cover_url }}" alt="Cover" class="cart-item-img">
                                @else
                                    <div class="cart-item-img d-flex align-items-center justify-content-center" style="color:#94a3b8; font-size: 24px;">
                                        <i class="fas fa-laptop-code"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="cart-item-details">
                                <h3 class="cart-item-title">{{ $course->judul }}</h3>
                                <div class="cart-item-meta">
                                    @if(in_array($course->id, $alreadyEnrolled))
                                        <span class="badge bg-info text-white me-2">Sudah Dibeli</span>
                                    @endif
                                    <i class="fas fa-star text-warning me-1"></i> Kelas Premium
                                </div>
                            </div>
                            <div class="cart-item-price-wrapper">
                                @if($row['discount'] > 0)
                                    <s class="cart-item-original">Rp {{ number_format($row['price'], 0, ',', '.') }}</s>
                                @endif
                                <span class="cart-item-price {{ $row['final'] == 0 ? 'text-success' : '' }}">
                                    {{ $row['final'] == 0 ? 'GRATIS' : 'Rp ' . number_format($row['final'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Payment Methods -->
                <div class="d-flex justify-content-between align-items-center mb-3 mt-5 px-1">
                    <h6 class="fw-bold text-dark m-0"><i class="fas fa-wallet me-2 text-primary"></i>Pilih Metode Pembayaran</h6>
                </div>

                <div class="summary-card">
                    <div class="row g-3">
                        {{-- QRIS card first, active by default --}}
                        <div class="col-md-6">
                            <div class="payment-method-card active" id="pm-card-qris" onclick="selectPaymentMethod(this, 'qris')">
                                <input type="radio" name="payment_method" value="qris" id="pm_qris" checked hidden>
                                <div class="pm-icon" style="background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #6d28d9;">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <div class="pm-info">
                                    <h4>QRIS</h4>
                                    <p>GoPay, OVO, DANA, LinkAja & semua e-wallet</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="payment-method-card" id="pm-card-sistem" onclick="selectPaymentMethod(this, 'sistem')">
                                <input type="radio" name="payment_method" value="sistem" id="pm_sistem" hidden>
                                <div class="pm-icon" style="background: #eff6ff; color: #2563eb;">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="pm-info">
                                    <h4>Transfer Bank</h4>
                                    <p>Verifikasi manual oleh admin</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column / Sidebar -->
            <div class="col-lg-4">
                <div class="summary-card sticky">
                    <h5 class="fw-bold text-dark mb-4" style="font-size: 18px;">Ringkasan Pembayaran</h5>

                    <div class="summary-list">
                        <div class="summary-item">
                            <span>Subtotal ({{ count($displayItems) }} Item)</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                        </div>
                        @if($discountAmount > 0)
                            <div class="summary-item">
                                <span>Total Diskon</span>
                                <span class="text-success fw-bold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="summary-item">
                            <span>Biaya Admin</span>
                            <span>Gratis</span>
                        </div>
                    </div>

                    <div class="summary-total">
                        <div>
                            <span class="d-block text-dark fw-bold" style="font-size: 16px;">Total Bayar</span>
                        </div>
                        <span class="fw-black text-primary" style="font-size: 26px; letter-spacing: -0.5px;">Rp {{ number_format($finalAmount, 0, ',', '.') }}</span>
                    </div>

                    <div id="payStatus" class="co-pay-status" style="display:none;"></div>

                    <button id="payBtn" class="checkout-btn mb-4" onclick="initiatePayment()">
                        <i class="fas fa-lock me-1"></i> Bayar Sekarang
                    </button>

                    <ul class="benefits-list">
                        <li><i class="fas fa-shield-alt text-primary"></i> Transaksi terenkripsi aman</li>
                        <li><i class="fas fa-check-circle"></i> Jaminan uang kembali 7 hari</li>
                        <li><i class="fas fa-check-circle"></i> Akses otomatis setelah pembayaran</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         QRIS PAYMENT MODAL
    ══════════════════════════════════════════ --}}
    <div id="qris-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="qris-modal-title">
        <div class="qris-modal">
            <!-- Header -->
            <div class="qris-modal-header">
                <button class="qris-close-btn" id="qris-close-btn" onclick="closeQrisModal()" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
                <div class="qris-header-title" id="qris-modal-title">Pembayaran QRIS</div>
                <div class="qris-header-sub">Scan kode QR menggunakan aplikasi e-wallet favoritmu</div>
                <div class="qris-logos">
                    <span class="qris-logo-badge">GoPay</span>
                    <span class="qris-logo-badge">OVO</span>
                    <span class="qris-logo-badge">DANA</span>
                    <span class="qris-logo-badge">ShopeePay</span>
                    <span class="qris-logo-badge">LinkAja</span>
                    <span class="qris-logo-badge">+more</span>
                </div>
            </div>

            <!-- Body -->
            <div class="qris-modal-body">
                <!-- Amount -->
                <div class="qris-amount-row" id="qris-amount-row">
                    <div class="qris-amount-label"><i class="fas fa-tag me-1"></i> Total Pembayaran</div>
                    <div class="qris-amount-value" id="qris-amount-display">-</div>
                </div>

                <!-- QR Code Area -->
                <div class="qris-qr-wrapper" id="qris-qr-wrapper">
                    <div class="qris-skeleton" id="qris-skeleton"></div>
                    <div class="qris-qr-canvas-wrapper d-none" id="qris-canvas-wrapper">
                        <canvas id="qris-canvas"></canvas>
                        <div class="qris-qr-logo">
                            <i class="fas fa-qrcode"></i>
                        </div>
                    </div>
                </div>

                <p class="qris-guide" id="qris-guide">
                    Buka aplikasi e-wallet &rarr; pilih <strong>Scan QR</strong> &rarr; arahkan ke kode di atas
                </p>

                <!-- Timer -->
                <div class="qris-timer-row" id="qris-timer-row">
                    <div class="qris-timer-ring" id="qris-timer-ring">
                        <svg viewBox="0 0 52 52" width="52" height="52">
                            <circle class="ring-track" cx="26" cy="26" r="22"/>
                            <circle class="ring-fill" id="ring-fill" cx="26" cy="26" r="22"
                                stroke-dasharray="138.23"
                                stroke-dashoffset="0"/>
                        </svg>
                        <span class="qris-timer-text" id="qris-timer-text">--:--</span>
                    </div>
                    <div class="qris-timer-label">
                        Sisa waktu pembayaran<br>
                        <strong id="qris-deadline-label">—</strong>
                    </div>
                </div>

                <!-- Status Box -->
                <div class="qris-status-box pending" id="qris-status-box">
                    <span class="qris-status-icon"><span class="polling-dot"></span></span>
                    <span id="qris-status-text">Menunggu pembayaran dari e-wallet kamu...</span>
                </div>

                <!-- Actions -->
                <div class="qris-actions" id="qris-actions">
                    <button class="qris-cancel-btn" id="qris-cancel-btn" onclick="closeQrisModal()">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </button>
                    <button class="qris-refresh-btn" id="qris-refresh-btn" onclick="manualCheckStatus()">
                        <i class="fas fa-sync-alt me-1" id="refresh-icon"></i> Cek Status
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- qrcode.js CDN - client-side QR code generator --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        // ── Payment Method Selection ──────────────────────────
        function selectPaymentMethod(element, method) {
            document.querySelectorAll('.payment-method-card').forEach(card => card.classList.remove('active'));
            element.classList.add('active');
            element.querySelector('input[type="radio"]').checked = true;
        }

        // ── Global QRIS State ─────────────────────────────────
        let qrisState = {
            transactionId: null,
            expiresAt: null,
            pollInterval: null,
            countdownInterval: null,
            totalSeconds: 0,
            remainingSeconds: 0,
            status: 'idle',  // idle | pending | success | failed | timeout
        };

        const POLL_INTERVAL_MS = 3000;
        const CIRCUMFERENCE = 2 * Math.PI * 22; // r=22

        // ── Initiate Payment ──────────────────────────────────
        async function initiatePayment() {
            const btn       = document.getElementById('payBtn');
            const statusEl  = document.getElementById('payStatus');
            const method    = document.querySelector('input[name="payment_method"]:checked').value;

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            btn.disabled = true;
            statusEl.style.display = 'block';
            statusEl.className = 'co-pay-status loading';
            statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat pesanan Anda...';

            try {
                const resp = await fetch('{{ route("checkout.initiate") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ payment_method: method })
                });
                const data = await resp.json();

                if (!data.success) throw new Error(data.message || 'Gagal memulai pembayaran.');

                if (data.payment_method === 'qris') {
                    // Reset button before opening modal
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-lock me-1"></i> Bayar Sekarang';
                    statusEl.style.display = 'none';
                    openQrisModal(data);
                } else {
                    // Default bank-transfer / manual flow
                    window.location.href = data.redirect_url;
                }
            } catch (e) {
                statusEl.className = 'co-pay-status error';
                statusEl.innerHTML = '<i class="fas fa-times-circle"></i> ' + e.message;
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-lock me-1"></i> Coba Lagi';
            }
        }

        // ── Open QRIS Modal ───────────────────────────────────
        function openQrisModal(data) {
            qrisState.transactionId = data.transaction_id;
            qrisState.expiresAt     = data.expires_at ? new Date(data.expires_at) : null;
            qrisState.status        = 'pending';

            // Show amount
            const fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
            document.getElementById('qris-amount-display').textContent = fmt.format(data.amount || 0);

            // Show modal
            const overlay = document.getElementById('qris-modal-overlay');
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';

            // Render QR code
            renderQrCode(data.qris_string || data.qris_url || 'https://nexed.academy');

            // Start countdown timer
            if (qrisState.expiresAt) {
                const now  = new Date();
                const diff = Math.max(0, Math.floor((qrisState.expiresAt - now) / 1000));
                qrisState.totalSeconds     = diff;
                qrisState.remainingSeconds = diff;
                updateTimerDisplay(diff);
                qrisState.countdownInterval = setInterval(tickCountdown, 1000);
            }

            // Start polling
            qrisState.pollInterval = setInterval(pollPaymentStatus, POLL_INTERVAL_MS);
        }

        // ── Render QR Code ────────────────────────────────────
        function renderQrCode(qrisString) {
            const skeleton      = document.getElementById('qris-skeleton');
            const canvasWrapper = document.getElementById('qris-canvas-wrapper');
            const canvas        = document.getElementById('qris-canvas');

            skeleton.classList.remove('d-none');
            canvasWrapper.classList.add('d-none');

            // Clear previous QR
            canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);

            try {
                // qrcodejs needs a container div approach — use canvas directly
                const qr = new QRCode(canvas, {
                    text:          qrisString,
                    width:         200,
                    height:        200,
                    colorDark:     '#0f172a',
                    colorLight:    '#ffffff',
                    correctLevel:  QRCode.CorrectLevel.M,
                });

                setTimeout(() => {
                    skeleton.classList.add('d-none');
                    canvasWrapper.classList.remove('d-none');
                }, 300);
            } catch (err) {
                console.error('QR generation error:', err);
                setQrisStatus('failed', 'Gagal membuat kode QR.');
            }
        }

        // ── Countdown Timer ───────────────────────────────────
        function tickCountdown() {
            qrisState.remainingSeconds--;
            if (qrisState.remainingSeconds <= 0) {
                clearInterval(qrisState.countdownInterval);
                clearInterval(qrisState.pollInterval);
                updateTimerDisplay(0);
                setQrisStatus('timeout', 'Waktu pembayaran habis. Silakan coba lagi.');
                document.getElementById('qris-refresh-btn').textContent = 'Buat QRIS Baru';
                document.getElementById('qris-refresh-btn').onclick = closeQrisModal;
                return;
            }
            updateTimerDisplay(qrisState.remainingSeconds);
        }

        function updateTimerDisplay(seconds) {
            const m   = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s   = String(seconds % 60).padStart(2, '0');
            const pct = qrisState.totalSeconds > 0 ? seconds / qrisState.totalSeconds : 1;
            const offset = CIRCUMFERENCE * (1 - pct);

            document.getElementById('qris-timer-text').textContent  = `${m}:${s}`;
            document.getElementById('qris-deadline-label').textContent = `${m} menit ${s} detik`;

            const ringFill = document.getElementById('ring-fill');
            ringFill.style.strokeDashoffset = offset;
            ringFill.classList.toggle('danger', seconds <= 60);
        }

        // ── Poll Payment Status ───────────────────────────────
        async function pollPaymentStatus() {
            if (!qrisState.transactionId) return;
            if (qrisState.status !== 'pending') return;

            try {
                const resp = await fetch(`/payment/qris/status/${qrisState.transactionId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await resp.json();

                if (!data.success) return;

                if (data.is_paid) {
                    clearInterval(qrisState.pollInterval);
                    clearInterval(qrisState.countdownInterval);
                    qrisState.status = 'success';
                    setQrisStatus('success', '🎉 Pembayaran berhasil! Memuat halaman sukses...');
                    // Redirect after 2s
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 2000);
                } else if (data.is_expired) {
                    clearInterval(qrisState.pollInterval);
                    clearInterval(qrisState.countdownInterval);
                    qrisState.status = 'failed';
                    setQrisStatus('failed', 'Pembayaran gagal atau dibatalkan.');
                }
            } catch (err) {
                // Silent fail for polling
                console.warn('Poll error:', err);
            }
        }

        // ── Manual Check Status ───────────────────────────────
        async function manualCheckStatus() {
            const btn  = document.getElementById('qris-refresh-btn');
            const icon = document.getElementById('refresh-icon');

            btn.disabled = true;
            icon.classList.add('fa-spin');

            await pollPaymentStatus();

            setTimeout(() => {
                btn.disabled = false;
                icon.classList.remove('fa-spin');
            }, 1000);
        }

        // ── Set QRIS Status UI ────────────────────────────────
        function setQrisStatus(type, message) {
            qrisState.status = type;
            const box  = document.getElementById('qris-status-box');
            const text = document.getElementById('qris-status-text');
            const icon = box.querySelector('.qris-status-icon');

            box.className = `qris-status-box ${type}`;

            const icons = {
                pending: '<span class="polling-dot"></span>',
                success: '<i class="fas fa-check-circle qris-success-icon" style="font-size:24px;"></i>',
                failed:  '<i class="fas fa-times-circle" style="font-size:24px;"></i>',
                timeout: '<i class="fas fa-clock" style="font-size:24px;"></i>',
            };

            icon.innerHTML = icons[type] || icons.pending;
            text.textContent = message;

            if (type === 'success') {
                // Hide QR and timer on success
                document.getElementById('qris-canvas-wrapper').style.opacity = '0.3';
                document.getElementById('qris-timer-row').style.display = 'none';
                document.getElementById('qris-guide').style.display = 'none';
                document.getElementById('qris-actions').style.display = 'none';
            }
        }

        // ── Close Modal ───────────────────────────────────────
        function closeQrisModal() {
            // Stop all timers
            clearInterval(qrisState.pollInterval);
            clearInterval(qrisState.countdownInterval);
            qrisState = { ...qrisState, transactionId: null, status: 'idle' };

            const overlay = document.getElementById('qris-modal-overlay');
            overlay.classList.remove('show');
            document.body.style.overflow = '';

            // Reset UI states for next time
            document.getElementById('qris-skeleton').classList.remove('d-none');
            document.getElementById('qris-canvas-wrapper').classList.add('d-none');
            document.getElementById('qris-canvas-wrapper').style.opacity = '1';
            document.getElementById('qris-timer-row').style.display = '';
            document.getElementById('qris-guide').style.display = '';
            document.getElementById('qris-actions').style.display = '';
            document.getElementById('qris-refresh-btn').textContent = '';
            document.getElementById('qris-refresh-btn').innerHTML = '<i class="fas fa-sync-alt me-1" id="refresh-icon"></i> Cek Status';
            document.getElementById('qris-refresh-btn').onclick = manualCheckStatus;
            setQrisStatus('pending', 'Menunggu pembayaran dari e-wallet kamu...');
        }

        // Close modal on overlay click
        document.getElementById('qris-modal-overlay').addEventListener('click', function(e) {
            if (e.target === this) closeQrisModal();
        });

        // Keyboard ESC to close
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const overlay = document.getElementById('qris-modal-overlay');
                if (overlay.classList.contains('show')) closeQrisModal();
            }
        });
    </script>
@endpush
