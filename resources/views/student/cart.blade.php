@extends('layouts.main')

@section('title', 'Keranjang Belanja - Nexed Academy')

@push('styles')
    <style>
        body {
            background-color: #f8fafc;
            /* Back to lighter background for organic look */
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

        .shape-blob.accent {
            top: 20%;
            left: 30%;
            width: 200px;
            height: 200px;
            background: #dbeafe;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: -2s;
            animation-duration: 12s;
            opacity: 0.4;
        }

        @keyframes organicFloat {

            0%,
            100% {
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

        .cart-item {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            gap: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .cart-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .cart-item-img-wrapper {
            position: relative;
            width: 160px;
            height: 110px;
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

        .cart-item-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #f59e0b;
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cart-item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .cart-item-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .cart-item-author {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cart-item-meta {
            font-size: 13px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: auto;
            background: #f8fafc;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .cart-item-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cart-item-meta i {
            color: #6366f1;
        }

        .cart-item-action {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-end;
            min-width: 130px;
            border-left: 1px dashed #e2e8f0;
            padding-left: 20px;
        }

        .cart-item-price-wrapper {
            text-align: right;
        }

        .cart-item-price {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .cart-item-original-price {
            font-size: 13px;
            color: #94a3b8;
            text-decoration: line-through;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .btn-action {
            background: transparent;
            color: #64748b;
            border: none;
            padding: 0;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-action:hover {
            color: #2563eb;
        }

        .btn-action.text-danger:hover {
            color: #ef4444 !important;
        }

        .summary-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 100px;
        }

        .promo-code-box {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            background: #f8fafc;
            padding: 6px;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
        }

        .promo-code-box input {
            border-radius: 8px;
            border: none;
            padding: 10px 14px;
            font-size: 14px;
            background: transparent;
            flex: 1;
            outline: none;
        }

        .promo-code-box button {
            background: #0f172a;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0 16px;
            font-weight: 600;
            font-size: 13px;
        }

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
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            border: none;
            transition: background 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }

        .checkout-btn:hover {
            background: #1d4ed8;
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

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                gap: 16px;
            }

            .cart-item-img-wrapper {
                width: 100%;
                height: 180px;
            }

            .cart-item-action {
                align-items: flex-end;
                flex-direction: row-reverse;
                justify-content: space-between;
                width: 100%;
                border-left: none;
                border-top: 1px dashed #e2e8f0;
                padding-left: 0;
                padding-top: 16px;
            }

            .cart-item-price-wrapper {
                text-align: left;
            }

            .action-buttons {
                margin-top: 0;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
@endpush

@section('content')

    <div class="container px-4 py-4" style="max-width: 1100px; margin: 0 auto;">

        <div class="cart-hero">
            <div class="hero-shapes">
                <div class="shape-blob primary"></div>
                <div class="shape-blob secondary"></div>
                <div class="shape-blob accent"></div>
            </div>
            <div class="cart-hero-content" style="position: relative; z-index: 2;">
                <div class="breadcrumb-custom">
                    <a href="/"><i class="fas fa-home me-1"></i> Beranda</a> <i class="fas fa-chevron-right mx-2"
                        style="font-size: 10px;"></i> Keranjang
                </div>
                <h2 class="fw-bold mb-1 text-dark" style="font-size: 28px; letter-spacing: -0.5px;">
                    Keranjang Belanja</h2>
                <p class="mb-0" style="color: #64748b; font-size: 15px;">Review kelas Anda dan
                    bersiaplah memulai petualangan belajar baru.</p>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mb-4 shadow-sm rounded-3 border-0">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="alert alert-success mb-4 shadow-sm rounded-3 border-0 bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info border-0 shadow-sm bg-white text-dark mb-4 rounded-3 d-flex align-items-center p-3"
                style="border-left: 4px solid #3b82f6 !important;">
                <div class="rounded-circle bg-blue-100 d-flex align-items-center justify-content-center me-3"
                    style="width:40px;height:40px;background:#eff6ff;">
                    <i class="fas fa-info text-primary"></i>
                </div>
                <div>{{ session('info') }}</div>
            </div>
        @endif

        @if($cartItems->isEmpty())
            <div class="row">
                <div class="col-12 col-md-10 col-lg-8 mx-auto">
                    <div class="empty-cart d-flex flex-column align-items-center justify-content-center">
                        <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-7359557-6024626.png"
                            alt="Empty Cart" style="width: 200px; margin-bottom: 20px; opacity: 0.8;">
                        <h4 class="fw-bold text-dark mb-2">Keranjang Anda Masih Kosong</h4>
                        <p class="text-secondary mb-4" style="max-width: 400px; font-size: 15px;">Tingkatkan keahlianmu hari ini
                            juga! Temukan ratusan modul premium yang siap membantumu menjadi lebih profesional.</p>
                        <a href="{{ route('catalog') }}" class="btn btn-primary px-5 py-3 fw-bold shadow-sm"
                            style="border-radius: 10px; font-size: 16px;">
                            Mulai Belanja Kelas
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="row gx-lg-5">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-3 rounded-3 border shadow-sm">
                        <h6 class="fw-bold text-dark m-0"><i class="fas fa-shopping-bag me-2 text-primary"></i> Total
                            {{ $cartItems->count() }} Kelas di Keranjang
                        </h6>
                        <span class="text-secondary" style="font-size: 13px;">Item tersimpan sementara</span>
                    </div>

                    @foreach($cartItems as $item)
                        <div class="cart-item">
                            <div class="cart-item-img-wrapper">
                                @if($item->course->cover_image)
                                    <img src="{{ $item->course->cover_url }}" alt="Cover" class="cart-item-img">
                                @else
                                    <div class="cart-item-img d-flex align-items-center justify-content-center"
                                        style="color:#94a3b8; font-size: 40px;">
                                        <i class="fas fa-laptop-code"></i>
                                    </div>
                                @endif
                                <div class="cart-item-badge">Terlaris</div>
                            </div>

                            <div class="cart-item-details">
                                <h3 class="cart-item-title">{{ $item->course->judul }}</h3>
                                <div class="cart-item-author">
                                    <i class="fas fa-chalkboard-teacher text-secondary"></i> Oleh <strong>Instruktur Nexed</strong>
                                </div>
                                <div class="cart-item-meta">
                                    <span><i class="far fa-clock"></i> {{ $item->course->durasi ?? 0 }} Menit</span>
                                    <span><i class="far fa-file-alt"></i> {{ $item->course->sesi->sum('jumlah_soal') ?? 0 }}
                                        Modul</span>
                                    <span class="d-none d-sm-flex"><i class="far fa-star text-warning"></i> 4.9 Rating</span>
                                </div>
                            </div>

                            <div class="cart-item-action">
                                <div class="cart-item-price-wrapper">
                                    @php
                                        $price = $item->course->price ?? 149000;
                                        $originalPrice = $price + ($price * 0.3); // Fake original price for visual hierarchy
                                    @endphp
                                    <div class="cart-item-original-price">Rp {{ number_format($originalPrice, 0, ',', '.') }}</div>
                                    <div class="cart-item-price">Rp {{ number_format($price, 0, ',', '.') }}</div>
                                </div>

                                <div class="action-buttons">
                                    <button type="button" class="btn-action" title="Simpan ke Wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action text-danger" title="Hapus dari Keranjang">
                                            <i class="far fa-trash-alt"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
        @endif
            </div>

            <div class="col-lg-4">
                @if(!$cartItems->isEmpty())
                            <div class="summary-card">
                                <h5 class="fw-bold text-dark mb-3" style="font-size: 18px;">Ringkasan Belanja</h5>

                                @if($appliedPromo ?? false)
                                    <div class="promo-code-box mb-4"
                                        style="background: #ecfdf5; border-color: #a7f3d0; align-items: center; justify-content: space-between;">
                                        <div class="d-flex align-items-center gap-2 px-2">
                                            <i class="fas fa-check-circle text-success"></i>
                                            <span class="fw-bold text-success">{{ $appliedPromo['code'] }}</span>
                                        </div>
                                        <form action="{{ route('cart.remove-promo') }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit"
                                                style="background: transparent; color: #ef4444; border: 1px solid #fecaca; padding: 4px 12px;">Hapus</button>
                                        </form>
                                    </div>
                                @else
                                    <form action="{{ route('cart.apply-promo') }}" method="POST" class="promo-code-box mb-4 m-0">
                                        @csrf
                                        <input type="text" name="promo_code" placeholder="Masukkan Kode Promo"
                                            style="text-transform: uppercase;">
                                        <button type="submit">Terapkan</button>
                                    </form>
                                @endif

                                <div class="summary-list">
                                    <div class="summary-item">
                                        <span>Harga Asli</span>
                                        <span>Rp {{ number_format(($totalPrice ?? 0) * 1.3, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="summary-item">
                                        <span>Diskon Harga Asli</span>
                                        <span class="text-success">- Rp
                                            {{ number_format(($totalPrice ?? 0) * 0.3, 0, ',', '.') }}</span>
                                    </div>
                                    @if(($promoDiscountAmount ?? 0) > 0)
                                        <div class="summary-item">
                                            <span>Diskon Kupon Tambahan</span>
                                            <span class="text-success fw-bold">- Rp
                                                {{ number_format($promoDiscountAmount, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    <div class="summary-item">
                                        <span>Biaya Layanan</span>
                                        <span>Gratis</span>
                                    </div>
                                </div>

                                <div class="summary-total">
                                    <div>
                                        <span class="d-block text-dark fw-bold" style="font-size: 16px;">Total Tagihan</span>
                                        <span class="text-secondary" style="font-size: 12px;">Termasuk PPN 11%</span>
                                    </div>
                                    <span class="fw-black text-primary" style="font-size: 26px; letter-spacing:-0.5px;">Rp
                                        {{ number_format(max(0, ($totalPrice ?? 0) - ($promoDiscountAmount ?? 0)), 0, ',', '.') }}</span>
                                </div>

                                <a href="{{ route('checkout.index') }}" class="checkout-btn mb-4 text-decoration-none text-white">
                                    Lanjut Pembayaran <i class="fas fa-arrow-right ms-2" style="font-size: 14px;"></i>
                                </a>

                                <ul class="benefits-list">
                                    <li><i class="fas fa-check-circle"></i> Jaminan uang kembali 7 hari</li>
                                    <li><i class="fas fa-check-circle"></i> Akses seumur hidup ke materi</li>
                                    <li><i class="fas fa-check-circle"></i> Sertifikat penyelesaian resmi</li>
                                    <li><i class="fas fa-check-circle"></i> Bantuan instruktur & komunitas</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
    </div>

@endsection