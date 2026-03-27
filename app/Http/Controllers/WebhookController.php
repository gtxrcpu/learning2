<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payment\EnrollmentService;
use App\Services\Payment\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private MidtransService $midtrans,
        private EnrollmentService $enrollment
    ) {
    }

    /**
     * Handle Midtrans payment notification webhook.
     * POST /webhook/midtrans
     */
    public function midtrans(Request $request)
    {
        $payload = $request->all();

        Log::info('Midtrans webhook received', [
            'order_id' => $payload['order_id'] ?? null,
            'transaction_status' => $payload['transaction_status'] ?? null,
        ]);

        // ── 1. Verify signature ──
        if (!$this->midtrans->verifyWebhookSignature($payload)) {
            Log::warning('Midtrans webhook: invalid signature', [
                'order_id' => $payload['order_id'] ?? null,
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // ── 2. Process payload (persists transaction + updates order status) ──
        try {
            $order = $this->midtrans->processWebhookPayload($payload);

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            // ── 3. If newly paid, grant enrollment ──
            if ($order->status === \App\Models\Order::STATUS_PAID) {
                $order->load('items');
                $this->enrollment->enrollFromOrder($order);
            }

            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $e) {
            Log::error('Midtrans webhook processing error', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);
            // Always return 200 to Midtrans to prevent retry loop,
            // but log for manual investigation
            return response()->json(['message' => 'Internal error logged'], 200);
        }
    }
}
