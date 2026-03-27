<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    private string $serverKey;
    private string $clientKey;
    private bool $isProduction;
    private string $baseUrl;
    private string $snapUrl;

    public function __construct()
    {
        $this->serverKey = config('payment.midtrans.server_key');
        $this->clientKey = config('payment.midtrans.client_key');
        $this->isProduction = config('payment.midtrans.is_production', false);
        $this->baseUrl = $this->isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    // ──────────────── Snap Token ────────────────

    /**
     * Create a Midtrans Snap payment token for an Order.
     * The token is returned to the frontend to open the Snap popup.
     */
    public function createSnapToken(Order $order): array
    {
        $order->load(['user', 'items']);

        $itemDetails = $order->items->map(fn($item) => [
            'id' => (string) $item->id,
            'price' => (int) round((float) ($item->unit_price - $item->discount_amount)),
            'quantity' => $item->quantity,
            'name' => mb_substr($item->name, 0, 50),
        ])->toArray();

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) round((float) $order->final_amount),
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
            'expiry' => [
                'unit' => 'hours',
                'duration' => config('payment.expiry_hours', 24),
            ],
            'credit_card' => [
                'secure' => config('payment.midtrans.is_3ds', true),
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post("{$this->snapUrl}/transactions", $payload);

        if ($response->failed()) {
            Log::error('Midtrans createSnapToken failed', [
                'order_code' => $order->order_code,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException(
                'Gagal terhubung ke payment gateway: ' . $response->body()
            );
        }

        $data = $response->json();

        // Persist snap_token on order
        $order->update(['snap_token' => $data['token'] ?? null]);

        return [
            'snap_token' => $data['token'] ?? null,
            'redirect_url' => $data['redirect_url'] ?? null,
            'client_key' => $this->clientKey,
            'snap_js_url' => config('payment.midtrans.snap_url'),
            'order_code' => $order->order_code,
        ];
    }

    // ──────────────── Webhook ────────────────

    /**
     * Verify incoming webhook signature from Midtrans.
     * Formula: SHA-512(order_id + status_code + gross_amount + server_key)
     */
    public function verifyWebhookSignature(array $payload): bool
    {
        $signature = $payload['signature_key'] ?? '';
        $orderId = $payload['order_id'] ?? '';
        $code = $payload['status_code'] ?? '';
        $gross = $payload['gross_amount'] ?? '';

        $expected = hash('sha512', $orderId . $code . $gross . $this->serverKey);

        return hash_equals($expected, $signature);
    }

    /**
     * Process and persist a verified Midtrans webhook notification.
     * Returns the updated Order.
     */
    public function processWebhookPayload(array $payload): ?Order
    {
        $orderCode = $payload['order_id'] ?? null;
        $midtransStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? 0;
        $signatureHash = $payload['signature_key'] ?? null;

        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            Log::warning('Midtrans webhook: order not found', ['order_code' => $orderCode]);
            return null;
        }

        // Determine internal status
        $resolvedStatus = $this->resolveStatus($midtransStatus, $fraudStatus, $paymentType);

        // Record transaction
        PaymentTransaction::create([
            'order_id' => $order->id,
            'transaction_id' => $transactionId,
            'payment_type' => $paymentType,
            'status' => $midtransStatus,
            'gross_amount' => $grossAmount,
            'fraud_status' => $fraudStatus,
            'raw_response' => $payload,
            'signature_hash' => $signatureHash,
            'webhook_received_at' => now(),
        ]);

        // Update order based on resolved status
        $this->applyStatusToOrder($order, $resolvedStatus, $payload);

        Log::info('Midtrans webhook processed', [
            'order_code' => $orderCode,
            'midtrans_status' => $midtransStatus,
            'resolved_status' => $resolvedStatus,
        ]);

        return $order->fresh();
    }

    private function resolveStatus(string $txStatus, ?string $fraudStatus, ?string $paymentType): string
    {
        if ($txStatus === 'capture') {
            return ($fraudStatus === 'challenge') ? Order::STATUS_PENDING : Order::STATUS_PAID;
        }
        if ($txStatus === 'settlement') {
            return Order::STATUS_PAID;
        }
        if (in_array($txStatus, ['deny', 'cancel', 'failure'])) {
            return Order::STATUS_FAILED;
        }
        if ($txStatus === 'expire') {
            return Order::STATUS_EXPIRED;
        }
        if (in_array($txStatus, ['refund', 'partial_refund'])) {
            return $txStatus === 'refund' ? Order::STATUS_REFUNDED : Order::STATUS_PARTIAL_REFUND;
        }
        return Order::STATUS_PENDING;
    }

    private function applyStatusToOrder(Order $order, string $resolvedStatus, array $payload): void
    {
        $updateData = ['status' => $resolvedStatus];

        if ($resolvedStatus === Order::STATUS_PAID) {
            $updateData['paid_at'] = now();
            $updateData['payment_method'] = $payload['payment_type'] ?? $order->payment_method;
            $updateData['payment_channel'] = $payload['bank'] ??
                $payload['payment_type'] ??
                $order->payment_channel;
        }

        // Don't downgrade from paid → pending
        if ($order->is_paid && $resolvedStatus === Order::STATUS_PENDING) {
            return;
        }

        $order->update($updateData);

        // If newly paid, grant enrollment
        if ($resolvedStatus === Order::STATUS_PAID && !$order->getOriginal('status') === 'paid') {
            app(EnrollmentService::class)->enrollFromOrder($order);
        }
    }

    // ──────────────── Refund ────────────────

    /**
     * Request a refund from Midtrans.
     */
    public function requestRefund(
        string $transactionId,
        string $refundKey,
        float $amount,
        string $reason
    ): array {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post("{$this->baseUrl}/v2/{$transactionId}/refund", [
                'refund_key' => $refundKey,
                'amount' => (int) round($amount),
                'reason' => $reason,
            ]);

        if ($response->failed()) {
            Log::error('Midtrans refund failed', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Refund gagal: ' . $response->body());
        }

        return $response->json();
    }

    // ──────────────── Transaction Status Check ────────────────

    /**
     * Check transaction status from Midtrans API (for manual reconciliation).
     */
    public function getTransactionStatus(string $orderCode): array
    {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->get("{$this->baseUrl}/v2/{$orderCode}/status");

        return $response->json();
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getSnapJsUrl(): string
    {
        return config('payment.midtrans.snap_url');
    }
}
