<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('transaction_id')->nullable()->comment('Midtrans transaction_id');
            $table->string('payment_type')->nullable()->comment('Midtrans payment_type field');
            $table->enum('status', [
                'pending',
                'capture',
                'settlement',
                'deny',
                'cancel',
                'expire',
                'failure',
                'refund',
                'partial_refund',
                'chargeback',
            ])->default('pending');
            $table->decimal('gross_amount', 12, 2)->nullable();
            $table->enum('fraud_status', ['accept', 'challenge', 'deny'])->nullable();
            $table->json('raw_response')->nullable()->comment('Full Midtrans webhook/response payload');
            $table->string('signature_hash', 512)->nullable()->comment('Verified webhook signature');
            $table->timestamp('webhook_received_at')->nullable();
            $table->timestamps();

            $table->index('transaction_id');
            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
