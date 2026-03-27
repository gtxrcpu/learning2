<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->unsignedTinyInteger('discount_percent')->default(0)->after('price')->comment('Persentase diskon 0-100');
            $table->decimal('discount_price', 10, 2)->nullable()->after('discount_percent')->comment('Harga setelah diskon (dihitung otomatis)');
            $table->dateTime('discount_start')->nullable()->after('discount_price')->comment('Mulai periode diskon');
            $table->dateTime('discount_end')->nullable()->after('discount_start')->comment('Selesai periode diskon');
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn(['discount_percent', 'discount_price', 'discount_start', 'discount_end']);
        });
    }
};
