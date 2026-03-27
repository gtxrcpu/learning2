<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('refund_key')->unique()->comment('Unique refund key sent to Midtrans');
            $table->decimal('amount', 12, 2)->comment('Amount to refund in IDR');
            $table->boolean('is_full_refund')->default(true);
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'failed'])->default('pending');
            $table->json('midtrans_response')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
