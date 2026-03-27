<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\CartItem;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
        $appliedPromo = session('applied_promo');
        $promoDiscountAmount = 0;

        $totalPrice = $cartItems->sum(function ($item) use ($appliedPromo, &$promoDiscountAmount) {
            $basePrice = $item->course->price ?? 0;

            if ($appliedPromo && ($appliedPromo['tugas_id'] == null || $appliedPromo['tugas_id'] == $item->tugas_id)) {
                 if ($appliedPromo['type'] == 'percentage') {
                     $promoDiscountAmount += $basePrice * ($appliedPromo['value'] / 100);
                 } else {
                     $promoDiscountAmount += $appliedPromo['value'];
                 }
            }

            return $basePrice;
        });

        return view('student.cart', compact('cartItems', 'totalPrice', 'appliedPromo', 'promoDiscountAmount'));
    }

    /**
     * Add a paid course to the cart.
     */
    public function add(Request $request, Tugas $course)
    {
        $user = Auth::user();

        // Must be paid
        if ($course->is_free) {
            return back()->with('info', 'Course gratis tidak perlu ditambahkan ke keranjang. Langsung Ambil Course!');
        }

        // Must not be enrolled already
        if (in_array($course->id, $user->getEnrolledCourseIds())) {
            return back()->with('error', 'Anda sudah memiliki course ini.');
        }

        // Must not be in cart already
        $exists = CartItem::where('user_id', $user->id)
            ->where('tugas_id', $course->id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Course sudah ada di keranjang Anda.');
        }

        CartItem::create([
            'user_id' => $user->id,
            'tugas_id' => $course->id,
        ]);

        return back()->with('success', 'Course berhasil ditambahkan ke keranjang!');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Request $request, CartItem $cartItem)
    {
        // Must belong to user
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Course dihapus dari keranjang.');
    }

    /**
     * Checkout handler
     * (Normally interfaces with a Payment Gateway like Midtrans. For now, we simulate).
     */
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $cartItems = $user->cartItems()->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang Anda kosong.');
        }

        // Simulating immediate paid enrollment for demonstration
        foreach ($cartItems as $item) {
            CourseEnrollment::firstOrCreate([
                'user_id' => $user->id,
                'tugas_id' => $item->tugas_id,
            ], [
                'payment_status' => 'paid',
                'enrolled_at' => now(),
            ]);

            // Note: In real scenarios, increment enrollment_count ONLY AFTER payment success
            $item->course->increment('enrollment_count');
        }

        // Clear user cart
        $user->cartItems()->delete();
        session()->forget('applied_promo');

        return redirect()->route('my-learning')->with('success', 'Pembayaran berhasil disimulasikan! Course telah ditambahkan ke akun Anda.');
    }

    /**
     * Apply Promo Code.
     */
    public function applyPromo(Request $request)
    {
        $request->validate(['promo_code' => 'required|string']);

        $coupon = \App\Models\Coupon::where('code', strtoupper($request->promo_code))
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Kode promo tidak valid atau tidak aktif.');
        }

        $user = Auth::user();
        $cartItemCourseIds = $user->cartItems()->pluck('tugas_id')->toArray();
        if ($coupon->tugas_id && !in_array($coupon->tugas_id, $cartItemCourseIds)) {
            return back()->with('error', 'Kode promo ini tidak berlaku untuk produk di keranjang Anda.');
        }

        session([
            'applied_promo' => [
                'code' => $coupon->code,
                'value' => $coupon->value,
                'type' => $coupon->type,
                'tugas_id' => $coupon->tugas_id,
            ]
        ]);

        return back()->with('success', 'Kode promo berhasil digunakan!');
    }

    /**
     * Remove Promo Code.
     */
    public function removePromo()
    {
        session()->forget('applied_promo');
        return back()->with('success', 'Kode promo telah dilepas.');
    }
}
