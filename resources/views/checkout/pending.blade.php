@extends('layouts.main')
@section('title', 'Menunggu Pembayaran')

@section('content')
    <div class="cp-page">
        <div class="cp-box">
            <div class="cp-icon-wrap cp-pending">
                <i class="fas fa-clock"></i>
            </div>
            <h1 class="cp-title">Menunggu Pembayaran</h1>
            <p class="cp-sub">Order <strong>{{ $order->order_code }}</strong> sudah dibuat.<br>
                Selesaikan pembayaran sebelum waktu habis.</p>

            @if($order->expired_at)
                <div class="cp-timer">
                    <i class="fas fa-hourglass-half"></i>
                    Batas waktu: <strong>{{ $order->expired_at->format('d M Y, H:i') }}</strong>
                </div>
            @endif

            <div class="cp-info text-start">
                <div class="cp-info-row"><span>Total Tagihan</span><strong>{{ $order->formatted_total }}</strong></div>
                <div class="cp-info-row"><span>Status</span>
                    <span class="cp-status-badge cp-status-pending">{{ $order->status_label }}</span>
                </div>
            </div>

            <div class="manual-payment-info text-start mb-4">
                <h5 class="fw-bold mb-3" style="font-size: 15px;">Informasi Pembayaran Manual</h5>

                <div class="bank-account mb-3 p-3"
                    style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:10px;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-building text-primary fs-3"></i>
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 14px;">Bank Central Asia (BCA)</div>
                            <div class="text-secondary" style="font-size: 13px;">No. Rek: <strong>1234567890</strong></div>
                            <div class="text-secondary" style="font-size: 13px;">A/N: PT Nexed Digital Learning</div>
                        </div>
                    </div>
                </div>

                <div class="bank-account mb-3 p-3"
                    style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:10px;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-qrcode text-primary fs-3"></i>
                        <div class="w-100">
                            <div class="d-flex justify-content-between">
                                <div class="fw-bold text-dark" style="font-size: 14px;">QRIS Nexed</div>
                                <div class="text-secondary" style="font-size: 13px;">Scan dengan M-Banking / E-Wallet</div>
                            </div>
                            <!-- Placeholder for actual QR code -->
                            <div class="mt-2 p-4 text-center bg-white rounded border"
                                style="border-style: dashed !important;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg"
                                    alt="QRIS" width="120">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('checkout.upload-proof', $order->order_code) }}" method="POST"
                enctype="multipart/form-data" class="text-start mb-4 p-3 border rounded shadow-sm">
                @csrf
                <h5 class="fw-bold mb-3" style="font-size: 15px;">Konfirmasi Pembayaran</h5>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="font-size:13px;">Transfer ke Bank / Metode Pembayaran</label>
                    <select name="payment_bank" class="form-select" required>
                        <option value="" disabled selected>Pilih Transfer Tujuan...</option>
                        <option value="BCA">BCA (1234567890)</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold" style="font-size:13px;">Upload Bukti Transfer (Screenshot)</label>
                    <input type="file" name="payment_receipt" class="form-control" accept="image/png, image/jpeg, image/jpg"
                        required>
                    <div class="form-text" style="font-size:11px;">Maksimal ukuran file 2MB (JPG, JPEG, PNG)</div>
                </div>

                <button type="submit" class="cp-btn-secondary w-100 justify-content-center mt-2">
                    <i class="fas fa-upload"></i> Upload & Konfirmasi
                </button>
            </form>

            <div class="cp-actions">
                <a href="{{ route('orders.show', $order->order_code) }}" class="cp-btn-ghost mt-2">
                    <i class="fas fa-eye"></i> Lihat Detail Order atau Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .cp-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            padding: 40px 20px;
        }

        .cp-box {
            background: white;
            border-radius: 20px;
            padding: 48px 40px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
        }

        .cp-icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 24px;
        }

        .cp-pending {
            background: #fef9c3;
            color: #ca8a04;
        }

        .cp-title {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .cp-sub {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .cp-timer {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 13px;
            color: #92400e;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }

        .cp-info {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 18px;
            text-align: left;
        }

        .cp-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
            font-size: 13px;
            color: #374151;
        }

        .cp-status-badge {
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .cp-status-pending {
            background: #fef9c3;
            color: #854d0e;
        }

        .cp-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: center;
        }

        .cp-btn-secondary {
            padding: 12px 28px;
            background: #5b21b6;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cp-btn-secondary:hover {
            background: #4c1d95;
            color: white;
        }

        .cp-btn-ghost {
            font-size: 13px;
            color: #9ca3af;
            text-decoration: none;
        }

        .cp-btn-ghost:hover {
            color: #374151;
        }
    </style>
@endpush