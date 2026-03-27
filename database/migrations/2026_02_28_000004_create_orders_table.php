<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('order_code', 64)->unique()->comment('Unique order code, e.g. ORD-20260228-XXXXX');
            $table->decimal('total_amount', 12, 2)->default(0)->comment('Sum of all items before discount');
            $table->decimal('discount_amount', 12, 2)->default(0)->comment('Total discount applied');
            $table->decimal('final_amount', 12, 2)->default(0)->comment('Amount actually charged to user');
            $table->enum('status', [
                'pending',   // awaiting payment
                'paid',      // payment confirmed
                'failed',    // payment failed/declined
                'expired',   // payment window expired (24h default)
                'cancelled', // cancelled by user/admin
                'refunded',  // fully refunded
                'partial_refund', // partially refunded
            ])->default('pending');
            $table->string('payment_method')->nullable()->comment('e.g. credit_card, bank_transfer, gopay, qris');
            $table->string('payment_channel')->nullable()->comment('e.g. BCA, BNI, GoPay');
            $table->string('snap_token', 512)->nullable()->comment('Midtrans Snap token');
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('order_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
