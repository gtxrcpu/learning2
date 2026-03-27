<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\CourseEnrollment;
use App\Models\Order;
use App\Models\Tugas;
use App\Models\Bundle;
use App\Services\Payment\MidtransService;
use App\Services\Payment\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct(
        private MidtransService $midtrans,
        private OrderService $orderService
    ) {
    }

    // ──────────────── Checkout Page ────────────────

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cartItems = CartItem::with('course')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang Anda kosong.');
        }

        // Show warning if already enrolled
        $courseIds = $cartItems->pluck('tugas_id')->toArray();
        $alreadyEnrolled = $this->orderService->getAlreadyEnrolledIds($user, $courseIds);

        // Compute totals server-side for display
        $displayItems = $cartItems->map(function ($item) {
            $course = $item->course;
            $price = (float) ($course->is_free ? 0 : $course->price ?? 0);
            $disc = $course->has_active_discount
                ? round($price * ($course->discount_percent / 100), 2) : 0;

            return [
                'model' => $course,
                'price' => $price,
                'discount' => $disc,
                'final' => $price - $disc,
            ];
        });

        $totalAmount = $displayItems->sum('price');
        $discountAmount = $displayItems->sum('discount');
        $finalAmount = $displayItems->sum('final');

        return view('checkout.index', compact(
            'cartItems',
            'displayItems',
            'alreadyEnrolled',
            'totalAmount',
            'discountAmount',
            'finalAmount'
        ));
    }

    // ──────────────── Direct Buy (single course) ────────────────

    public function buyNow(Tugas $course)
    {
        $user = Auth::user();

        // Check already enrolled
        $enrolled = CourseEnrollment::where('user_id', $user->id)
            ->where('tugas_id', $course->id)
            ->whereIn('payment_status', ['free', 'paid'])
            ->exists();

        if ($enrolled) {
            return redirect()->back()->with('info', 'Kamu sudah terdaftar di course ini.');
        }

        // Free course — enroll directly
        if ($course->is_free) {
            CourseEnrollment::updateOrCreate(
                ['user_id' => $user->id, 'tugas_id' => $course->id],
                ['payment_status' => 'free', 'enrolled_at' => now()]
            );
            return redirect()->back()->with('success', 'Berhasil mendaftar course gratis!');
        }

        // Add to cart and redirect to checkout
        CartItem::firstOrCreate(['user_id' => $user->id, 'tugas_id' => $course->id]);
        return redirect()->route('checkout.index');
    }

    // ──────────────── Direct Buy (Bundle) ────────────────

    public function buyBundleNow(Request $request, Bundle $bundle)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$bundle->status) {
            return redirect()->back()->with('error', 'Paket Bundle ini sedang tidak tersedia.');
        }

        try {
            // Checks if a bundle has already been purchased or handles skipping
            $order = $this->orderService->createForBundle($user, $bundle);

            return redirect()->route('checkout.pending', $order->order_code)
                ->with('success', 'Order Bundle berhasil dibuat! Selesaikan pembayaran Anda.');
        } catch (\Exception $e) {
            Log::error('Buy Bundle Now failed', ['error' => $e->getMessage(), 'user' => $user->id]);
            return redirect()->back()->with('error', 'Gagal memproses bundle: ' . $e->getMessage());
        }
    }

    // ──────────────── Initiate Payment (AJAX) ────────────────

    public function initiate(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        try {
            $order = $this->orderService->createFromCart($user);

            // Bypass Midtrans for manual manual payment
            // $snap = $this->midtrans->createSnapToken($order);

            // clear user cart
            $user->cartItems()->delete();
            session()->forget('applied_promo');

            return response()->json([
                'success' => true,
                'redirect_url' => route('checkout.pending', $order->order_code),
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout initiate failed', ['error' => $e->getMessage(), 'user' => $user->id]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    // ──────────────── Callback Pages ────────────────

    public function success(string $orderCode)
    {
        $order = Order::with(['items.orderable', 'user'])
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }

    public function pending(string $orderCode)
    {
        $order = Order::with('latestTransaction')
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('checkout.pending', compact('order'));
    }

    public function uploadProof(Request $request, string $orderCode)
    {
        $order = Order::where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->where('status', Order::STATUS_PENDING)
            ->firstOrFail();

        $request->validate([
            'payment_bank' => 'required|string|max:50',
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('payment_receipt')->store('receipts', 'public');

        $order->update([
            'payment_bank' => $request->payment_bank,
            'payment_receipt' => $path,
            'status' => Order::STATUS_Verifying,
        ]);

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function failed(string $orderCode)
    {
        $order = Order::where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('checkout.failed', compact('order'));
    }
}
