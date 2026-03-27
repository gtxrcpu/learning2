<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_transactions', 'qris_url')) {
                $table->string('qris_url', 1024)->nullable()->after('raw_response')->comment('URL to the QRIS image / QR string');
            }
            if (!Schema::hasColumn('payment_transactions', 'qris_string')) {
                $table->string('qris_string', 2048)->nullable()->after('qris_url')->comment('Raw QRIS EMV string for client-side QR generation');
            }
            if (!Schema::hasColumn('payment_transactions', 'external_id')) {
                $table->string('external_id', 255)->nullable()->after('transaction_id')->comment('Provider-specific payment reference ID');
            }
            if (!Schema::hasColumn('payment_transactions', 'qris_expires_at')) {
                $table->timestamp('qris_expires_at')->nullable()->after('qris_string')->comment('When the QRIS code will expire');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->dropColumn(['qris_url', 'qris_string', 'external_id', 'qris_expires_at']);
        });
    }
};
