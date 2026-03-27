<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\Payment\EnrollmentService;
use App\Services\Payment\OrderService;
use App\Services\Payment\QrisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class QrisController extends Controller
{
    public function __construct(
        private QrisService $qrisService,
        private OrderService $orderService,
    ) {}

    // ──────────────── Generate QRIS ────────────────

    /**
     * POST /payment/qris/generate
     *
     * Accepts: { order_code: string }
     * Returns: { success, transaction_id, qris_string, qris_url, expires_at, amount }
     */
    public function generate(Request $request): JsonResponse
    {
        $request->validate([
            'order_code' => 'required|string|max:64',
        ]);

        try {
            $order = Order::where('order_code', $request->order_code)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->firstOrFail();

            // Guard: expired
            if ($order->is_expired) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah kedaluwarsa. Silakan buat pesanan baru.',
                ], 422);
            }

            // Guard: zero amount (free courses go through enroll directly)
            if ($order->final_amount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan ini tidak memerlukan pembayaran.',
                ], 422);
            }

            $transaction = $this->qrisService->generateQris($order);

            return response()->json([
                'success'        => true,
                'transaction_id' => $transaction->id,
                'external_id'    => $transaction->external_id,
                'qris_string'    => $transaction->qris_string,
                'qris_url'       => $transaction->qris_url,
                'expires_at'     => $transaction->qris_expires_at?->toISOString(),
                'amount'         => (int) $order->final_amount,
                'order_code'     => $order->order_code,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan atau sudah dibayar.',
            ], 404);
        } catch (\Throwable $e) {
            Log::error('QRIS generate failed', [
                'order_code' => $request->order_code,
                'user_id'    => Auth::id(),
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Gagal membuat kode QRIS. Silakan coba lagi.',
            ], 500);
        }
    }

    // ──────────────── Check Status (Polling) ────────────────

    /**
     * GET /payment/qris/status/{transactionId}
     *
     * Returns: { success, status, is_paid, redirect_url? }
     */
    public function status(int $transactionId): JsonResponse
    {
        try {
            $transaction = PaymentTransaction::where('id', $transactionId)
                ->whereHas('order', fn ($q) => $q->where('user_id', Auth::id()))
                ->firstOrFail();

            $transaction = $this->qrisService->checkStatus($transaction);

            $isPaid = $transaction->isSettled();

            // If newly paid, auto-mark order and enroll
            if ($isPaid && $transaction->order->status !== Order::STATUS_PAID) {
                $this->qrisService->markPaid($transaction->order, $transaction);
            }

            $response = [
                'success'  => true,
                'status'   => $transaction->status,
                'is_paid'  => $isPaid,
                'is_expired' => in_array($transaction->status, ['expire', 'failure', 'cancel']),
            ];

            if ($isPaid) {
                $response['redirect_url'] = route('checkout.success', $transaction->order->order_code);
                $response['message']      = 'Pembayaran berhasil! Anda akan diarahkan ke halaman sukses.';
            }

            return response()->json($response);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        } catch (\Throwable $e) {
            Log::error('QRIS status check failed', [
                'transaction_id' => $transactionId,
                'user_id'        => Auth::id(),
                'error'          => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengecek status pembayaran.',
            ], 500);
        }
    }

    // ──────────────── Callback (Webhook from Provider) ────────────────

    /**
     * POST /payment/qris/callback  (no auth, no CSRF)
     *
     * Tripay/provider sends payment confirmation here.
     */
    public function callback(Request $request): JsonResponse
    {
        try {
            // Verify callback signature (Tripay style)
            $callbackSignature = $request->header('X-Callback-Signature');
            $json              = $request->getContent();

            if (config('payment.qris.private_key') && $callbackSignature) {
                $expectedSig = hash_hmac('sha256', $json, config('payment.qris.private_key'));
                if (!hash_equals($expectedSig, $callbackSignature)) {
                    Log::warning('QRIS callback signature mismatch');
                    return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
                }
            }

            $data      = $request->json()->all();
            $reference = $data['merchant_ref'] ?? $data['reference'] ?? null;
            $status    = strtolower($data['status'] ?? '');

            if (!$reference) {
                return response()->json(['success' => false, 'message' => 'Missing reference'], 400);
            }

            $transaction = PaymentTransaction::where('external_id', $reference)
                ->orWhere('transaction_id', $reference)
                ->first();

            if (!$transaction) {
                Log::warning('QRIS callback: transaction not found', compact('reference'));
                return response()->json(['success' => false, 'message' => 'Transaction not found'], 404);
            }

            $mappedStatus = match ($status) {
                'paid'    => 'settlement',
                'expired' => 'expire',
                'failed'  => 'failure',
                default   => 'pending',
            };

            $transaction->update([
                'status'              => $mappedStatus,
                'raw_response'        => $data,
                'webhook_received_at' => now(),
            ]);

            if ($mappedStatus === 'settlement') {
                $this->qrisService->markPaid($transaction->order, $transaction);
            }

            Log::info('QRIS callback processed', [
                'reference'     => $reference,
                'mapped_status' => $mappedStatus,
            ]);

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            Log::error('QRIS callback error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Internal error'], 500);
        }
    }

    // ──────────────── Initiate (From Checkout, QRIS method) ────────────────

    /**
     * POST /checkout/initiate  (extended to handle QRIS method choice).
     *
     * When payment_method = 'qris', we create the order first then return
     * a 'qris_pending' flag so the frontend opens the QRIS modal.
     */
    public function initiateWithQris(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user instanceof \App\Models\User) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }
        $method = $request->input('payment_method', 'sistem');

        try {
            if ($method === 'qris') {
                // ── QRIS Flow ──────────────────────────────────────────────
                // 1. Reuse existing valid pending order if any (user closed modal & retried)
                $order = $this->orderService->findExistingPendingOrder($user);

                if (!$order) {
                    // No valid pending order → create one from cart
                    $order = $this->orderService->createFromCart($user);
                    // NOTE: do NOT delete the cart here.
                    // Cart is cleared only after payment is confirmed (markPaid).
                }

                // Generate (or regenerate) a fresh QRIS code for this order
                $transaction = $this->qrisService->generateQris($order);

                return response()->json([
                    'success'        => true,
                    'payment_method' => 'qris',
                    'transaction_id' => $transaction->id,
                    'qris_string'    => $transaction->qris_string,
                    'qris_url'       => $transaction->qris_url,
                    'expires_at'     => $transaction->qris_expires_at?->toISOString(),
                    'amount'         => (int) $order->final_amount,
                    'order_code'     => $order->order_code,
                ]);
            }

            // ── Default: manual / bank-transfer flow ───────────────────────
            $order = $this->orderService->createFromCart($user);
            $user->cartItems()->delete();
            session()->forget('applied_promo');

            return response()->json([
                'success'        => true,
                'payment_method' => 'sistem',
                'redirect_url'   => route('checkout.pending', $order->order_code),
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout initiate (QRIS) failed', [
                'error'   => $e->getMessage(),
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
