<?php

namespace App\Services\Payment;

use App\Models\CartItem;
use App\Models\Bundle;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    // ──────────────── Create from Cart ────────────────

    /**
     * Build an Order (+ OrderItems) from the user's CartItems.
     * Prices are ALWAYS computed server-side.
     */
    public function createFromCart(User $user): Order
    {
        $cartItems = CartItem::with('course')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            throw new \RuntimeException('Keranjang belanja kosong.');
        }

        return DB::transaction(function () use ($user, $cartItems) {
            $totalAmount = 0;
            $discountAmount = 0;
            $orderItems = [];

            $appliedPromo = session('applied_promo');
            $promoDiscountAmount = 0;

            foreach ($cartItems as $cartItem) {
                $course = $cartItem->course;

                if (!$course || !$course->status) {
                    throw new \RuntimeException("Course \"{$course?->judul}\" tidak tersedia lagi.");
                }

                $unitPrice = (float) ($course->is_free ? 0 : $course->price ?? 0);
                $itemDiscount = 0;

                // Apply active discount if exists
                if ($course->has_active_discount) {
                    $itemDiscount = round($unitPrice * ($course->discount_percent / 100), 2);
                }

                // Calculate promo code on this item if applicable
                if ($appliedPromo && ($appliedPromo['tugas_id'] == null || $appliedPromo['tugas_id'] == $course->id)) {
                    if ($appliedPromo['type'] == 'percentage') {
                        $promoDiscountAmount += $unitPrice * ($appliedPromo['value'] / 100);
                    } else {
                        $promoDiscountAmount += $appliedPromo['value'];
                    }
                }

                $subtotal = ($unitPrice - $itemDiscount) * 1; // qty = 1
                $totalAmount += $unitPrice;
                $discountAmount += $itemDiscount;

                $orderItems[] = [
                    'orderable_type' => Tugas::class,
                    'orderable_id' => $course->id,
                    'name' => $course->judul,
                    'quantity' => 1,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $itemDiscount,
                    'subtotal' => $subtotal,
                ];
            }

            // Apply global or specific promo amount
            $discountAmount += $promoDiscountAmount;
            $finalAmount = max(0, $totalAmount - $discountAmount);

            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            return $order;
        });
    }

    /**
     * Direct buy (single course, bypasses cart).
     */
    public function createForCourse(User $user, Tugas $course): Order
    {
        $unitPrice = (float) ($course->is_free ? 0 : $course->price ?? 0);
        $itemDiscount = $course->has_active_discount
            ? round($unitPrice * ($course->discount_percent / 100), 2)
            : 0;
        $finalAmount = $unitPrice - $itemDiscount;

        return DB::transaction(function () use ($user, $course, $unitPrice, $itemDiscount, $finalAmount) {
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $unitPrice,
                'discount_amount' => $itemDiscount,
                'final_amount' => $finalAmount,
                'status' => Order::STATUS_PENDING,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'orderable_type' => Tugas::class,
                'orderable_id' => $course->id,
                'name' => $course->judul,
                'quantity' => 1,
                'unit_price' => $unitPrice,
                'discount_amount' => $itemDiscount,
                'subtotal' => $finalAmount,
            ]);

            return $order;
        });
    }

    /**
     * Direct buy for a Bundle.
     */
    public function createForBundle(User $user, Bundle $bundle): Order
    {
        $unitPrice = (float) $bundle->harga_bundle;
        $normalPrice = (float) $bundle->harga_normal;
        $discount = $normalPrice - $unitPrice;

        return DB::transaction(function () use ($user, $bundle, $unitPrice, $normalPrice, $discount) {
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $normalPrice,
                'discount_amount' => $discount,
                'final_amount' => $unitPrice,
                'status' => Order::STATUS_PENDING,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'orderable_type' => Bundle::class,
                'orderable_id' => $bundle->id,
                'name' => $bundle->nama,
                'quantity' => 1,
                'unit_price' => $normalPrice,
                'discount_amount' => $discount,
                'subtotal' => $unitPrice,
            ]);

            return $order;
        });
    }

    // ──────────────── Idempotency Check ────────────────

    /**
     * Check if user already has an active/paid enrollment for all items.
     * Returns array of already-enrolled course IDs.
     */
    public function getAlreadyEnrolledIds(User $user, array $courseIds): array
    {
        return \App\Models\CourseEnrollment::where('user_id', $user->id)
            ->whereIn('tugas_id', $courseIds)
            ->whereIn('payment_status', ['free', 'paid'])
            ->pluck('tugas_id')
            ->toArray();
    }

    /**
     * Find an existing pending order for this user that has not expired.
     */
    public function findExistingPendingOrder(User $user): ?Order
    {
        return Order::where('user_id', $user->id)
            ->where('status', Order::STATUS_PENDING)
            ->where('expired_at', '>', now())
            ->latest()
            ->first();
    }

    // ──────────────── Expire stale orders ────────────────

    public function expireStaleOrders(): int
    {
        return Order::where('status', Order::STATUS_PENDING)
            ->where('expired_at', '<', now())
            ->update(['status' => Order::STATUS_EXPIRED]);
    }
}
