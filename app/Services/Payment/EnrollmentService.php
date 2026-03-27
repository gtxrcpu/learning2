<?php

namespace App\Services\Payment;

use App\Models\Bundle;
use App\Models\CourseEnrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Refund;
use App\Models\Tugas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentService
{
    /**
     * Grant enrollment for all items in a paid Order.
     * Idempotent — skips if already enrolled.
     */
    public function enrollFromOrder(Order $order): void
    {
        $order->load('items');

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $this->processItem($order->user_id, $item);
            }
        });

        // Clear the user's cart after successful enrollment
        \App\Models\CartItem::where('user_id', $order->user_id)->delete();

        Log::info("Enrollment granted from order {$order->order_code}", [
            'user_id' => $order->user_id,
            'items' => $order->items->count(),
        ]);
    }

    private function processItem(int $userId, OrderItem $item): void
    {
        if ($item->orderable_type === Bundle::class) {
            // Enroll user in each course within the bundle
            $bundle = Bundle::with('courses')->find($item->orderable_id);

            if (!$bundle)
                return;

            foreach ($bundle->courses as $course) {
                $this->upsertEnrollment($userId, $course->id);
            }
        } else {
            // Direct course enrollment
            $this->upsertEnrollment($userId, $item->orderable_id);
        }
    }

    private function upsertEnrollment(int $userId, int $courseId): void
    {
        CourseEnrollment::updateOrCreate(
            ['user_id' => $userId, 'tugas_id' => $courseId],
            ['payment_status' => 'paid', 'enrolled_at' => now()]
        );
    }

    /**
     * Revoke enrollment when a full refund is approved.
     */
    public function revokeFromRefund(Refund $refund): void
    {
        if (!$refund->is_full_refund) {
            return; // partial refund — don't revoke access
        }

        $order = $refund->order()->with('items')->first();

        if (!$order)
            return;

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->orderable_type === Bundle::class) {
                    $bundle = Bundle::with('courses')->find($item->orderable_id);
                    if (!$bundle)
                        continue;
                    foreach ($bundle->courses as $course) {
                        CourseEnrollment::where('user_id', $order->user_id)
                            ->where('tugas_id', $course->id)
                            ->delete();
                    }
                } else {
                    CourseEnrollment::where('user_id', $order->user_id)
                        ->where('tugas_id', $item->orderable_id)
                        ->delete();
                }
            }
        });

        Log::info("Enrollment revoked for order {$order->order_code} after full refund");
    }
}
