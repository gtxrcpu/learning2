<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            // Polymorphic: can reference Tugas (course) or Bundle
            $table->string('orderable_type')->comment('App\\Models\\Tugas or App\\Models\\Bundle');
            $table->unsignedBigInteger('orderable_id');
            $table->string('name')->comment('Snapshot of item name at purchase time');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->comment('Price per item at purchase time (snapshot)');
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->comment('(unit_price - discount_amount) * quantity');
            $table->timestamps();

            $table->index(['orderable_type', 'orderable_id']);
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
