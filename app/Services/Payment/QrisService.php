<?php

namespace App\Services\Payment;

use App\Models\CartItem;
use App\Models\CourseEnrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * QrisService
 *
 * Handles QRIS payment lifecycle:
 *   1. generateQris($order)  – calls QRIS provider and creates PaymentTransaction
 *   2. checkStatus($transaction) – polls provider for latest status
 *   3. markPaid($order)      – marks order as paid + enrolls user in courses
 *
 * Provider: Tripay (https://tripay.co.id/developer) – configure via .env.
 * Set QRIS_PROVIDER=mock to use sandbox/mock mode without real credentials.
 */
class QrisService
{
    private string $provider;
    private string $apiKey;
    private string $privateKey;
    private string $merchantCode;
    private string $baseUrl;

    /** Default QRIS expiry in minutes */
    private const EXPIRY_MINUTES = 15;

    public function __construct()
    {
        $this->provider     = config('payment.qris.provider', 'mock');
        $this->apiKey       = config('payment.qris.api_key', '');
        $this->privateKey   = config('payment.qris.private_key', '');
        $this->merchantCode = config('payment.qris.merchant_code', '');
        $this->baseUrl      = config('payment.qris.base_url', 'https://tripay.co.id/api');
    }

    // ──────────────── Public API ────────────────

    /**
     * Generate a QRIS payment code for the given order.
     *
     * @throws \RuntimeException on failure
     */
    public function generateQris(Order $order): PaymentTransaction
    {
        // Idempotency: if a valid pending QRIS already exists, reuse it
        $existing = PaymentTransaction::where('order_id', $order->id)
            ->where('payment_type', 'qris')
            ->where('status', 'pending')
            ->where('qris_expires_at', '>', now())
            ->latest()
            ->first();

        if ($existing) {
            return $existing;
        }

        $amount     = (int) round($order->final_amount);
        $externalId = 'QRIS-' . $order->order_code . '-' . strtoupper(Str::random(6));
        $expiresAt  = now()->addMinutes(self::EXPIRY_MINUTES);

        if ($this->provider === 'mock') {
            return $this->generateMockQris($order, $externalId, $amount, $expiresAt);
        }

        if ($this->provider === 'tripay') {
            return $this->generateTripayQris($order, $externalId, $amount, $expiresAt);
        }

        throw new \RuntimeException('Provider QRIS tidak dikenali: ' . $this->provider);
    }

    /**
     * Check the current payment status from the provider.
     * Returns the updated PaymentTransaction.
     */
    public function checkStatus(PaymentTransaction $transaction): PaymentTransaction
    {
        // Already settled – no need to poll
        if ($transaction->isSettled()) {
            return $transaction;
        }

        // Expired
        if ($transaction->qris_expires_at && now()->gt($transaction->qris_expires_at)) {
            $transaction->update(['status' => 'expire']);
            return $transaction->fresh();
        }

        if ($this->provider === 'mock') {
            return $transaction; // Mock stays 'pending' until manually changed
        }

        if ($this->provider === 'tripay') {
            return $this->checkTripayStatus($transaction);
        }

        return $transaction;
    }

    /**
     * Mark order as paid, update transaction, and enroll user in all courses.
     */
    public function markPaid(Order $order, PaymentTransaction $transaction): void
    {
        DB::transaction(function () use ($order, $transaction) {
            $transaction->update([
                'status'               => 'settlement',
                'webhook_received_at'  => now(),
            ]);

            $order->update([
                'status'          => Order::STATUS_PAID,
                'payment_method'  => 'qris',
                'payment_channel' => 'QRIS',
                'paid_at'         => now(),
            ]);

            // Enroll user in all course items in this order
            foreach ($order->items as $item) {
                if ($item->orderable_type === \App\Models\Tugas::class) {
                    CourseEnrollment::updateOrCreate(
                        ['user_id' => $order->user_id, 'tugas_id' => $item->orderable_id],
                        ['payment_status' => 'paid', 'enrolled_at' => now()]
                    );
                    // Increment enrollment count
                    optional($item->orderable)->increment('enrollment_count');
                }
            }

            // Clear user's cart & promo – now that payment is confirmed
            CartItem::where('user_id', $order->user_id)->delete();
            session()->forget('applied_promo');
        });
    }

    // ──────────────── Mock Provider (Sandbox) ────────────────

    private function generateMockQris(
        Order $order,
        string $externalId,
        int $amount,
        \Carbon\Carbon $expiresAt
    ): PaymentTransaction {
        // Generate a deterministic-looking QRIS string for demo
        $qrisString = $this->buildMockQrisString($externalId, $amount);

        $transaction = PaymentTransaction::create([
            'order_id'        => $order->id,
            'transaction_id'  => $externalId,
            'external_id'     => $externalId,
            'payment_type'    => 'qris',
            'status'          => 'pending',
            'gross_amount'    => $amount,
            'raw_response'    => [
                'provider'    => 'mock',
                'qris_string' => $qrisString,
                'amount'      => $amount,
                'expires_at'  => $expiresAt->toISOString(),
            ],
            'qris_string'     => $qrisString,
            'qris_url'        => null, // Client will render from qris_string
            'qris_expires_at' => $expiresAt,
        ]);

        Log::info('QRIS Mock generated', [
            'order_code'  => $order->order_code,
            'external_id' => $externalId,
            'amount'      => $amount,
        ]);

        return $transaction;
    }

    /**
     * Build a mock QRIS EMV string that QR libraries can encode.
     * Format follows QRIS spec structure but uses dummy values.
     */
    private function buildMockQrisString(string $externalId, int $amount): string
    {
        // Simplified QRIS EMV-like string (not production-valid)
        $merchantPAN  = '0000000000000000';
        $merchantName = 'NEXED ACADEMY';
        $city         = 'JAKARTA';
        $amountStr    = str_pad((string) $amount, 13, '0', STR_PAD_LEFT);

        $payload  = "000201";                          // Format indicator
        $payload .= "010212";                          // Point of initiation (dynamic)
        $payload .= "26440014A00000007750415";         // Merchant Account (QRIS prefix)
        $payload .= "0101" . "01" . str_pad((string) strlen($merchantPAN), 2, '0', STR_PAD_LEFT) . $merchantPAN;
        $payload .= "5303360";                         // Currency IDR
        $payload .= "54" . strlen($amountStr) . $amountStr; // Amount
        $payload .= "5802ID";                          // Country code
        $payload .= "59" . strlen($merchantName) . $merchantName;
        $payload .= "60" . strlen($city) . $city;
        $payload .= "62" . strlen($externalId) . $externalId;
        $payload .= "6304";                            // CRC placeholder
        // CRC-16/CCITT-FALSE
        $crc = $this->crc16($payload);
        $payload .= strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));

        return $payload;
    }

    private function crc16(string $data): int
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($data); $i++) {
            $crc ^= (ord($data[$i]) << 8);
            for ($j = 0; $j < 8; $j++) {
                if ($crc & 0x8000) {
                    $crc = ($crc << 1) ^ 0x1021;
                } else {
                    $crc = $crc << 1;
                }
                $crc &= 0xFFFF;
            }
        }
        return $crc;
    }

    // ──────────────── Tripay Provider ────────────────

    private function generateTripayQris(
        Order $order,
        string $externalId,
        int $amount,
        \Carbon\Carbon $expiresAt
    ): PaymentTransaction {
        $signature = hash_hmac('sha256', $this->merchantCode . $externalId . $amount, $this->privateKey);

        $payload = [
            'method'         => 'QRIS',
            'merchant_ref'   => $externalId,
            'amount'         => $amount,
            'customer_name'  => $order->user->name ?? 'Pelanggan',
            'customer_email' => $order->user->email ?? '',
            'customer_phone' => $order->user->phone ?? '08000000000',
            'order_items'    => $order->items->map(fn ($i) => [
                'sku'      => 'COURSE-' . $i->orderable_id,
                'name'     => Str::limit($i->name, 50),
                'price'    => (int) $i->subtotal,
                'quantity' => 1,
            ])->toArray(),
            'callback_url'   => route('payment.qris.callback'),
            'return_url'     => route('payment.qris.status', 'PLACEHOLDER'),
            'expired_time'   => $expiresAt->timestamp,
            'signature'      => $signature,
        ];

        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->post($this->baseUrl . '/transaction/create', $payload);

        if (!$response->successful()) {
            Log::error('Tripay QRIS generate failed', [
                'status'   => $response->status(),
                'body'     => $response->body(),
                'order_id' => $order->id,
            ]);
            throw new \RuntimeException('Gagal membuat kode QRIS. Silakan coba lagi.');
        }

        $data = $response->json('data');

        $transaction = PaymentTransaction::create([
            'order_id'        => $order->id,
            'transaction_id'  => $data['reference'] ?? $externalId,
            'external_id'     => $externalId,
            'payment_type'    => 'qris',
            'status'          => 'pending',
            'gross_amount'    => $amount,
            'raw_response'    => $data,
            'qris_string'     => $data['pay_code'] ?? null,
            'qris_url'        => $data['qr_url'] ?? null,
            'qris_expires_at' => $expiresAt,
        ]);

        return $transaction;
    }

    private function checkTripayStatus(PaymentTransaction $transaction): PaymentTransaction
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->get($this->baseUrl . '/transaction/detail', [
            'reference' => $transaction->transaction_id,
        ]);

        if (!$response->successful()) {
            Log::warning('Tripay status check failed', [
                'transaction_id' => $transaction->transaction_id,
                'status'         => $response->status(),
            ]);
            return $transaction;
        }

        $data   = $response->json('data');
        $status = strtolower($data['status'] ?? 'pending');

        // Map Tripay status → our PaymentTransaction status
        $mappedStatus = match ($status) {
            'paid'    => 'settlement',
            'expired' => 'expire',
            'failed'  => 'failure',
            default   => 'pending',
        };

        if ($mappedStatus !== $transaction->status) {
            $transaction->update([
                'status'       => $mappedStatus,
                'raw_response' => $data,
            ]);
        }

        return $transaction->fresh();
    }
}
